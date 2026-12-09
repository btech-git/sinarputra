<?php
//$purchase as a PurchaseHeader model

$this->breadcrumbs = array(
    'FPP Material' => array('create'),
    'View',
);
?>

<style>
    table {
        margin-bottom: 0px;
    }
</style>

<h1>Permintaan Material #<?php echo $requestMaterial->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $requestMaterial,
    'attributes' => array(
        array(
            'label' => 'Permintaan Bahan Penunjang #',
            'value' => $requestMaterial->getCodeNumber(RequestMaterialHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $requestMaterial->transaction_date),
        ),
        array(
            'label' => 'Catatan',
            'value' => $requestMaterial->note,
        ),
        array(
            'label' => 'User Request',
            'value' => $requestMaterial->admin->username,
        ),
        array(
            'label' => 'Tanggal Input',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy H:mm:s", $requestMaterial->created_datetime),
        ),
    ),
)); ?>

<hr />

<fieldset>
    <legend>Material</legend>
    
    <table>
        <thead>
            <tr>
                <th style="text-align: center">Nama Material</th>
                <th style="text-align: center">Kategori</th>
                <th style="text-align: center">Tbl/Dmtr</th>
                <th style="text-align: center">Lbr/Dmtr</th>
                <th style="text-align: center">Panjang</th>
                <th style="text-align: center">Berat</th>
                <th style="text-align: center">Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($requestMaterial->requestMaterialDetails as $detail): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'material_name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?></td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'height'))); ?>
                    </td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'width'))); ?>
                    </td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'length'))); ?>
                    </td>
                    <td style="text-align: right;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
                    </td>
                    <td style="text-align: center;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="text-align: right; font-weight: bold" colspan="5">Total:</td>
                <td style="text-align: right; font-weight: bold; border-top: 1px solid">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $requestMaterial->totalWeight)); ?>
                </td>
                <td style="text-align: center; font-weight: bold; border-top: 1px solid">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestMaterial->totalQuantity)); ?>
                </td>
            </tr>
        </tfoot>
    </table>
</fieldset>

<hr />

<fieldset>
    <legend>Purchasing</legend>
    
    <table>
        <thead>
            <tr>
                <th style="background-color:yellow; text-align: center">PO #</th>
                <th style="background-color:yellow; text-align: center">Tanggal</th>
                <th style="background-color:yellow; text-align: center">Supplier</th>
                <th style="background-color:yellow; text-align: center">Item</th>
                <th style="background-color:yellow; text-align: center">Kategori</th>
                <th style="background-color:yellow; text-align: center">Tbl/Dmtr</th>
                <th style="background-color:yellow; text-align: center">Lbr/Dmtr</th>
                <th style="background-color:yellow; text-align: center">Panjang</th>
                <th style="background-color:yellow; text-align: center">Berat</th>
                <th style="background-color:yellow; text-align: center">Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php $totalQuantity = 0; ?>
            <?php $totalWeight = '0.00'; ?>
            <?php foreach ($requestMaterial->requestMaterialDetails as $detail): ?>
                <?php foreach ($detail->purchaseDetails as $purchaseDetail): ?>
                    <?php $quantity = CHtml::value($purchaseDetail, 'quantity'); ?>
                    <?php $weight = CHtml::value($purchaseDetail, 'weight'); ?>
            
                    <tr>
                        <td><?php echo CHtml::encode($purchaseDetail->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT)); ?></td>
                        <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($purchaseDetail, 'purchaseHeader.date'))); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'purchaseHeader.supplier.company')); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'product_name')); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productCategory.name')); ?></td>
                        <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'height')); ?></td>
                        <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'width')); ?></td>
                        <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'length')); ?></td>
                        <td style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $weight)); ?></td>
                        <td style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?></td>
                    </tr>
                    
                    <?php $totalQuantity += $quantity; ?>
                    <?php $totalWeight += $weight; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="text-align: right; font-weight: bold" colspan="8">Total:</td>
                <td style="text-align: center; font-weight: bold; border-top: 1px solid">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalWeight)); ?>
                </td>
                <td style="text-align: center; font-weight: bold; border-top: 1px solid">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
                </td>
            </tr>
        </tfoot>
    </table>
</fieldset>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $requestMaterial->id), array('target' => '_blank')); ?>
</div>

<br /><hr />

<fieldset>
    <legend>Attached Files</legend>

    <?php if (!empty($postImages)): ?>
        <?php foreach ($postImages as $postImage): ?>
            <?php $src = Yii::app()->baseUrl . '/images/requestMaterial/' . $postImage->fullFilename; ?>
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