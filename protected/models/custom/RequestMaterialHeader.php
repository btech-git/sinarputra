<?php

class RequestMaterialHeader extends RequestMaterialHeaderBase {

    const CN_CONSTANT = 'RQM';
    
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
    
    public function getTotalWeight() {
        $total = 0; 
        
        foreach ($this->requestMaterialDetails as $detail) {
            if ($detail->is_inactive == 0) {
                $total += $detail->weight;
            }
        }
        
        return $total;
    }
    
    public function getTotalQuantity() {
        $total = 0; 
        
        foreach ($this->requestMaterialDetails as $detail) {
            if ($detail->is_inactive == 0) {
                $total += $detail->quantity;
            }
        }
        
        return $total;
    }
    
    public function getTotalQuantityPurchase() {
        $total = 0; 
        
        foreach ($this->requestMaterialDetails as $requestDetail) {
            foreach ($requestDetail->purchaseDetails as $purchaseDetail) {
                if ($purchaseDetail->is_inactive == 0) {
                    $total += $purchaseDetail->quantity;
                }
            }
        }
        
        return $total;
    }
}