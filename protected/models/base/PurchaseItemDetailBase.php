<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $unit_price
 * @property integer $purchase_item_header_id
 * @property integer $item_id
 * @property integer $is_inactive
 * @property string $discount_amount
 * @property string $expense_amount
 * @property integer $account_id_expense
 * @property integer $request_item_detail_id
 * @property integer $is_service_category
 *
 * @property Account $accountIdExpense
 * @property RequestItemDetail $requestItemDetail
 * @property PurchaseItemHeader $purchaseItemHeader
 * @property Item $item
 * @property ReceiveItemDetail[] $receiveItemDetails
 */
class PurchaseItemDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_purchase_item_detail';
    }

    public function rules() {
        return array(
            array('purchase_item_header_id, item_id', 'required'),
            array('quantity, purchase_item_header_id, item_id, is_inactive, account_id_expense, request_item_detail_id, is_service_category', 'numerical', 'integerOnly' => true),
            array('unit_price, discount_amount, expense_amount', 'length', 'max' => 18),
            // The following rule is used by search().
            array('id, quantity, unit_price, purchase_item_header_id, item_id, is_inactive, discount_amount, expense_amount, account_id_expense, request_item_detail_id, is_service_category', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'accountIdExpense' => array(self::BELONGS_TO, 'Account', 'account_id_expense'),
            'requestItemDetail' => array(self::BELONGS_TO, 'RequestItemDetail', 'request_item_detail_id'),
            'purchaseItemHeader' => array(self::BELONGS_TO, 'PurchaseItemHeader', 'purchase_item_header_id'),
            'item' => array(self::BELONGS_TO, 'Item', 'item_id'),
            'receiveItemDetails' => array(self::HAS_MANY, 'ReceiveItemDetail', 'purchase_item_detail_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'purchase_item_header_id' => 'Purchase Item Header',
            'item_id' => 'Item',
            'is_inactive' => 'Is Inactive',
            'discount_amount' => 'Discount Amount',
            'expense_amount' => 'Expense Amount',
            'account_id_expense' => 'Account Id Expense',
            'request_item_detail_id' => 'Request Item Detail',
            'is_service_category' => 'Item / Jasa',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.quantity', $this->quantity);
        $criteria->compare('t.unit_price', $this->unit_price, true);
        $criteria->compare('t.purchase_item_header_id', $this->purchase_item_header_id);
        $criteria->compare('t.item_id', $this->item_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.discount_amount', $this->discount_amount, true);
        $criteria->compare('t.expense_amount', $this->expense_amount, true);
        $criteria->compare('t.account_id_expense', $this->account_id_expense);
        $criteria->compare('t.request_item_detail_id', $this->request_item_detail_id);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}