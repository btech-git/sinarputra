<?php
$this->breadcrumbs = array(
    'Purchase Payment' => array('admin'),
    'Create',
);
?>

<h1>Create Payment Supplier</h1>

<?php $this->renderPartial('_form', array(
    'purchasePayment' => $purchasePayment,
    'purchaseInvoice' => $purchaseInvoice,
    'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
    'supplier' => $supplier,
    'supplierDataProvider' => $supplierDataProvider,
)); ?>