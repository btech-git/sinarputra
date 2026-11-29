<?php
$this->breadcrumbs = array(
    'Purchase Payment' => array('admin'),
    'Update',
);
?>

<h1>Update Payment Supplier</h1>

<?php $this->renderPartial('_form', array(
    'purchasePayment' => $purchasePayment,
    'purchaseInvoice' => $purchaseInvoice,
    'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
    'supplier' => $supplier,
    'supplierDataProvider' => $supplierDataProvider,
)); ?>