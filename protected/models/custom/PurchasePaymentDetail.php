<?php

class PurchasePaymentDetail extends PurchasePaymentDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
    
    public function getRemainingAmount() {
        
        return $this->payable_amount - $this->amount;
    }
}
