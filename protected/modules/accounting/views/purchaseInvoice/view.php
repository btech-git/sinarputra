<?php
$this->breadcrumbs = array(
    'Purchase Invoice' => array('receiveList'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Invoice Pembelian #',
            'value' => $transactionNumber,
        ),
        array(
            'label' => 'Tanggal Transaksi',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $model->date),
        ),
        array(
            'label' => 'Material / Barang Penunjang',
            'value' => CHtml::encode(CHtml::value($model, 'purchasingStatus')),
        ),
        array(
            'label' => 'Supplier',
            'value' => CHtml::encode(CHtml::value($model, 'supplier.company')),
        ),
        array(
            'label' => 'TOP (days)',
            'value' => CHtml::encode(CHtml::value($model, 'supplier.invoice_due_days')),
        ),
        array(
            'label' => 'No. Dok / Inv',
            'value' => CHtml::encode(CHtml::value($model, 'supplier_document_number')),
        ),
        array(
            'label' => 'Tanggal Dok / Inv',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $model->supplier_invoice_date),
        ),
        array(
            'label' => 'F. Pajak #',
            'value' => CHtml::encode(CHtml::value($model, 'supplier_invoice_tax_number')),
        ),
        array(
            'label' => 'Penerimaan #',
            'value' => isset($model->receiveHeader) ? $model->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT) : $model->receiveItemHeader->getCodeNumber(ReceiveItemHeader::CN_CONSTANT)
        ),
        array(
            'label' => 'Tanggal Terima',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", isset($model->receiveHeader) ? $model->receiveHeader->date : $model->receiveItemHeader->date),
        ),
        array(
            'label' => 'Note Penerimaan',
            'value' => isset($model->receiveHeader) ? $model->receiveHeader->note : $model->receiveItemHeader->note,
        ),
        array(
            'label' => 'Catatan',
            'value' => $model->note,
        ),
    ),
)); ?>

<?php if ($model->is_item) : ?>
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'purchase-invoice-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            array(
                'header' => 'Code',
                'value' => 'CHtml::encode(CHtml::value($data, "purchaseItemDetail.item.code"))'
            ),
            array(
                'header' => 'Product Name',
                'value' => 'CHtml::encode(CHtml::value($data, "purchaseItemDetail.item.name"))'
            ),
            'quantity',
            array(
                'header' => 'Harga',
                'value' => 'number_format($data->purchaseItemDetail->unit_price, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Discount',
                'value' => 'number_format($data->purchaseItemDetail->discount_amount, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Total',
                'value' => 'number_format($data->total, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
        ),
    )); ?>
<?php else : ?>
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'purchase-invoice-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            array(
                'header' => 'Product Name',
                'value' => 'CHtml::encode(CHtml::value($data, "product_name"))'
            ),
            'length',
            'width',
            'height',
            array(
                'header' => 'Quantity',
                'value' => 'number_format($data->quantity, 0)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Berat',
                'value' => 'number_format($data->weight, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Harga',
                'value' => 'number_format($data->unit_price, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Diskon',
                'value' => 'number_format($data->discount_amount, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Total',
                'value' => 'number_format($data->total, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
        ),
    )); ?>
<?php endif; ?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->subTotal)); ?>
        </td>
    </tr>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">
            Disc: <?php echo empty($model->receiveHeader) ? CHtml::encode($model->receiveItemHeader->purchaseItemHeader->discount) : 0; ?>%
        </td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->discount_amount)); ?>
        </td>
    </tr>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">
            PPN <?php echo empty($model->receiveHeader) ? CHtml::encode($model->receiveItemHeader->purchaseItemHeader->tax_percentage) : CHtml::encode($model->receiveHeader->purchaseHeader->tax_percentage); ?>%:
        </td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->calculatedTax)); ?>
        </td>
    </tr>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">
            PPh <?php echo empty($model->receiveHeader) ? CHtml::encode($model->receiveItemHeader->purchaseItemHeader->tax_income_percentage) : CHtml::encode($model->receiveHeader->purchaseHeader->tax_income_percentage); ?>%:
        </td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->calculatedTaxIncome)); ?>
        </td>
    </tr>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->grandTotal)); ?>
        </td>
    </tr>
</table>

<br /><hr />

<fieldset>
    <legend>Attached Files</legend>

    <?php if (!empty($postImages)): ?>
        <?php foreach ($postImages as $postImage): ?>
            <?php $src = Yii::app()->baseUrl . '/images/purchaseInvoice/' . $postImage->fullFilename; ?>
            <?php if ($postImage->extension == 'pdf'): ?>
                <div class="row" style="font-size: 24px; margin: 16px 0">
                    <?php echo CHtml::link($postImage->filename, $src, array('target' => '_blank')); ?>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="small-3 columns">
                        <div style="margin-bottom:.5rem">
                            <?php echo CHtml::image($src, "Files # " . $postImage->id, array('width' => 500, 'height' => 300,)); ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</fieldset>

<div id="link">
    <?php echo CHtml::link('Create', array('receiveList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
</div>