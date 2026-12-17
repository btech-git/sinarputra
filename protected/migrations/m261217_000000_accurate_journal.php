<?php

/**
 * Creates the Accurate Online journal import tables.
 * Same SQL as protected/data/accurate_journal.mysql.sql.
 *
 *     protected/yiic migrate
 */
class m261217_000000_accurate_journal extends CDbMigration
{
    public function up()
    {
        $sql = file_get_contents(Yii::getPathOfAlias('application.data') . DIRECTORY_SEPARATOR . 'accurate_journal.mysql.sql');
        foreach (self::splitStatements($sql) as $statement) {
            $this->execute($statement);
        }
    }

    public function down()
    {
        $this->execute('DROP TABLE IF EXISTS `tblsp_accurate_journal_detail`');
        $this->execute('DROP TABLE IF EXISTS `tblsp_accurate_journal_header`');
        $this->execute('DROP TABLE IF EXISTS `tblsp_accurate_import_log`');
        $this->execute('DROP TABLE IF EXISTS `tblsp_accurate_token`');
    }

    public static function splitStatements($sql)
    {
        $lines = array();
        foreach (preg_split('/\r?\n/', $sql) as $line) {
            if (strpos(ltrim($line), '--') !== 0) {
                $lines[] = $line;
            }
        }
        $statements = array();
        foreach (explode(';', implode("\n", $lines)) as $statement) {
            if (trim($statement) !== '') {
                $statements[] = trim($statement);
            }
        }
        return $statements;
    }
}
