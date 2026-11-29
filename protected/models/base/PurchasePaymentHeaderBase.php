<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $note
 * @property integer $admin_id
 * @property integer $is_inactive
 * @property string $created_datetime
 * @property integer $admin_id_updated
 * @property string $updated_datetime
 * @property integer $supplier_id
 *
 * @property PurchasePaymentDetail[] $purchasePaymentDetails
 * @property Admin $admin
 * @property Admin $adminIdUpdated
 * @property Supplier $supplier
 */
class PurchasePaymentHeaderBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblsp_purchase_payment_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, admin_id, supplier_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, admin_id, is_inactive, admin_id_updated, supplier_id', 'numerical', 'integerOnly' => true),
            array('note, created_datetime, updated_datetime', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, note, admin_id, is_inactive, created_datetime, admin_id_updated, updated_datetime, supplier_id', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchasePaymentDetails' => array(self::HAS_MANY, 'PurchasePaymentDetail', 'purchase_payment_header_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'adminIdUpdated' => array(self::BELONGS_TO, 'Admin', 'admin_id_updated'),
            'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'note' => 'Note',
            'admin_id' => 'Admin',
            'is_inactive' => 'Is Inactive',
            'created_datetime' => 'Created Datetime',
            'admin_id_updated' => 'Admin Id Updated',
            'updated_datetime' => 'Updated Datetime',
            'supplier_id' => 'Supplier',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.created_datetime', $this->created_datetime, true);
        $criteria->compare('t.admin_id_updated', $this->admin_id_updated);
        $criteria->compare('t.updated_datetime', $this->updated_datetime, true);
        $criteria->compare('t.supplier_id', $this->supplier_id);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}