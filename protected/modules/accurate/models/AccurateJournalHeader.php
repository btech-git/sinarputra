<?php

/**
 * A journal voucher imported from Accurate Online.
 *
 * @property integer $id
 * @property string $accurate_database_id
 * @property string $accurate_id
 * @property string $transaction_number
 * @property string $transaction_date
 * @property string $description
 * @property string $branch_name
 * @property string $total_debit
 * @property string $total_credit
 * @property string $accurate_last_update
 * @property string $content_hash
 * @property string $raw_json
 * @property string $imported_datetime
 * @property string $updated_datetime
 *
 * @property AccurateJournalDetail[] $details
 */
class AccurateJournalHeader extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'tblsp_accurate_journal_header';
    }

    public function rules()
    {
        return array(
            array('transaction_number, transaction_date, description, branch_name', 'safe', 'on' => 'search'),
        );
    }

    public function relations()
    {
        return array(
            'details' => array(self::HAS_MANY, 'AccurateJournalDetail', 'accurate_journal_header_id', 'order' => 'details.line_number ASC'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'transaction_number' => 'No. Jurnal',
            'transaction_date' => 'Tanggal',
            'description' => 'Keterangan',
            'branch_name' => 'Cabang',
            'total_debit' => 'Total Debit',
            'total_credit' => 'Total Kredit',
            'updated_datetime' => 'Diimpor',
        );
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->compare('transaction_number', $this->transaction_number, true);
        $criteria->compare('transaction_date', $this->transaction_date, true);
        $criteria->compare('description', $this->description, true);
        $criteria->compare('branch_name', $this->branch_name, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array('defaultOrder' => 'transaction_date DESC, id DESC'),
            'pagination' => array('pageSize' => 50),
        ));
    }
}
