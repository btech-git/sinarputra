<?php
Yii::app()->clientScript->registerScript('memo', '
    $("#header").addClass("hide");
    $("#mainmenu").addClass("hide");
    $(".breadcrumbs").addClass("hide");
    $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
    .hcolumn1 { width: 50% }
    .hcolumn2 { width: 50% }

    .hcolumn1header { width: 20% }
    .hcolumn1value { width: 80% }
    .hcolumn2header { width: 20% }
    .hcolumn2value { width: 80% }

    .sig1 { width: 33%; border: 1px solid; padding-top:0px; }
    .sig2 { width: 33%; border: 1px solid; padding-top:0px; }
    .sig3 { width: 33%; border: 1px solid; padding-top:0px; }
    
    @page {
        size:auto;
        margin: 5px 0px 0px 0px;
    }
');
?>

<?php $count = count($model->purchasePaymentDetails); ?>

<?php $pageSize = 20; ?>
<?php $pageNumber = intval($count / $pageSize) + intval($count % $pageSize > 0); ?>
<?php $pageNumber = ($pageNumber > 0) ? $pageNumber : 1; ?>

<?php foreach (range(1, $pageNumber) as $num): ?>
    <div id="memoheader">
        <div class="memo-logo"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/SPM LOGO FINAL.jpg" alt="" width="100%"/></div>
        <div class="memo-title">
            <div style="font-size: 16px">PT. SINAR PUTRA METALINDO</div>
            <div style="font-size: 14px">PEMBAYARAN SUPPLIER</div>
        </div>
        <div class="clear"></div>
    </div>

    <br /><br /><br />

    <div class="memonote">
        <div class="divtable">
            <div class="divtablecell hcolumn1">
                <div class="divtable">
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">Pembayaran #</div>
                        <div class="divtablecell info hcolumn1value">
                            : <?php echo CHtml::encode($model->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT)); ?>
                        </div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">Tanggal</div>
                        <div class="divtablecell info hcolumn1value">
                            : <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($model, 'date')))); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="divtablecell hcolumn2">
                <div class="divtable">
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn2header">Supplier</div>
                        <div class="divtablecell info hcolumn2value" style="font-weight: bold">
                            : <?php echo CHtml::encode(CHtml::value($model, 'supplier.company')); ?>
                        </div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">TOP (days)</div>
                        <div class="divtablecell info hcolumn1value">
                            : <?php echo CHtml::encode(CHtml::value($model, 'supplier.invoice_due_days')); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br />
    
    <table class="memo">
        <tr id="theader">
            <th style="width: 3%">No.</th>
            <th style="width: 8%">No. Dok / Inv</th>
            <th style="width: 7%">Tanggal</th>
            <th style="width: 15%">Nama Akun</th>
            <th>Memo</th>
            <th style="width: 8%">Invoice (Rp)</th>
            <th style="width: 8%">Pembayaran (Rp)</th>
            <th style="width: 8%">Sisa (Rp)</th>
        </tr>

        <?php $totalInvoice = '0.00'; ?>
        <?php $totalPayment = '0.00'; ?>
        <?php $totalRemaining = '0.00'; ?>
        <?php foreach ($model->purchasePaymentDetails as $i => $detail): ?>
            <?php $invoiceAmount = CHtml::value($detail, 'payable_amount'); ?>
            <?php $paymentAmount = CHtml::value($detail, 'amount'); ?>
            <?php $remainingAmount = CHtml::value($detail, 'purchaseInvoice.payableAmount'); ?>
        
            <tr class="titems">
                <td style="text-align: center"><?php echo $i + 1; ?></td>
                <td><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoice.supplier_document_number')); ?></td>
                <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", CHtml::value($detail, 'purchaseInvoice.date'))); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                <td style="text-align: right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceAmount)); ?>
                </td>
                <td style="text-align: right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $paymentAmount)); ?>
                </td>
                <td style="text-align: right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $remainingAmount)); ?>
                </td>
            </tr>
            
            <?php $totalInvoice += $invoiceAmount; ?>
            <?php $totalPayment += $paymentAmount; ?>
            <?php $totalRemaining += $remainingAmount; ?>
        <?php endforeach; ?>
        <?php for ($j = 15, $i = $i % $j + 1; $j > $i; $j--): ?>
            <tr class="titems">
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        <?php endfor; ?>
        <tr>
            <td style="border-top: 1px solid; text-align: right; font-weight: bold" colspan="5">Total</td>
            <td style="border-top: 1px solid; text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalInvoice)); ?>
            </td>
            <td style="border-top: 1px solid; text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPayment)); ?>
            </td>
            <td style="border-top: 1px solid; text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalRemaining)); ?>
            </td>
        </tr>
    </table>

    <?php if ($num < $pageNumber): ?>
        <div style="page-break-after: always"></div>
    <?php endif; ?>
<?php endforeach; ?>
      
<div>
    <p>Catatan: <?php echo CHtml::encode(CHtml::value($model, 'note')); ?></p>
</div>

<div class="memosig">
    <div style="font-style: italic;" class="divtable">
        <div class="divtablecell sig1">
            <div style="font-weight:bold; border-bottom: 1px solid">Dibuat,</div>
            <div style="height: 80px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($model, 'admin.name')); ?></div>
            <div>Finance</div>
        </div>
        <div class="divtablecell sig1">
            <div style="font-weight:bold; border-bottom: 1px solid">Diketahui,</div>
            <div style="height: 80px;"></div>
            <div><?php echo 'Lita Yuliani'; ?></div>
            <div>Supervisor</div>
        </div>
        <div class="divtablecell sig1">
            <div style="font-weight:bold; border-bottom: 1px solid">Disetujui,</div>
            <div style="height: 80px;"></div>
            <div><?php echo 'Erlang Sigit'; ?></div>
            <div>Manager</div>
        </div>
    </div>
</div>

<div>
    <p style="text-align: center; font-size: 10px">
        Office / Workshop: <br />
        Jl. Johar Blok F6 No. 3A-B Delta Silicon II Industrial Park, Lippo Cikarang - Bekasi 17550<br />
        Telp Hunting: (021)89904100, 89904500, 29577584-6 Fax: (021) 89904145<br />
        Email: sales@sinarputrametalindo.com
    </p>
</div>