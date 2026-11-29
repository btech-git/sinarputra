<?php

/**
 * @property integer $id
 * @property string $extension
 * @property string $filename
 * @property integer $purchase_invoice_id
 * @property integer $is_inactive
 *
 * @property PurchaseInvoice $purchaseInvoice
 */
class PurchaseInvoiceImageBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_purchase_invoice_image';
    }

    public function rules() {
        return array(
            array('extension, filename, purchase_invoice_id', 'required'),
            array('purchase_invoice_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('extension', 'length', 'max' => 5),
            array('filename', 'length', 'max' => 60),
            // The following rule is used by search().
            array('id, extension, filename, purchase_invoice_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchaseInvoice' => array(self::BELONGS_TO, 'PurchaseInvoice', 'purchase_invoice_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'extension' => 'Extension',
            'filename' => 'Filename',
            'purchase_invoice_id' => 'Purchase Invoice',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.extension', $this->extension, true);
        $criteria->compare('t.filename', $this->filename, true);
        $criteria->compare('t.purchase_invoice_id', $this->purchase_invoice_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}