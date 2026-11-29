<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $is_inactive
 * @property integer $is_service_category
 *
 * @property Item[] $items
 */
class ItemCategoryBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_item_category';
    }

    public function rules() {
        return array(
            array('name', 'required'),
            array('is_inactive, is_service_category', 'numerical', 'integerOnly' => true),
            array('name', 'length', 'max' => 60),
            // The following rule is used by search().
            array('id, name, is_inactive, is_service_category', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'items' => array(self::HAS_MANY, 'Item', 'item_category_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'name' => 'Name',
            'is_service_category' => 'Item / Jasa?',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.is_service_category', $this->is_service_category);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}