<?php
$this->breadcrumbs = array(
    'Purchase Item' => array('admin'),
    'Update',
);
?>

<h1>Update Pembelian Bahan Penunjang</h1>

<?php echo $this->renderPartial('_form', array(
    'purchaseItem' => $purchaseItem,
    'supplier' => $supplier,
    'supplierDataProvider' => $supplierDataProvider,
    'requestItemDetail' => $requestItemDetail,
    'requestItemDataProvider' => $requestItemDataProvider,
)); ?>
