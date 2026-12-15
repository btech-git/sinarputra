<?php

class RequestMaterialDetail extends RequestMaterialDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForPurchase() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.quantity', $this->quantity);
        $criteria->compare('t.material_name', $this->material_name, true);
        $criteria->compare('t.length', $this->length, true);
        $criteria->compare('t.width', $this->width, true);
        $criteria->compare('t.height', $this->height, true);
        $criteria->compare('t.weight', $this->weight, true);
        $criteria->compare('t.product_category_id', $this->product_category_id);
        $criteria->compare('t.request_material_header_id', $this->request_material_header_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        $criteria->addCondition("
            t.id NOT IN (
                SELECT request_material_detail_id
                FROM " . PurchaseDetail::model()->tableName() . " 
                WHERE is_inactive = 0 AND request_material_detail_id IS NOT NULL
            )
        ");

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'Pagination' => array(
                'PageSize' => 50
            ),
        ));
    }
    
    public function getWeightForRequestMaterial() {
        $mass = CHtml::value($this, 'productCategory.mass');
        
        if ((int)$this->product_category_id === 2 || (int)$this->product_category_id === 5) {
            $weight = $this->height * $this->height * $this->length * $this->quantity * $mass;
        } else {
            $weight = $this->length * $this->width * $this->height * $this->quantity * $mass;
        }

        return round($weight, 2);
    }

}