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

    .sig1 { width: 25%; border: 1px solid; padding-top:0px;}
    .sig2 { width: 25%; border: 1px solid; padding-top:0px;}
    .sig3 { width: 25%; border: 1px solid; padding-top:0px; }
    .sig4 { width: 25%; border: 1px solid; padding-top:0px; }
        
    @page {
        size:auto;
        margin: 5px 0px 0px 0px;
    }
');
?>

<?php $count = count($purchaseItem->purchaseItemDetails); ?>

<?php $pageSize = 20; ?>
<?php $pageNumber = intval($count / $pageSize) + intval($count % $pageSize > 0); ?>
<?php $pageNumber = ($pageNumber > 0) ? $pageNumber : 1; ?>

<?php foreach (range(1, $pageNumber) as $num): ?>
    <div id="memoheader">
        <div class="memo-logo"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/SPM LOGO FINAL.jpg" alt="" width="100%"/></div>
        <div class="memo-title">
            <div style="font-size: 16px">PT. SINAR PUTRA METALINDO</div>
            <div style="font-size: 14px">PURCHASE ORDER</div>
        </div>
        <div class="clear"></div>
    </div>

    <br /><br /><br /><br />

    <div class="memonote">
        <div class="divtable">
            <div class="divtablecell hcolumn1">
                <div class="divtable">
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">PO</div>
                        <div class="divtablecell info hcolumn1value">
                            : <?php echo CHtml::encode($purchaseItem->getCodeNumber(PurchaseItemHeader::CN_CONSTANT)); ?>
                        </div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">Tanggal</div>
                        <div class="divtablecell info hcolumn1value">
                            : <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseItem, 'date')))); ?>
                        </div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn2header">Phone</div>
                        <div class="divtablecell info hcolumn2value">: <?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.phone')); ?></div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn2header">Fax</div>
                        <div class="divtablecell info hcolumn2value">: <?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.fax')); ?></div>
                    </div>
                </div>
            </div>
            <div class="divtablecell hcolumn2">
                <div class="divtable">
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn2header">Supplier</div>
                        <div class="divtablecell info hcolumn2value" style="font-weight: bold">
                            : <?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.company')); ?>
                        </div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn2header">Address</div>
                        <div class="divtablecell info hcolumn2value">
                            : 
                            <?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.address_main')); ?>
                            <?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.address_secondary')); ?>
                        </div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn2header">Up.</div>
                        <div class="divtablecell info hcolumn2value">: <?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.name')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br />

    <table class="memo" style="width: 90%">
        <tr id="theader">
            <th style="width: 3%">No.</th>
            <th>Nama Barang</th>
            <th style="width: 25%">Ukuran</th>
            <th style="width: 7%">Quantity</th>
            <th style="width: 5%">Satuan</th>
            <th style="width: 15%">Harga</th>
            <th style="width: 10%">Disc</th>
            <th style="width: 15%">Total</th>
        </tr>

        <?php $counter = 0; ?>
        <?php $totalQuantity = 0; ?>
        <?php foreach ($purchaseItem->purchaseItemDetails as $i => $detail): ?>
            <?php if ($i <= $num * $pageSize - 1 && $i >= ($num - 1) * $pageSize): ?>
                <?php $quantity = CHtml::value($detail, 'quantity'); ?>
                <tr class="titems">
                    <td style="text-align: center"><?php echo $i + 1; ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'item.description')); ?></td>
                    <td style="text-align: center">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?>
                    </td>
                    <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?></td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'discount_amount'))); ?> 
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                    </td>
                </tr>
                <?php $totalQuantity += $quantity; ?>
                <?php $counter++; ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php for ($i = 0; $i < $pageSize - $counter; $i++): ?>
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
            <td style="border-top: 1px solid; text-align: right; font-weight: bold;" colspan="3">Total</td>
            <td style="border-top: 1px solid; font-weight: bold; text-align: center">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
            </td>
            <td style="border-top: 1px solid; font-weight: bold; text-align: right" colspan="3">Sub Total Rp. </td>
            <td style="border-top: 1px solid; font-weight: bold; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'subTotal'))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: right" colspan="7">Discount Rp. </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'discount'))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align:right" colspan="7">DPP Rp. </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'totalBeforeTax'))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: right" colspan="7">PPn <?php echo CHtml::encode(CHtml::value($purchaseItem, 'tax_percentage')); ?>% Rp. </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'calculatedTax'))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: right" colspan="7">PPh 2% Rp. </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'calculatedTaxIncome'))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: right;" colspan="7">
                Ongkos <?php echo CHtml::encode(CHtml::value($purchaseItem, 'accountIdExpense.name')); ?> Rp. 
            </td>
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'expense_amount'))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: right; font-weight: bold" colspan="7">Grand Total Rp. </td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'grandTotal'))); ?>
            </td>
        </tr>
    </table>

    <?php if ($num < $pageNumber): ?>
        <div style="page-break-after: always"></div>
    <?php endif; ?>
<?php endforeach; ?>
        
<div class="memosig" style="width: 90%">
    <table>
        <tr>
            <td rowspan="3" style="vertical-align: top; width: 8%; font-size: 10px; text-align: left">Ref. FPP</td>
            <td rowspan="3" style="vertical-align: top; font-size: 10px; text-align: left">
                <?php echo CHtml::encode(CHtml::value($purchaseItem, 'requestNumbers')); ?>
            </td>
            <td style="width: 10%; text-align: left; font-size: 10px">Catatan</td>
            <td style="width: 30%; text-align: left; font-size: 10px">: <?php echo CHtml::encode(CHtml::value($purchaseItem, 'note')); ?></td>
        </tr>
        <tr>
            <td style="text-align: left; font-size: 10px">Tanggal DLV</td>
            <td style="text-align: left; font-size: 10px">
                : <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseItem, 'estimate_receive_date')))); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; font-size: 10px">Payment</td>
            <td style="text-align: left; font-size: 10px">: <?php echo CHtml::encode(CHtml::value($purchaseItem, 'paymentStatus')); ?> setelah tukar faktur</td>
        </tr>
    </table>
</div>
        
<div class="memosig" style="width: 90%">
    <div style="font-style: italic;" class="divtable">
        <div class="divtablecell sig1">
            <div style="font-weight:bold; border-bottom: 1px solid">Dibuat,</div>
            <div style="height: 80px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($purchaseItem, 'admin.name')); ?></div>
            <div>Purchasing</div>
        </div>
        <div class="divtablecell sig2">
            <div style="font-weight:bold; border-bottom: 1px solid; border-left: none">Diketahui,</div>
            <div style="height: 80px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($purchaseItem, 'adminAccounting.name')); ?></div>
            <div>Supervisor</div>
        </div>
        <div class="divtablecell sig3">
            <div style="font-weight:bold; border-bottom: 1px solid">Disetujui,</div>
            <div style="height: 80px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($purchaseItem, 'adminFinance.name')); ?></div>
            <div>FAM</div>
        </div>
        <?php if ($purchaseItem->grandTotal >= 10000000): ?>
            <div class="divtablecell sig4">
                <div style="font-weight:bold; border-bottom: 1px solid">Disetujui,</div>
                <div style="height: 80px;"></div>
                <div>Rianto Jusman</div>
                <div>Managing Director</div>
            </div>
        <?php endif; ?>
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