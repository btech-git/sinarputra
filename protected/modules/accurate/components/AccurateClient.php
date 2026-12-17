<?php

/**
 * Small HTTP client for the Accurate Online public API (PHP 5.6 compatible).
 *
 * Follows https://accurate.id/api-integration/ :
 *  - OAuth 2.0 authorization code flow against account.accurate.id
 *    (tokens last 15 days and are refreshed automatically one day before expiry)
 *  - db-list.do / open-db.do to get the database "session" and "host"
 *  - every data call goes to {host}/accurate/api/... with
 *    "Authorization: Bearer <token>" and "X-Session-ID: <session>"
 *  - HTTP 308 redirects are followed (Accurate uses them when a database moves host)
 *  - calls are throttled below Accurate's 8 requests/second limit
 *
 * Also supports Accurate "API Token" mode (authMode = 'apitoken'), where each call
 * is signed with X-Api-Timestamp / X-Api-Signature instead of using a session.
 *
 * Token, session and host are kept in tblsp_accurate_token.
 */
class AccurateClient extends CComponent
{
    const ACCOUNT_URL = 'https://account.accurate.id';
    const TOKEN_TABLE = 'tblsp_accurate_token';

    /** @var array settings from Yii::app()->params['accurate'] */
    public $config = array();

    /** @var CDbConnection */
    public $db;

    /** @var array|null cached row of tblsp_accurate_token */
    private $_token;

    /** @var float microtime of recent requests, for throttling */
    private $_requestTimes = array();

    public function __construct($config = null, $db = null)
    {
        if ($config === null) {
            $config = isset(Yii::app()->params['accurate']) ? Yii::app()->params['accurate'] : array();
        }
        $this->config = array_merge(array(
            'authMode' => 'oauth',
            'clientId' => '',
            'clientSecret' => '',
            'redirectUri' => '',
            'scope' => 'journal_voucher_view glaccount_view',
            'apiToken' => '',
            'signatureSecret' => '',
            'apiTokenHost' => '',
            'apiTimestampFormat' => 'd/m/Y H:i:s',
            'databaseId' => '',
            'pageSize' => 100,
            'maxRequestsPerSecond' => 5,
            'timeout' => 60,
            'verifySsl' => true,
        ), (array) $config);
        $this->db = ($db === null) ? Yii::app()->db : $db;
    }

    public function isApiTokenMode()
    {
        return $this->config['authMode'] === 'apitoken';
    }

    // ------------------------------------------------------------------
    // OAuth
    // ------------------------------------------------------------------

    public function getAuthorizeUrl($redirectUri, $state)
    {
        $this->requireConfig(array('clientId'));

        return self::ACCOUNT_URL . '/oauth/authorize?' . http_build_query(array(
            'client_id' => $this->config['clientId'],
            'response_type' => 'code',
            'redirect_uri' => $redirectUri,
            'scope' => $this->config['scope'],
            'state' => $state,
        ));
    }

    /**
     * Exchanges the code from the OAuth callback for an access + refresh token.
     */
    public function exchangeCode($code, $redirectUri)
    {
        $data = $this->tokenRequest(array(
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $redirectUri,
        ));
        $this->storeTokenResponse($data);
        return $data;
    }

    public function refreshAccessToken()
    {
        $token = $this->getToken();
        if (empty($token['refresh_token'])) {
            throw new AccurateApiException('No Accurate refresh token stored. Open the Accurate page and click "Connect to Accurate".');
        }
        $data = $this->tokenRequest(array(
            'grant_type' => 'refresh_token',
            'refresh_token' => $token['refresh_token'],
        ));
        $this->storeTokenResponse($data);
        return $data;
    }

    private function tokenRequest(array $fields)
    {
        $this->requireConfig(array('clientId', 'clientSecret'));

        $headers = array(
            'Authorization: Basic ' . base64_encode($this->config['clientId'] . ':' . $this->config['clientSecret']),
            'Content-Type: application/x-www-form-urlencoded',
        );
        $result = $this->send('POST', self::ACCOUNT_URL . '/oauth/token', $headers, http_build_query($fields));
        $data = $this->decode($result);

        if ($result['status'] >= 400 || empty($data['access_token'])) {
            $message = isset($data['error_description']) ? $data['error_description'] : (isset($data['error']) ? $data['error'] : $result['body']);
            throw new AccurateApiException('Accurate OAuth token request failed: ' . $message, $result['status'], $data);
        }
        return $data;
    }

    private function storeTokenResponse(array $data)
    {
        $expiresIn = isset($data['expires_in']) ? (int) $data['expires_in'] : 15 * 86400;
        $this->saveToken(array(
            'access_token' => $data['access_token'],
            'refresh_token' => isset($data['refresh_token']) ? $data['refresh_token'] : null,
            'expires_at' => date('Y-m-d H:i:s', time() + $expiresIn),
            'scope' => isset($data['scope']) ? $data['scope'] : null,
            // A new token needs a new database session.
            'session_id' => null,
            'host' => null,
        ));
    }

    /**
     * Refreshes the OAuth token when it expires within one day (Accurate's recommendation).
     */
    public function ensureAccessToken()
    {
        if ($this->isApiTokenMode()) {
            $this->requireConfig(array('apiToken', 'signatureSecret'));
            return;
        }
        $token = $this->getToken();
        if (empty($token['access_token'])) {
            throw new AccurateApiException('Not connected to Accurate yet. Open the Accurate page and click "Connect to Accurate".');
        }
        if (!empty($token['expires_at']) && strtotime($token['expires_at']) - time() < 86400) {
            $this->refreshAccessToken();
        }
    }

    public function isConnected()
    {
        if ($this->isApiTokenMode()) {
            return $this->config['apiToken'] !== '' && $this->config['signatureSecret'] !== '';
        }
        $token = $this->getToken();
        return !empty($token['access_token']);
    }

    // ------------------------------------------------------------------
    // Databases and session
    // ------------------------------------------------------------------

    /**
     * @return array list of Accurate databases (companies) the token can open
     */
    public function listDatabases()
    {
        $this->ensureAccessToken();
        $result = $this->send('GET', self::ACCOUNT_URL . '/api/db-list.do', $this->authHeaders(false));
        $data = $this->checkResponse($result, 'db-list.do');
        return isset($data['d']) && is_array($data['d']) ? $data['d'] : array();
    }

    /**
     * Opens an Accurate database and stores the returned session id and host.
     */
    public function openDatabase($databaseId)
    {
        $this->ensureAccessToken();
        $result = $this->send('GET', self::ACCOUNT_URL . '/api/open-db.do?' . http_build_query(array('id' => $databaseId)), $this->authHeaders(false));
        $data = $this->checkResponse($result, 'open-db.do');

        if (empty($data['session']) || empty($data['host'])) {
            throw new AccurateApiException('open-db.do did not return a session and host.', $result['status'], $data);
        }

        $alias = null;
        if (isset($data['d']['alias'])) {
            $alias = $data['d']['alias'];
        } elseif (isset($data['alias'])) {
            $alias = $data['alias'];
        }

        $this->saveToken(array(
            'database_id' => (string) $databaseId,
            'database_alias' => $alias,
            'session_id' => $data['session'],
            'host' => rtrim($data['host'], '/'),
        ));
        return $data;
    }

    /**
     * The id of the database that will be imported (config wins over the saved choice).
     */
    public function getDatabaseId()
    {
        if ((string) $this->config['databaseId'] !== '') {
            return (string) $this->config['databaseId'];
        }
        $token = $this->getToken();
        return isset($token['database_id']) ? (string) $token['database_id'] : '';
    }

    /**
     * Makes sure there is a host (and, in OAuth mode, an open database session).
     */
    public function ensureSession($forceReopen = false)
    {
        $this->ensureAccessToken();

        if ($this->isApiTokenMode()) {
            $token = $this->getToken();
            if ($this->config['apiTokenHost'] !== '') {
                return;
            }
            if (!$forceReopen && !empty($token['host'])) {
                return;
            }
            $this->lookupApiTokenHost();
            return;
        }

        $databaseId = $this->getDatabaseId();
        if ($databaseId === '') {
            throw new AccurateApiException('No Accurate database chosen. Pick one on the Accurate page or set "databaseId" in protected/config/accurate.php.');
        }
        $token = $this->getToken();
        if ($forceReopen || empty($token['session_id']) || empty($token['host']) || (string) $token['database_id'] !== $databaseId) {
            $this->openDatabase($databaseId);
        }
    }

    /**
     * API Token mode: asks account.accurate.id which host serves the token's database.
     */
    private function lookupApiTokenHost()
    {
        $result = $this->send('POST', self::ACCOUNT_URL . '/api/api-token.do', $this->authHeaders(false), '');
        $data = $this->checkResponse($result, 'api-token.do');
        $host = self::findKey($data, 'host');
        if (!$host) {
            throw new AccurateApiException('api-token.do did not return a host. Set "apiTokenHost" in protected/config/accurate.php.', $result['status'], $data);
        }
        $databaseId = self::findKey(isset($data['d']['database']) ? $data['d']['database'] : array(), 'id');
        $this->saveToken(array(
            'host' => rtrim($host, '/'),
            'database_id' => $databaseId ? (string) $databaseId : null,
        ));
    }

    public function getHost()
    {
        if ($this->isApiTokenMode() && $this->config['apiTokenHost'] !== '') {
            return rtrim($this->config['apiTokenHost'], '/');
        }
        $token = $this->getToken();
        return isset($token['host']) ? $token['host'] : '';
    }

    // ------------------------------------------------------------------
    // Data calls
    // ------------------------------------------------------------------

    /**
     * GET {host}/accurate/api/{path}, e.g. get('journal-voucher/list.do', array('sp.page' => 1)).
     * Reopens the database session once if Accurate says it has expired.
     *
     * @return array decoded JSON ({"s":true,"d":...,"sp":...})
     */
    public function get($path, array $params = array())
    {
        $this->ensureSession();
        $attempt = 0;
        while (true) {
            $attempt++;
            $url = $this->getHost() . '/accurate/api/' . ltrim($path, '/');
            if ($params) {
                $url .= '?' . self::buildQuery($params);
            }
            $result = $this->send('GET', $url, $this->authHeaders(true));

            if ($attempt === 1 && $this->isSessionError($result)) {
                if (!$this->isApiTokenMode() && $result['status'] === 401) {
                    $this->refreshAccessToken();
                }
                $this->ensureSession(true);
                continue;
            }
            if ($attempt <= 3 && ($result['status'] === 429 || $result['status'] >= 500 || $result['status'] === 0)) {
                sleep($attempt * 2);
                continue;
            }
            return $this->checkResponse($result, $path);
        }
    }

    private function isSessionError(array $result)
    {
        if ($result['status'] === 401) {
            return true;
        }
        $data = $this->decode($result);
        if (is_array($data) && isset($data['s']) && $data['s'] === false) {
            $text = strtolower(json_encode(isset($data['d']) ? $data['d'] : $data));
            return strpos($text, 'session') !== false || strpos($text, 'sesi') !== false;
        }
        return false;
    }

    private function authHeaders($withSession)
    {
        $headers = array('Accept: application/json');
        if ($this->isApiTokenMode()) {
            $timestamp = date($this->config['apiTimestampFormat']);
            $headers[] = 'Authorization: Bearer ' . $this->config['apiToken'];
            $headers[] = 'X-Api-Timestamp: ' . $timestamp;
            $headers[] = 'X-Api-Signature: ' . base64_encode(hash_hmac('sha256', $timestamp, $this->config['signatureSecret'], true));
            return $headers;
        }
        $token = $this->getToken();
        $headers[] = 'Authorization: Bearer ' . $token['access_token'];
        if ($withSession && !empty($token['session_id'])) {
            $headers[] = 'X-Session-ID: ' . $token['session_id'];
        }
        return $headers;
    }

    private function checkResponse(array $result, $what)
    {
        $data = $this->decode($result);
        if ($result['status'] === 0) {
            throw new AccurateApiException('Could not reach Accurate (' . $what . '): ' . $result['error']);
        }
        if (!is_array($data)) {
            throw new AccurateApiException('Accurate returned a non-JSON response for ' . $what . ' (HTTP ' . $result['status'] . '): ' . substr($result['body'], 0, 500), $result['status']);
        }
        if ($result['status'] >= 400 || (isset($data['s']) && $data['s'] === false)) {
            $message = isset($data['d']) ? $data['d'] : (isset($data['error_description']) ? $data['error_description'] : $data);
            if (is_array($message)) {
                $message = implode('; ', array_map('json_encode', $message));
            }
            throw new AccurateApiException('Accurate error on ' . $what . ' (HTTP ' . $result['status'] . '): ' . $message, $result['status'], $data);
        }
        return $data;
    }

    private function decode(array $result)
    {
        $data = json_decode($result['body'], true);
        return is_array($data) ? $data : null;
    }

    /**
     * Builds "a.b=1&c[0]=x" style queries without PHP's [] mangling of dotted keys.
     */
    public static function buildQuery(array $params)
    {
        $parts = array();
        foreach ($params as $key => $value) {
            if (is_array($value)) {
                foreach (array_values($value) as $i => $item) {
                    $parts[] = rawurlencode($key . '[' . $i . ']') . '=' . rawurlencode($item);
                }
            } elseif ($value !== null) {
                $parts[] = rawurlencode($key) . '=' . rawurlencode($value);
            }
        }
        return implode('&', $parts);
    }

    private static function findKey($data, $key)
    {
        if (!is_array($data)) {
            return null;
        }
        if (isset($data[$key]) && !is_array($data[$key])) {
            return $data[$key];
        }
        foreach ($data as $value) {
            $found = self::findKey($value, $key);
            if ($found !== null) {
                return $found;
            }
        }
        return null;
    }

    // ------------------------------------------------------------------
    // HTTP
    // ------------------------------------------------------------------

    private function send($method, $url, array $headers, $body = null)
    {
        $this->throttle();
        return $this->sendRequest($method, $url, $headers, $body);
    }

    /**
     * Performs the HTTP call. Kept separate so tests can replace it.
     *
     * @return array('status' => int, 'body' => string, 'error' => string)
     */
    protected function sendRequest($method, $url, array $headers, $body = null)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Accurate answers 308 when the host changes
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, (int) $this->config['timeout']);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, (bool) $this->config['verifySsl']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $this->config['verifySsl'] ? 2 : 0);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, (string) $body);
            if (defined('CURLOPT_POSTREDIR')) {
                curl_setopt($ch, CURLOPT_POSTREDIR, 7); // keep POST on 301/302/303 redirects
            }
        }
        $responseBody = curl_exec($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return array(
            'status' => $responseBody === false ? 0 : $status,
            'body' => $responseBody === false ? '' : $responseBody,
            'error' => $error,
        );
    }

    private function throttle()
    {
        $limit = max(1, (int) $this->config['maxRequestsPerSecond']);
        $now = microtime(true);
        $recent = array();
        foreach ($this->_requestTimes as $time) {
            if ($now - $time < 1.0) {
                $recent[] = $time;
            }
        }
        if (count($recent) >= $limit) {
            $wait = 1.0 - ($now - $recent[0]);
            if ($wait > 0) {
                usleep((int) ceil($wait * 1000000));
            }
            array_shift($recent);
        }
        $recent[] = microtime(true);
        $this->_requestTimes = $recent;
    }

    // ------------------------------------------------------------------
    // Token storage (tblsp_accurate_token, single row)
    // ------------------------------------------------------------------

    public function getToken()
    {
        if ($this->_token === null) {
            $row = $this->db->createCommand()->select('*')->from(self::TOKEN_TABLE)->order('id ASC')->limit(1)->queryRow();
            $this->_token = $row ? $row : array();
        }
        return $this->_token;
    }

    private function saveToken(array $values)
    {
        $values['updated_datetime'] = date('Y-m-d H:i:s');
        $token = $this->getToken();
        if (empty($token['id'])) {
            $this->db->createCommand()->insert(self::TOKEN_TABLE, $values);
        } else {
            $this->db->createCommand()->update(self::TOKEN_TABLE, $values, 'id = :id', array(':id' => $token['id']));
        }
        $this->_token = null;
    }

    /**
     * Forgets the stored token and session ("Disconnect").
     */
    public function clearToken()
    {
        $this->db->createCommand()->delete(self::TOKEN_TABLE);
        $this->_token = null;
    }

    private function requireConfig(array $keys)
    {
        $missing = array();
        foreach ($keys as $key) {
            if (!isset($this->config[$key]) || (string) $this->config[$key] === '') {
                $missing[] = $key;
            }
        }
        if ($missing) {
            throw new AccurateApiException('Missing Accurate setting(s): ' . implode(', ', $missing) . '. Fill them in protected/config/accurate.php (copy accurate.sample.php).');
        }
    }
}
