<?php

/**
 * Pulls Accurate Online journal vouchers into the sinarputra database.
 *
 *   protected/yiic accuratejournal import
 *   protected/yiic accuratejournal import --from=2024-01-01 --to=2024-12-31
 *   protected/yiic accuratejournal databases          (OAuth: list databases you can open)
 *   protected/yiic accuratejournal usedatabase --id=123456
 *
 * Run "import" from cron for a daily sync, e.g.
 *   0 2 * * * php /path/to/protected/yiic.php accuratejournal import --from=`date -d '-45 days' +\%F`
 *
 * OAuth mode needs one browser sign-in first (Finance/Accounting > Import Jurnal Accurate > Connect).
 */
class AccurateJournalCommand extends CConsoleCommand
{
    public function init()
    {
        Yii::import('application.modules.accurate.components.*');
        Yii::import('application.modules.accurate.models.*');
    }

    public function actionImport($from = null, $to = null)
    {
        set_time_limit(0);
        $importer = new AccurateJournalImporter(new AccurateClient());
        $importer->logger = array($this, 'output');

        $this->output('Importing Accurate journal vouchers' . ($from || $to ? ' (' . ($from ? $from : '...') . ' to ' . ($to ? $to : '...') . ')' : ' (all dates)'));
        $stats = $importer->run($from, $to);
        $this->output(sprintf(
            'Done: %s. pages=%d fetched=%d inserted=%d updated=%d unchanged=%d failed=%d',
            $stats['status'], $stats['pages'], $stats['fetched'], $stats['inserted'], $stats['updated'], $stats['unchanged'], $stats['failed']
        ));
        return $stats['status'] === 'failed' ? 1 : 0;
    }

    public function actionDatabases()
    {
        $client = new AccurateClient();
        foreach ($client->listDatabases() as $database) {
            $this->output((isset($database['id']) ? $database['id'] : '?') . "\t" . (isset($database['alias']) ? $database['alias'] : ''));
        }
        return 0;
    }

    public function actionUseDatabase($id)
    {
        $client = new AccurateClient();
        $client->openDatabase($id);
        $this->output('Using Accurate database ' . $id . ' at ' . $client->getHost());
        return 0;
    }

    public function output($message)
    {
        echo '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    }
}
