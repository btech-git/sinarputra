<?php

/**
 * Accurate connection page: connect (OAuth), pick a database, run an import.
 */
class DefaultController extends Controller
{
    public function filters()
    {
        return array(
            'access',
            'postOnly + import, selectDatabase, disconnect',
        );
    }

    public function filterAccess($filterChain)
    {
        if (!(Yii::app()->user->checkAccess('journalVoucherCreate') || Yii::app()->user->checkAccess('journalVoucherEdit') || Yii::app()->user->checkAccess('journalVoucherView'))) {
            $this->redirect(array('/site/login'));
        }
        $filterChain->run();
    }

    public function actionIndex()
    {
        $client = new AccurateClient();
        $error = null;
        $databases = array();

        if (!$client->isApiTokenMode() && $client->isConnected() && isset($_GET['showDatabases'])) {
            try {
                $databases = $client->listDatabases();
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $logs = AccurateImportLog::model()->findAll(array('order' => 'id DESC', 'limit' => 10));

        $this->render('index', array(
            'client' => $client,
            'token' => $client->getToken(),
            'databases' => $databases,
            'logs' => $logs,
            'error' => $error,
            'journalCount' => AccurateJournalHeader::model()->count(),
        ));
    }

    /**
     * Sends the browser to Accurate to approve access.
     */
    public function actionConnect()
    {
        $client = new AccurateClient();
        $state = md5(uniqid(mt_rand(), true));
        Yii::app()->user->setState('accurateOauthState', $state);

        try {
            $this->redirect($client->getAuthorizeUrl($this->getRedirectUri($client), $state));
        } catch (AccurateApiException $e) {
            Yii::app()->user->setFlash('error', $e->getMessage());
            $this->redirect(array('index'));
        }
    }

    /**
     * OAuth callback registered in the Accurate developer area.
     */
    public function actionCallback()
    {
        $expected = Yii::app()->user->getState('accurateOauthState');
        Yii::app()->user->setState('accurateOauthState', null);

        if (isset($_GET['error'])) {
            Yii::app()->user->setFlash('error', 'Accurate refused access: ' . $_GET['error']);
            $this->redirect(array('index'));
        }
        if (empty($_GET['code']) || empty($_GET['state']) || $expected === null || $_GET['state'] !== $expected) {
            Yii::app()->user->setFlash('error', 'Invalid Accurate callback. Please click "Connect to Accurate" again.');
            $this->redirect(array('index'));
        }

        $client = new AccurateClient();
        try {
            $client->exchangeCode($_GET['code'], $this->getRedirectUri($client));
            Yii::app()->user->setFlash('success', 'Connected to Accurate. Now choose the database (company) to import from.');
            $this->redirect(array('index', 'showDatabases' => 1));
        } catch (AccurateApiException $e) {
            Yii::app()->user->setFlash('error', $e->getMessage());
            $this->redirect(array('index'));
        }
    }

    public function actionSelectDatabase()
    {
        $client = new AccurateClient();
        try {
            $client->openDatabase(isset($_POST['databaseId']) ? $_POST['databaseId'] : '');
            Yii::app()->user->setFlash('success', 'Accurate database selected.');
        } catch (AccurateApiException $e) {
            Yii::app()->user->setFlash('error', $e->getMessage());
        }
        $this->redirect(array('index'));
    }

    public function actionDisconnect()
    {
        $client = new AccurateClient();
        $client->clearToken();
        Yii::app()->user->setFlash('success', 'Accurate connection removed. Imported journals are kept.');
        $this->redirect(array('index'));
    }

    public function actionImport()
    {
        set_time_limit(0);
        $from = self::cleanDate(isset($_POST['dateFrom']) ? $_POST['dateFrom'] : null);
        $to = self::cleanDate(isset($_POST['dateTo']) ? $_POST['dateTo'] : null);

        $importer = new AccurateJournalImporter(new AccurateClient());
        $stats = $importer->run($from, $to);

        $summary = sprintf(
            'Import %s: %d fetched, %d new, %d updated, %d unchanged, %d failed.',
            $stats['status'], $stats['fetched'], $stats['inserted'], $stats['updated'], $stats['unchanged'], $stats['failed']
        );
        if ($stats['errors']) {
            $summary .= ' ' . implode(' | ', array_slice($stats['errors'], 0, 3));
        }
        Yii::app()->user->setFlash($stats['status'] === 'success' ? 'success' : 'error', $summary);
        $this->redirect(array('index'));
    }

    private function getRedirectUri(AccurateClient $client)
    {
        if ($client->config['redirectUri'] !== '') {
            return $client->config['redirectUri'];
        }
        return $this->createAbsoluteUrl('/accurate/default/callback');
    }

    private static function cleanDate($value)
    {
        $value = trim((string) $value);
        if ($value === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }
        return $value;
    }
}
