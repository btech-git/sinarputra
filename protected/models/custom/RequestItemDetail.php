<?php

class RequestItemDetail extends RequestItemDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForPurchaseItem() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.quantity', $this->quantity);
        $criteria->compare('t.request_item_header_id', $this->request_item_header_id);
        $criteria->compare('t.item_id', $this->item_id);
        $criteria->compare('t.is_inactive', 0);

        $criteria->addCondition("
            t.id NOT IN (
                SELECT request_item_detail_id
                FROM " . PurchaseItemDetail::model()->tableName() . " 
                WHERE is_inactive = 0 AND request_item_detail_id IS NOT NULL
            )
        ");

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'Pagination' => array(
                'PageSize' => 50
            ),
        ));
    }
}