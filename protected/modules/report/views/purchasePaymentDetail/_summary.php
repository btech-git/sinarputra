<?php
Yii::app()->clientScript->registerCss('_report', '
     @page {
        size:auto;
        margin: 5px 0px 0px 0px;
    }

	.width2-1 { width: 8% }
	.width2-2 { width: 7% }
	.width2-3 { width: 15% }
	.width2-4 { width: 9% }
	.width2-5 { width: 10% }
	.width2-6 { width: 6% }
	.width2-7 { width: 15% }
	.width2-8 { width: 10% }
	.width2-9 { width: 10% }
	.width2-10 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Pelunasan Pembelian</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <thead>
        <tr id="header1">
            <th class="width1-1" style="border-bottom: 2px solid;">Pelunasan #</th>
            <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
            <th class="width1-3" style="border-bottom: 2px solid;">Supplier</th>
            <th class="width1-4" style="border-bottom: 2px solid;">TT #</th>
            <th class="width1-5" style="border-bottom: 2px solid;">Akun Terima</th>
            <th class="width1-6" style="border-bottom: 2px solid;">Jenis Bayar</th>
            <th class="width1-7" style="border-bottom: 2px solid;">Memo</th>
            <th class="width1-8" style="border-bottom: 2px solid;">Total</th>
            <th class="width1-9" style="border-bottom: 2px solid;">Pembayaran</th>
            <th class="width1-10" style="border-bottom: 2px solid;">Sisa</th>
        </tr>
    </thead>

    <tbody>
        <?php $totalPayable = '0.00'; ?>
        <?php $totalPayment = '0.00'; ?>
        <?php $totalRemaining = '0.00'; ?>
        
        <?php foreach ($purchasePaymentSummary->dataProvider->data as $header): ?>
            <?php foreach ($header->purchasePaymentDetails as $detail): ?>
                <?php $payableAmount = CHtml::value($detail, 'payable_amount'); ?>
                <?php $paymentAmount = CHtml::value($detail, 'amount'); ?>
                <?php $remainingAmount = CHtml::value($detail, 'remainingAmount'); ?>
        
                <tr>
                    <td><?php echo CHtml::encode($header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT)); ?></td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
                    <td><?php echo CHtml::encode($detail->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT));?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'paymentType.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $payableAmount)); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $paymentAmount)); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $remainingAmount)); ?>
                    </td>
                </tr>
                
                <?php $totalPayable += $payableAmount; ?>
                <?php $totalPayment += $paymentAmount; ?>
                <?php $totalRemaining += $remainingAmount; ?>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td style="text-align: right; font-weight: bold; border-top: 1px solid" colspan="7">TOTAL</td>
            <td style="text-align: right; font-weight: bold; border-top: 1px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPayable)); ?>
            </td>
            <td style="text-align: right; font-weight: bold; border-top: 1px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPayment)); ?>
            </td>
            <td style="text-align: right; font-weight: bold; border-top: 1px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalRemaining)); ?>
            </td>
        </tr>
    </tfoot>
</table>