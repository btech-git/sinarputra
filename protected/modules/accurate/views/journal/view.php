<?php
/* @var $this JournalController */
/* @var $journal AccurateJournalHeader */
/* @var $detailsDataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Accurate' => array('default/index'),
    'Jurnal' => array('admin'),
    $journal->transaction_number,
);
?>
<h1>Jurnal <?php echo CHtml::encode($journal->transaction_number); ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $journal,
    'attributes' => array(
        'transaction_number',
        'transaction_date',
        'description',
        'branch_name',
        array('name' => 'total_debit', 'value' => number_format($journal->total_debit, 2)),
        array('name' => 'total_credit', 'value' => number_format($journal->total_credit, 2)),
        array('label' => 'ID Accurate', 'value' => $journal->accurate_id),
        'updated_datetime',
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'accurate-journal-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'line_number',
        'account_number',
        'account_name',
        array('name' => 'debit', 'value' => 'number_format($data->debit, 2)', 'htmlOptions' => array('style' => 'text-align: right')),
        array('name' => 'credit', 'value' => 'number_format($data->credit, 2)', 'htmlOptions' => array('style' => 'text-align: right')),
        'memo',
        'department_name',
        'project_name',
    ),
));
?>
