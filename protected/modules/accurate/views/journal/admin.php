<?php
/* @var $this JournalController */
/* @var $model AccurateJournalHeader */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Accurate' => array('default/index'),
    'Jurnal',
);
?>
<h1>Jurnal dari Accurate</h1>

<p><?php echo CHtml::link('Kembali ke halaman import', array('default/index')); ?></p>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'accurate-journal-grid',
    'dataProvider' => $dataProvider,
    'filter' => $model,
    'columns' => array(
        array(
            'name' => 'transaction_number',
            'type' => 'raw',
            'value' => 'CHtml::link(CHtml::encode($data->transaction_number), array("view", "id" => $data->id))',
        ),
        'transaction_date',
        'description',
        'branch_name',
        array(
            'name' => 'total_debit',
            'value' => 'number_format($data->total_debit, 2)',
            'htmlOptions' => array('style' => 'text-align: right'),
            'filter' => false,
        ),
        array(
            'name' => 'total_credit',
            'value' => 'number_format($data->total_credit, 2)',
            'htmlOptions' => array('style' => 'text-align: right'),
            'filter' => false,
        ),
        array(
            'name' => 'updated_datetime',
            'filter' => false,
        ),
    ),
));
?>
