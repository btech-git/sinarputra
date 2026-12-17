<?php

/**
 * Copies Accurate journal vouchers ("Jurnal Umum") into
 * tblsp_accurate_journal_header and tblsp_accurate_journal_detail.
 *
 * - Walks journal-voucher/list.do page by page (sp.page / sp.pageSize, sorted by id)
 * - Fetches journal-voucher/detail.do for every id to get the debit/credit lines
 * - Re-running is safe: rows are matched on (Accurate database id, Accurate journal id).
 *   Unchanged journals are skipped, changed ones are updated and their lines replaced.
 * - Each run is written to tblsp_accurate_import_log.
 */
class AccurateJournalImporter extends CComponent
{
    const HEADER_TABLE = 'tblsp_accurate_journal_header';
    const DETAIL_TABLE = 'tblsp_accurate_journal_detail';
    const LOG_TABLE = 'tblsp_accurate_import_log';

    const LIST_PATH = 'journal-voucher/list.do';
    const DETAIL_PATH = 'journal-voucher/detail.do';

    /** @var AccurateClient */
    public $client;

    /** @var CDbConnection */
    public $db;

    /** @var callable|null function($message) for progress output */
    public $logger;

    public $stats = array();

    private $_errors = array();

    public function __construct(AccurateClient $client, $db = null)
    {
        $this->client = $client;
        $this->db = ($db === null) ? $client->db : $db;
    }

    /**
     * @param string|null $dateFrom Y-m-d, only journals dated on/after this day
     * @param string|null $dateTo   Y-m-d, only journals dated on/before this day
     * @return array counters (pages, fetched, inserted, updated, unchanged, failed)
     */
    public function run($dateFrom = null, $dateTo = null)
    {
        $this->stats = array('pages' => 0, 'fetched' => 0, 'inserted' => 0, 'updated' => 0, 'unchanged' => 0, 'failed' => 0);
        $this->_errors = array();

        $this->db->createCommand()->insert(self::LOG_TABLE, array(
            'started_datetime' => date('Y-m-d H:i:s'),
            'status' => 'running',
            'date_from' => $dateFrom ? $dateFrom : null,
            'date_to' => $dateTo ? $dateTo : null,
        ));
        $logId = $this->db->getLastInsertID();

        $status = 'success';
        try {
            $this->client->ensureSession();
            $databaseId = $this->client->getDatabaseId();
            if ($databaseId === '') {
                $databaseId = 'default';
            }

            $page = 1;
            $pageCount = 1;
            $pageSize = max(1, min(100, (int) $this->client->config['pageSize']));

            while ($page <= $pageCount) {
                $params = array(
                    'fields' => 'id,number,transDate',
                    'sp.page' => $page,
                    'sp.pageSize' => $pageSize,
                    'sp.sort' => 'id|asc',
                );
                $params = array_merge($params, self::dateFilter($dateFrom, $dateTo));

                $response = $this->client->get(self::LIST_PATH, $params);
                $rows = isset($response['d']) && is_array($response['d']) ? $response['d'] : array();
                if (isset($response['sp']['pageCount'])) {
                    $pageCount = (int) $response['sp']['pageCount'];
                } elseif (count($rows) >= $pageSize) {
                    $pageCount = $page + 1; // no paging info: keep going while pages are full
                }
                $this->stats['pages']++;
                $this->log(sprintf('Page %d/%d: %d journal(s)', $page, max($pageCount, 1), count($rows)));

                foreach ($rows as $row) {
                    if (!isset($row['id'])) {
                        continue;
                    }
                    $this->importOne($databaseId, $row['id']);
                }

                if (!$rows) {
                    break;
                }
                $page++;
            }
        } catch (Exception $e) {
            $status = 'failed';
            $this->_errors[] = $e->getMessage();
            $this->log('FAILED: ' . $e->getMessage());
        }

        if ($status === 'success' && $this->stats['failed'] > 0) {
            $status = 'partial';
        }

        $this->db->createCommand()->update(self::LOG_TABLE, array_merge($this->stats, array(
            'finished_datetime' => date('Y-m-d H:i:s'),
            'status' => $status,
            'message' => $this->_errors ? implode("\n", array_slice($this->_errors, 0, 50)) : null,
        )), 'id = :id', array(':id' => $logId));

        $this->stats['status'] = $status;
        $this->stats['errors'] = $this->_errors;
        $this->stats['logId'] = $logId;
        return $this->stats;
    }

    private function importOne($databaseId, $accurateId)
    {
        try {
            $response = $this->client->get(self::DETAIL_PATH, array('id' => $accurateId));
            if (!isset($response['d']) || !is_array($response['d'])) {
                throw new AccurateApiException('detail.do returned no data');
            }
            $this->stats['fetched']++;
            $result = $this->saveJournal($databaseId, $response['d']);
            $this->stats[$result]++;
        } catch (Exception $e) {
            $this->stats['failed']++;
            $this->_errors[] = 'Journal id ' . $accurateId . ': ' . $e->getMessage();
            $this->log('Journal id ' . $accurateId . ' failed: ' . $e->getMessage());
        }
    }

    /**
     * Inserts or updates one journal and its lines.
     *
     * @return string 'inserted', 'updated' or 'unchanged'
     */
    public function saveJournal($databaseId, array $journal)
    {
        $json = json_encode($journal);
        $hash = md5($json);
        $lines = self::parseLines($journal);

        $totalDebit = 0;
        $totalCredit = 0;
        foreach ($lines as $line) {
            $totalDebit += $line['debit'];
            $totalCredit += $line['credit'];
        }

        $now = date('Y-m-d H:i:s');
        $header = array(
            'accurate_database_id' => (string) $databaseId,
            'accurate_id' => $journal['id'],
            'transaction_number' => isset($journal['number']) ? (string) $journal['number'] : (string) $journal['id'],
            'transaction_date' => isset($journal['transDate']) ? self::toSqlDate($journal['transDate']) : null,
            'description' => self::firstValue($journal, array('description', 'transDescription')),
            'branch_name' => self::nestedValue($journal, array(array('branch', 'name'), array('branchName'))),
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),
            'accurate_last_update' => self::firstValue($journal, array('lastUpdate', 'optLock')),
            'content_hash' => $hash,
            'raw_json' => $json,
            'updated_datetime' => $now,
        );

        $existing = $this->db->createCommand()
            ->select('id, content_hash')
            ->from(self::HEADER_TABLE)
            ->where('accurate_database_id = :db AND accurate_id = :aid', array(':db' => (string) $databaseId, ':aid' => $journal['id']))
            ->queryRow();

        if ($existing && $existing['content_hash'] === $hash) {
            return 'unchanged';
        }

        $transaction = $this->db->getCurrentTransaction() === null ? $this->db->beginTransaction() : null;
        try {
            if ($existing) {
                $headerId = $existing['id'];
                $this->db->createCommand()->update(self::HEADER_TABLE, $header, 'id = :id', array(':id' => $headerId));
                $this->db->createCommand()->delete(self::DETAIL_TABLE, 'accurate_journal_header_id = :id', array(':id' => $headerId));
                $result = 'updated';
            } else {
                $header['imported_datetime'] = $now;
                $this->db->createCommand()->insert(self::HEADER_TABLE, $header);
                $headerId = $this->db->getLastInsertID();
                $result = 'inserted';
            }

            foreach ($lines as $i => $line) {
                $line['accurate_journal_header_id'] = $headerId;
                $line['line_number'] = $i + 1;
                $this->db->createCommand()->insert(self::DETAIL_TABLE, $line);
            }

            if ($transaction) {
                $transaction->commit();
            }
        } catch (Exception $e) {
            if ($transaction) {
                $transaction->rollback();
            }
            throw $e;
        }
        return $result;
    }

    /**
     * Turns detailJournalVoucher entries into rows for tblsp_accurate_journal_detail.
     */
    public static function parseLines(array $journal)
    {
        $items = array();
        foreach (array('detailJournalVoucher', 'detailJournal', 'detail') as $key) {
            if (isset($journal[$key]) && is_array($journal[$key])) {
                $items = $journal[$key];
                break;
            }
        }

        $lines = array();
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $debit = 0;
            $credit = 0;
            $type = strtoupper((string) self::firstValue($item, array('amountType', 'accountType', 'type')));

            if (isset($item['debit']) || isset($item['credit']) || isset($item['debitAmount']) || isset($item['creditAmount'])) {
                $debit = (float) self::firstValue($item, array('debit', 'debitAmount'));
                $credit = (float) self::firstValue($item, array('credit', 'creditAmount'));
                if ($type === '') {
                    $type = $debit != 0 ? 'DEBIT' : 'CREDIT';
                }
            } else {
                $amount = (float) self::firstValue($item, array('amount', 'primeAmount'));
                if ($type === 'CREDIT' || $type === 'KREDIT') {
                    $credit = $amount;
                } else {
                    $debit = $amount;
                }
            }

            $lines[] = array(
                'accurate_detail_id' => isset($item['id']) ? $item['id'] : null,
                'account_number' => self::nestedValue($item, array(array('glAccount', 'no'), array('account', 'no'), array('accountNo'), array('glAccountNo'))),
                'account_name' => self::nestedValue($item, array(array('glAccount', 'name'), array('account', 'name'), array('accountName'), array('glAccountName'))),
                'amount_type' => $type !== '' ? substr($type, 0, 10) : null,
                'debit' => round($debit, 2),
                'credit' => round($credit, 2),
                'memo' => self::firstValue($item, array('memo', 'description', 'detailNotes')),
                'department_name' => self::nestedValue($item, array(array('department', 'name'), array('departmentName'))),
                'project_name' => self::nestedValue($item, array(array('project', 'name'), array('projectName'), array('projectNo'))),
                'raw_json' => json_encode($item),
            );
        }
        return $lines;
    }

    /**
     * Accurate filter for transDate. Accurate expects dd/MM/yyyy.
     */
    public static function dateFilter($dateFrom, $dateTo)
    {
        $from = $dateFrom ? date('d/m/Y', strtotime($dateFrom)) : null;
        $to = $dateTo ? date('d/m/Y', strtotime($dateTo)) : null;

        if ($from && $to) {
            return array('filter.transDate.op' => 'BETWEEN', 'filter.transDate.val' => array($from, $to));
        }
        if ($from) {
            return array('filter.transDate.op' => 'GREATER_EQUAL', 'filter.transDate.val' => $from);
        }
        if ($to) {
            return array('filter.transDate.op' => 'LESS_EQUAL', 'filter.transDate.val' => $to);
        }
        return array();
    }

    /**
     * "31/12/2024" (Accurate) -> "2024-12-31".
     */
    public static function toSqlDate($value)
    {
        $value = trim((string) $value);
        if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})#', $value, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }
        if (preg_match('#^(\d{4})-(\d{2})-(\d{2})#', $value, $m)) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }
        return null;
    }

    private static function firstValue(array $data, array $keys)
    {
        foreach ($keys as $key) {
            if (isset($data[$key]) && !is_array($data[$key]) && $data[$key] !== '') {
                return $data[$key];
            }
        }
        return null;
    }

    private static function nestedValue(array $data, array $paths)
    {
        foreach ($paths as $path) {
            $value = $data;
            foreach ($path as $key) {
                if (!is_array($value) || !isset($value[$key])) {
                    $value = null;
                    break;
                }
                $value = $value[$key];
            }
            if ($value !== null && !is_array($value) && $value !== '') {
                return $value;
            }
        }
        return null;
    }

    private function log($message)
    {
        if ($this->logger) {
            call_user_func($this->logger, $message);
        }
    }
}
