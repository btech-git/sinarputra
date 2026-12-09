<?php

class PurchaseItemDetail extends PurchaseItemDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotal() {
        return $this->quantity * $this->unit_price - $this->discount_amount;
    }

    public function getTotalReceived() {
        $total = 0;

        foreach ($this->receiveItemDetails as $detail) {
            if ((int) $detail->is_inactive === 0) {
                $total += $detail->quantity;
            }
        }

        return $total;
    }

    public function getRemainingQuantity() {
        return $this->quantity - $this->totalReceived;
    }

    public function getReportDiscountItem() {
        return ($this->purchaseItemHeader->discount > 0) ? $this->unit_price * $this->purchaseItemHeader->discount / 100 : 0.00;
    }

    public function getReportTotalBeforeDiscountItem() {
        return $this->quantity * $this->unit_price;
    }

    public function getReportTaxItem() {
        return ((int) $this->purchaseItemHeader->is_tax == 1) ? $this->total * $this->purchaseItemHeader->tax_percentage / 100 : 0.00;
    }

    public function getReportTaxService() {
        
        return ((int) $this->purchaseItemHeader->is_tax_income == 1 && $this->is_service_category == 1) ? ($this->reportTotalBeforeDiscountItem - $this->discount_amount) * $this->purchaseItemHeader->tax_income_percentage / 100 : 0.00;
    }

    public function getReportTotalAfterTaxItem() {
        return $this->reportTotalBeforeDiscountItem + $this->reportTaxItem - $this->discount_amount - $this->reportTaxService;
    }

}
