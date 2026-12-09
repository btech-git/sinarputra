<?php
//$purchase as a PurchaseHeader model

$this->breadcrumbs = array(
    'PurchaseItem' => array('/transaction/purchaseItem/create'),
    'View',
);
?>

<style>
    table {
        margin-bottom: 0px;
    }
</style>

<h1>Permintaan Bahan Penunjang #<?php echo $requestItem->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $requestItem,
    'attributes' => array(
        array(
            'label' => 'Permintaan Bahan Penunjang #',
            'value' => $requestItem->getCodeNumber(RequestItemHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $requestItem->transaction_date),
        ),
        array(
            'label' => 'Catatan',
            'value' => $requestItem->note,
        ),
        array(
            'label' => 'User Request',
            'value' => $requestItem->admin->username,
        ),
        array(
            'label' => 'Tanggal Input',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy H:mm:s", $requestItem->created_datetime),
        ),
    ),
)); ?>

<hr />

<fieldset>
    <legend>Item</legend>
    
    <table>
        <thead>
            <tr>
                <th style="text-align: center">Kode</th>
                <th style="text-align: center">Item</th>
                <th style="text-align: center">Deskipsi</th>
                <th style="text-align: center">Quantity</th>
                <th style="text-align: center">Satuan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($requestItem->requestItemDetails as $detail): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'item.code')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'item.description')); ?></td>
                    <td style="text-align: center;"><?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="text-align: right; font-weight: bold" colspan="3">Total:</td>
                <td style="text-align: center; font-weight: bold; border-top: 1px solid">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestItem->totalQuantity)); ?>
                </td>
                <td></td>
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
                <th style="background-color:yellow; text-align: center">Note</th>
                <th style="background-color:yellow; text-align: center">Code</th>
                <th style="background-color:yellow; text-align: center">Item</th>
                <th style="background-color:yellow; text-align: center">Quantity</th>
                <th style="background-color:yellow; text-align: center">Satuan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($requestItem->requestItemDetails as $detail): ?>
                <?php foreach ($detail->purchaseItemDetails as $itemDetail): ?>
                    <tr>
                        <td><?php echo CHtml::encode($itemDetail->purchaseItemHeader->getCodeNumber(PurchaseItemHeader::CN_CONSTANT)); ?></td>
                        <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($itemDetail, 'purchaseItemHeader.date'))); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($itemDetail, 'purchaseItemHeader.supplier.company')); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($itemDetail, 'purchaseItemHeader.note')); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($itemDetail, 'item.code')); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($itemDetail, 'item.name')); ?></td>
                        <td style="text-align: center;"><?php echo CHtml::encode(CHtml::value($itemDetail, 'quantity')); ?></td>
                        <td><?php echo CHtml::encode(CHtml::value($itemDetail, 'item.unit.name')); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="text-align: right; font-weight: bold" colspan="6">Total:</td>
                <td style="text-align: center; font-weight: bold; border-top: 1px solid">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestItem->totalQuantityPurchase)); ?>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</fieldset>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $requestItem->id), array('target' => '_blank')); ?>
</div>

<br /><hr />

<fieldset>
    <legend>Attached Files</legend>

    <?php if (!empty($postImages)): ?>
        <?php foreach ($postImages as $postImage): ?>
            <?php $src = Yii::app()->baseUrl . '/images/requestItem/' . $postImage->fullFilename; ?>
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