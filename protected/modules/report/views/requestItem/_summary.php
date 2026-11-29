<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 3% }
	.width1-2 { width: 7% }
	.width1-3 { width: 8% }
	.width1-4 { width: 10% }
	.width1-5 { width: 20% }
	.width1-6 { width: 20% }
	.width1-7 { width: 20% }
	.width1-8 { width: 5% }
	.width1-9 { width: 5% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Form Permintaan Pembelian Barang Penunjang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <thead>
        <tr id="header1">
            <th class="width1-1" style="border-bottom: 2px solid;">No</th>
            <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
            <th class="width1-3" style="border-bottom: 2px solid;">FPP #</th>
            <th class="width1-4" style="border-bottom: 2px solid;">User</th>
            <th class="width1-5" style="border-bottom: 2px solid;">Note</th>
            <th class="width1-6" style="border-bottom: 2px solid;">Nama Barang</th>
            <th class="width1-7" style="border-bottom: 2px solid;">Ukuran</th>
            <th class="width1-8" style="border-bottom: 2px solid;">Quantity</th>
            <th class="width1-9" style="border-bottom: 2px solid;">Satuan</th>
        </tr>
    </thead>
    
    <tbody>
    <?php $totalQuantity = 0; ?>
    <?php $runningNumber = 1; ?>
        
    <?php foreach ($requestItem->dataProvider->data as $header): ?>
        <?php foreach ($header->requestItemDetails as $detail): ?>
            <?php $quantity = CHtml::value($detail, 'quantity'); ?>
            <tr>
                <td style="text-align: center"><?php echo CHtml::encode($runningNumber); ?></td>
                <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->transaction_date))); ?></td>
                <td><?php echo CHtml::encode($header->getCodeNumber(RequestItemHeader::CN_CONSTANT)); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($header, 'admin.name')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($detail, 'item.description')); ?></td>
                <td style="text-align: center">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?>
                </td>
                <td><?php echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?></td>
            </tr>
            <?php $totalQuantity += $quantity; ?>
            <?php $runningNumber++; ?>
        <?php endforeach; ?>    
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" style="text-align: right; font-weight: bold; border-top: 1px solid">TOTAL</td>
            <td style="text-align: center; font-weight: bold; border-top: 1px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
            </td>
            <td style="border-top: 1px solid">&nbsp;</td>
        </tr>
    </tfoot>
</table>