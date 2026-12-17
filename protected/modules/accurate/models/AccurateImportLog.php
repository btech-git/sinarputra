<?php

/**
 * One run of the Accurate journal import.
 *
 * @property integer $id
 * @property string $started_datetime
 * @property string $finished_datetime
 * @property string $status
 * @property string $date_from
 * @property string $date_to
 * @property integer $pages
 * @property integer $fetched
 * @property integer $inserted
 * @property integer $updated
 * @property integer $unchanged
 * @property integer $failed
 * @property string $message
 */
class AccurateImportLog extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'tblsp_accurate_import_log';
    }
}
