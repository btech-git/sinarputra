<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $supplier_document_number
 * @property string $supplier_invoice_tax_number
 * @property string $note
 * @property string $grand_total
 * @property string $total_payment
 * @property string $rounding_nominal
 * @property integer $receive_header_id
 * @property integer $receive_item_header_id
 * @property integer $supplier_id
 * @property integer $admin_id
 * @property integer $is_item
 * @property integer $is_inactive
 * @property string $discount_amount
 * @property string $created_datetime
 * @property integer $admin_id_updated
 * @property string $updated_datetime
 * @property string $supplier_invoice_date
 *
 * @property Admin $adminIdUpdated
 * @property ReceiveHeader $receiveHeader
 * @property ReceiveItemHeader $receiveItemHeader
 * @property PurchasePaymentDetail[] $purchasePaymentDetails
 * @property PurchaseReceiptDetail[] $purchaseReceiptDetails
 * @property Supplier $supplier
 */
class PurchaseInvoiceBase extends MonthlyTransactionActiveRecord {

    public $images;
    
    public function tableName() {
        return 'tblsp_purchase_invoice';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, supplier_id, admin_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, receive_header_id, receive_item_header_id, supplier_id, admin_id, is_item, is_inactive, admin_id_updated', 'numerical', 'integerOnly' => true),
            array('supplier_document_number, supplier_invoice_tax_number', 'length', 'max' => 60),
            array('grand_total, total_payment, rounding_nominal, discount_amount', 'length', 'max' => 18),
            array('note, created_datetime, updated_datetime, supplier_invoice_date', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, supplier_document_number, supplier_invoice_tax_number, note, grand_total, total_payment, rounding_nominal, receive_header_id, receive_item_header_id, supplier_id, admin_id, is_item, is_inactive, discount_amount, created_datetime, admin_id_updated, updated_datetime, supplier_invoice_date', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'adminIdUpdated' => array(self::BELONGS_TO, 'Admin', 'admin_id_updated'),
            'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
            'receiveItemHeader' => array(self::BELONGS_TO, 'ReceiveItemHeader', 'receive_item_header_id'),
            'purchasePaymentDetails' => array(self::HAS_MANY, 'PurchasePaymentDetail', 'purchase_invoice_id'),
            'purchaseReceiptDetails' => array(self::HAS_MANY, 'PurchaseReceiptDetail', 'purchase_invoice_id'),
            'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
            'purchaseInvoiceImages' => array(self::HAS_MANY, 'PurchaseInvoiceImage', 'purchase_invoice_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'supplier_document_number' => 'Supplier Document Number',
            'supplier_invoice_tax_number' => 'Supplier Invoice Tax Number',
            'note' => 'Note',
            'grand_total' => 'Grand Total',
            'total_payment' => 'Total Payment',
            'rounding_nominal' => 'Rounding Nominal',
            'receive_header_id' => 'Receive Header',
            'receive_item_header_id' => 'Receive Item Header',
            'supplier_id' => 'Supplier',
            'admin_id' => 'Admin',
            'is_item' => 'Is Item',
            'is_inactive' => 'Is Inactive',
            'discount_amount' => 'Discount Amount',
            'created_datetime' => 'Created Datetime',
            'admin_id_updated' => 'Admin Id Updated',
            'updated_datetime' => 'Updated Datetime',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.supplier_document_number', $this->supplier_document_number, true);
        $criteria->compare('t.supplier_invoice_tax_number', $this->supplier_invoice_tax_number, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.grand_total', $this->grand_total, true);
        $criteria->compare('t.total_payment', $this->total_payment, true);
        $criteria->compare('t.rounding_nominal', $this->rounding_nominal, true);
        $criteria->compare('t.receive_header_id', $this->receive_header_id);
        $criteria->compare('t.receive_item_header_id', $this->receive_item_header_id);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_item', $this->is_item);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.discount_amount', $this->discount_amount, true);
        $criteria->compare('t.created_datetime', $this->created_datetime, true);
        $criteria->compare('t.admin_id_updated', $this->admin_id_updated);
        $criteria->compare('t.updated_datetime', $this->updated_datetime, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}