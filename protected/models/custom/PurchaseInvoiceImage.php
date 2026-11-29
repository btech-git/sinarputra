<?php

class PurchaseInvoiceImage extends PurchaseInvoiceImageBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getFullFilename() {
        return $this->id . '-' . $this->filename;
    }
}
