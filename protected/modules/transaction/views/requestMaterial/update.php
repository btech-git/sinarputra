<?php
$this->breadcrumbs = array(
    'Permintaan Material' => array('admin'),
    'Update',
);
?>

<h1>Update Permintaan Material</h1>

<?php echo $this->renderPartial('_form', array(
    'requestMaterial' => $requestMaterial,
)); ?>
