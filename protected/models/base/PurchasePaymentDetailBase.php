<?php

/**
 * @property integer $id
 * @property string $amount
 * @property string $memo
 * @property integer $account_id
 * @property integer $payment_type_id
 * @property integer $purchase_payment_header_id
 * @property integer $is_inactive
 * @property integer $purchase_invoice_id
 * @property string $payable_amount
 *
 * @property PurchaseInvoice $purchaseInvoice
 * @property Account $account
 * @property PaymentType $paymentType
 * @property PurchasePaymentHeader $purchasePaymentHeader
 */
class PurchasePaymentDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_purchase_payment_detail';
    }

    public function rules() {
        return array(
            array('account_id, payment_type_id, purchase_payment_header_id, purchase_invoice_id', 'required'),
            array('account_id, payment_type_id, purchase_payment_header_id, is_inactive, purchase_invoice_id', 'numerical', 'integerOnly' => true),
            array('amount, payable_amount', 'length', 'max' => 18),
            array('memo', 'safe'),
            // The following rule is used by search().
            array('id, amount, memo, account_id, payment_type_id, purchase_payment_header_id, is_inactive, purchase_invoice_id, payable_amount', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchaseInvoice' => array(self::BELONGS_TO, 'PurchaseInvoice', 'purchase_invoice_id'),
            'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
            'paymentType' => array(self::BELONGS_TO, 'PaymentType', 'payment_type_id'),
            'purchasePaymentHeader' => array(self::BELONGS_TO, 'PurchasePaymentHeader', 'purchase_payment_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'amount' => 'Amount',
            'memo' => 'Memo',
            'account_id' => 'Account',
            'payment_type_id' => 'Payment Type',
            'purchase_payment_header_id' => 'Purchase Payment Header',
            'is_inactive' => 'Is Inactive',
            'purchase_invoice_id' => 'Purchase Invoice',
            'payable_amount' => 'Payable Amount',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.amount', $this->amount, true);
        $criteria->compare('t.memo', $this->memo, true);
        $criteria->compare('t.account_id', $this->account_id);
        $criteria->compare('t.payment_type_id', $this->payment_type_id);
        $criteria->compare('t.purchase_payment_header_id', $this->purchase_payment_header_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.purchase_invoice_id', $this->purchase_invoice_id);
        $criteria->compare('t.payable_amount', $this->payable_amount, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}