<?php

class PurchasePaymentHeader extends PurchasePaymentHeaderBase {

    const CN_CONSTANT = 'PPAY';
    public $search_invoice;
    
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotalAmount() {
        $total = '0.00';

        foreach ($this->purchasePaymentDetails as $detail) {
            if ($detail->is_inactive == 0) {
                $total += $detail->amount;
            }
        }

        return $total;
    }

    public function getTotalInvoice() {
        $total = '0.00';

        foreach ($this->purchasePaymentDetails as $detail) {
            if ($detail->is_inactive == 0) {
                $total += $detail->purchaseInvoice->grand_total;
            }
        }

        return $total;
    }

    public function getTotalRemaining() {
        
        return $this->totalInvoice - $this->totalAmount;
    }

    public function getInvoiceList() {
        $InvoiceList = array();

        foreach ($this->purchasePaymentDetails as $detail) {
            $InvoiceList[] = $detail->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT) . ', ';
        }

        return $this->search_invoice = implode('', $InvoiceList);
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.created_datetime', $this->created_datetime, true);
        $criteria->compare('t.admin_id_updated', $this->admin_id_updated);
        $criteria->compare('t.updated_datetime', $this->updated_datetime, true);
        $criteria->compare('t.supplier_id', $this->supplier_id);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
            ),
            'sort' => array(
                'defaultOrder' => 't.id DESC',
            ),
        ));
    }
}