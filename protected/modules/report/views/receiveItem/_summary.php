<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 30% }
	.width1-4 { width: 10% }
	.width1-5 { width: 30% }

	.width2-1 { width: 25% }
	.width2-2 { width: 15% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Penerimaan Bahan Penunjang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Tanggal</th>
        <th class="width1-2">Penerimaan #</th>
        <th class="width1-3">Supplier</th>
        <th class="width1-4">PO #</th>
        <th class="width1-5">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Item</th>
                    <th class="width2-2">Category</th>
                    <th class="width2-3">Qty Order</th>
                    <th class="width2-4">Qty Terima</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($receiveItemSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(ReceiveItemHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'purchaseItemHeader.supplier.company')); ?></td>
            <td class="width1-4">
                <?php echo $header->purchaseItemHeader ? CHtml::encode($header->purchaseItemHeader->getCodeNumber(PurchaseItemHeader::CN_CONSTANT)) : ''; ?>
            </td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>
                    <?php foreach ($header->receiveItemDetails as $detail): ?>
                        <tr>
                            <td class="width2-1">
                                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseItemDetail.item.name')); ?>
                            </td>
                            <td class="width2-2">
                                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseItemDetail.item.itemCategory.name')); ?>
                            </td>
                            <td class="width2-3" style="text-align: center">
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'purchaseItemDetail.quantity'))); ?>
                            </td>
                            <td class="width2-4" style="text-align: center">
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
</table>