<?php

/**
 * A debit/credit line of an imported Accurate journal voucher.
 *
 * @property integer $id
 * @property integer $accurate_journal_header_id
 * @property integer $line_number
 * @property string $accurate_detail_id
 * @property string $account_number
 * @property string $account_name
 * @property string $amount_type
 * @property string $debit
 * @property string $credit
 * @property string $memo
 * @property string $department_name
 * @property string $project_name
 * @property string $raw_json
 *
 * @property AccurateJournalHeader $header
 */
class AccurateJournalDetail extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'tblsp_accurate_journal_detail';
    }

    public function relations()
    {
        return array(
            'header' => array(self::BELONGS_TO, 'AccurateJournalHeader', 'accurate_journal_header_id'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'line_number' => 'No.',
            'account_number' => 'No. Akun',
            'account_name' => 'Nama Akun',
            'debit' => 'Debit',
            'credit' => 'Kredit',
            'memo' => 'Memo',
            'department_name' => 'Departemen',
            'project_name' => 'Proyek',
        );
    }
}
