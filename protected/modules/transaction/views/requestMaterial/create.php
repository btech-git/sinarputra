<?php
$this->breadcrumbs = array(
    'Request Material' => array('admin'),
    'Create',
);
?>

<h1>Permintaan Material</h1>

<?php echo $this->renderPartial('_form', array(
    'requestMaterial' => $requestMaterial,
)); ?>
