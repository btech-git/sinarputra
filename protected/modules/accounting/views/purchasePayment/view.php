<?php $this->breadcrumbs = array(
    'Purchase Return' => array('/transaction/purchaseReturn/create'),
    'View',
); ?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Pelunasan #',
            'value' => $model->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $model->date),
        ),
        array(
            'label' => 'Supplier',
            'value' => $model->supplier->company,
        ),
        array(
            'label' => 'TOP (days)',
            'value' => $model->supplier->invoice_due_days,
        ),
        array(
            'label' => 'Catatan',
            'value' => $model->note,
        ),
        array(
            'label' => 'Status',
            'value' => $model->is_inactive == 0 ? 'Active' : 'Inactive',
        ),
        array(
            'label' => 'Created By',
            'value' => $model->admin->name,
        ),
        array(
            'label' => 'Created Date',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy H:mm:s", $model->created_datetime),
        ),
    ),
)); ?>

<div>
    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>No. Dok / Inv</th>
                <th>Tanggal</th>
                <th>Akun</th>
                <th>Tipe Pembayaran</th>
                <th>Memo</th>
                <th>Invoice (Rp)</th>
                <th>Pembayaran (Rp)</th>
                <th>Sisa (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($detailsDataProvider->data as $detail): ?>
                <tr>
                    <td><?php echo CHtml::encode($detail->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT)); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoice.supplier_document_number')); ?></td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", CHtml::value($detail, 'purchaseInvoice.date'))); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'paymentType.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'purchaseInvoice.grand_total'))); ?>
                    </td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
                    </td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'purchaseInvoice.payableAmount'))); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color: aquamarine">
                <td colspan="6" style="text-align: right; font-weight: bold">Total:</td>
                <td style="text-align: right; font-weight: bold">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalInvoice'))); ?>
                </td>
                <td style="text-align: right;font-weight: bold">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalAmount'))); ?>
                </td>
                <td style="text-align: right; font-weight: bold">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalRemaining'))); ?>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id'=>$model->id), array('target'=>'_blank'));  ?>
</div>