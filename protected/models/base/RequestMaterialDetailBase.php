<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $material_name
 * @property string $length
 * @property string $width
 * @property string $height
 * @property string $weight
 * @property integer $product_category_id
 * @property integer $request_material_header_id
 * @property integer $is_inactive
 *
 * @property PurchaseDetail[] $purchaseDetails
 * @property ProductCategory $productCategory
 * @property RequestMaterialHeader $requestMaterialHeader
 */
class RequestMaterialDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_request_material_detail';
    }

    public function rules() {
        return array(
            array('material_name, product_category_id, request_material_header_id', 'required'),
            array('quantity, product_category_id, request_material_header_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('material_name', 'length', 'max' => 100),
            array('length, width, height, weight', 'length', 'max' => 10),
            // The following rule is used by search().
            array('id, quantity, material_name, length, width, height, weight, product_category_id, request_material_header_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchaseDetails' => array(self::HAS_MANY, 'PurchaseDetail', 'request_material_detail_id'),
            'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
            'requestMaterialHeader' => array(self::BELONGS_TO, 'RequestMaterialHeader', 'request_material_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'quantity' => 'Quantity',
            'material_name' => 'Material Name',
            'length' => 'Length',
            'width' => 'Width',
            'height' => 'Height',
            'weight' => 'Weight',
            'product_category_id' => 'Product Category',
            'request_material_header_id' => 'Request Material Header',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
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

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}