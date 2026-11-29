<?php
$this->breadcrumbs = array(
    'Purchase Item' => array('admin'),
    'Update',
);
?>

<h1>Update Permintaan Bahan Penunjang</h1>

<?php echo $this->renderPartial('_form', array(
    'requestItem' => $requestItem,
    'item' => $item,
    'itemDataProvider' => $itemDataProvider,
)); ?>
