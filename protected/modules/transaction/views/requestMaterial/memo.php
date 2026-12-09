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

    .sig1 { width: 100%; border: 1px solid; padding-top:0px; }
    
    @page {
        size:auto;
        margin: 5px 0px 0px 0px;
    }
');
?>

<?php $count = count($requestMaterial->requestMaterialDetails); ?>

<?php $pageSize = 30; ?>
<?php $pageNumber = intval($count / $pageSize) + intval($count % $pageSize > 0); ?>
<?php $pageNumber = ($pageNumber > 0) ? $pageNumber : 1; ?>

<?php foreach (range(1, $pageNumber) as $num): ?>
    <div id="memoheader">
        <div class="memo-logo"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/SPM LOGO FINAL.jpg" alt="" width="100%"/></div>
        <div class="memo-title">
            <div style="font-size: 16px">PT. SINAR PUTRA METALINDO</div>
            <div style="font-size: 14px">FORM PERMINTAAN PEMBELIAN MATERIAL</div>
        </div>
        <div class="clear"></div>
    </div>

    <br /><br /><br /><br />

    <div class="memonote">
        <div class="divtable">
            <div class="divtablecell hcolumn1">
                <div class="divtable">
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">FPP # </div>
                        <div class="divtablecell info hcolumn1value">: <?php echo CHtml::encode($requestMaterial->getCodeNumber(RequestMaterialHeader::CN_CONSTANT)); ?></div>
                    </div>
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">Tanggal</div>
                        <div class="divtablecell info hcolumn1value">: <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($requestMaterial, 'date')))); ?></div>
                    </div>
                </div>
            </div>
            <div class="divtablecell hcolumn2">
                <div class="divtable">
                    <div class="divtablerow">
                        <div class="divtablecell info hcolumn1header">Catatan</div>
                        <div class="divtablecell info hcolumn1value">: <?php echo nl2br(CHtml::encode(CHtml::value($requestMaterial, 'note'))); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br />

    <table class="memo" style="width: 90%">
        <tr id="theader">
            <th style="width: 3%">No.</th>
            <th>Nama Material</th>
            <th>Kategori</th>
            <th style="width: 8%">Tbl/Dmtr</th>
            <th style="width: 8%">Lbr/Dmtr</th>
            <th style="width: 8%">Panjang</th>
            <th style="width: 8%">Berat</th>
            <th style="width: 8%">Quantity</th>
            <th style="width: 5%">Satuan</th>
        </tr>

        <?php $counter = 0; ?>
        <?php $totalQuantity = 0; ?>
        <?php $totalWeight = '0.00'; ?>
        
        <?php foreach ($requestMaterial->requestMaterialDetails as $i => $detail): ?>
            <?php if ($i <= $num * $pageSize - 1 && $i >= ($num - 1) * $pageSize): ?>
                <?php $quantity = CHtml::value($detail, 'quantity'); ?>
                <?php $weight = CHtml::value($detail, 'weight'); ?>
        
                <tr class="titems">
                    <td style="text-align: center"><?php echo $i+1; ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'material_name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?></td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'height'))); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'width'))); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'length'))); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $weight)); ?>
                    </td>
                    <td style="text-align: center">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?>
                    </td>
                    <td style="text-align: center"><?php echo 'Pcs'; ?></td>
                </tr>
                
                <?php $totalQuantity += $quantity; ?>
                <?php $totalWeight += $weight; ?>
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
                <td>&nbsp;</td>
            </tr>
        <?php endfor; ?>
        <tr>
            <td style="border-top: 2px solid; border-left: 1px solid; text-align:right; font-weight: bold; border-bottom: 1px solid" colspan="6">Total</td>
            <td style="border-top: 2px solid; text-align: right; font-weight: bold; border-bottom: 1px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalWeight)); ?>
            </td>
            <td style="border-top: 2px solid; text-align: center; font-weight: bold; border-bottom: 1px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
            </td>
            <td style="border-top: 2px solid; border-right: 1px solid; border-bottom: 1px solid">&nbsp;</td>
        </tr>
    </table>

    <?php if ($num < $pageNumber): ?>
        <div style="page-break-after: always"></div>
    <?php endif; ?>
<?php endforeach; ?>
        
<div class="memosig" style="width: 90%">
    <div style="font-style: italic;" class="divtable">
        <div class="divtablecell sig1">
            <div style="font-weight:bold; border-bottom: 1px solid; background-color: cornsilk">Dibuat oleh,</div>
            <div style="height: 80px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($requestMaterial, 'admin.name')); ?></div>
            <!--<div>Purchasing</div>-->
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