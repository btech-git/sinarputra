<?php

class RequestItemHeader extends RequestItemHeaderBase {

    const CN_CONSTANT = 'RQI';
    
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
    
    public function getTotalQuantity() {
        $total = 0; 
        
        foreach ($this->requestItemDetails as $detail) {
            if ($detail->is_inactive == 0) {
                $total += $detail->quantity;
            }
        }
        
        return $total;
    }
    
    public function getTotalQuantityPurchase() {
        $total = 0; 
        
        foreach ($this->requestItemDetails as $requestDetail) {
            foreach ($requestDetail->purchaseItemDetails as $purchaseDetail) {
                if ($purchaseDetail->is_inactive == 0) {
                    $total += $purchaseDetail->quantity;
                }
            }
        }
        
        return $total;
    }
}