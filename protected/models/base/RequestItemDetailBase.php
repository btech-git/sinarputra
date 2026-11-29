<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property integer $request_item_header_id
 * @property integer $item_id
 * @property integer $is_inactive
 *
 * @property PurchaseItemDetail[] $purchaseItemDetails
 * @property RequestItemHeader $requestItemHeader
 * @property Item $item
 */
class RequestItemDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_request_item_detail';
    }

    public function rules() {
        return array(
            array('request_item_header_id, item_id', 'required'),
            array('quantity, request_item_header_id, item_id, is_inactive', 'numerical', 'integerOnly' => true),
            // The following rule is used by search().
            array('id, quantity, request_item_header_id, item_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchaseItemDetails' => array(self::HAS_MANY, 'PurchaseItemDetail', 'request_item_detail_id'),
            'requestItemHeader' => array(self::BELONGS_TO, 'RequestItemHeader', 'request_item_header_id'),
            'item' => array(self::BELONGS_TO, 'Item', 'item_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'quantity' => 'Quantity',
            'request_item_header_id' => 'Request Item Header',
            'item_id' => 'Item',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.quantity', $this->quantity);
        $criteria->compare('t.request_item_header_id', $this->request_item_header_id);
        $criteria->compare('t.item_id', $this->item_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}