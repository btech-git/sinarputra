<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $transaction_date
 * @property string $note
 * @property integer $admin_id
 * @property string $created_datetime
 * @property integer $admin_id_updated
 * @property string $updated_datetime
 * @property integer $is_inactive
 *
 * @property RequestMaterialDetail[] $requestMaterialDetails
 * @property Admin $admin
 * @property Admin $adminIdUpdated
 * @property RequestMaterialImage[] $requestMaterialImages
 */
class RequestMaterialHeaderBase extends MonthlyTransactionActiveRecord {

    public $images;
    
    public function tableName() {
        return 'tblsp_request_material_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, transaction_date, admin_id, created_datetime', 'required'),
            array('cn_ordinal, cn_month, cn_year, admin_id, admin_id_updated, is_inactive', 'numerical', 'integerOnly' => true),
            array('note, updated_datetime', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, transaction_date, note, admin_id, created_datetime, admin_id_updated, updated_datetime, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'requestMaterialDetails' => array(self::HAS_MANY, 'RequestMaterialDetail', 'request_material_header_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'adminIdUpdated' => array(self::BELONGS_TO, 'Admin', 'admin_id_updated'),
            'requestMaterialImages' => array(self::HAS_MANY, 'RequestMaterialImage', 'request_material_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'transaction_date' => 'Transaction Date',
            'note' => 'Note',
            'admin_id' => 'Admin',
            'created_datetime' => 'Created Datetime',
            'admin_id_updated' => 'Admin Id Updated',
            'updated_datetime' => 'Updated Datetime',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.transaction_date', $this->transaction_date, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.created_datetime', $this->created_datetime, true);
        $criteria->compare('t.admin_id_updated', $this->admin_id_updated);
        $criteria->compare('t.updated_datetime', $this->updated_datetime, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

}
