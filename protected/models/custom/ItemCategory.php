<?php

class ItemCategory extends ItemCategoryBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getServiceCategory() {
        return ($this->is_service_category) ? 'Jasa' : 'Barang';
    }
}