<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 10%">Invoice #</th>
        <th style="text-align: center; width: 10%">No. Dok / Inv</th>
        <th style="text-align: center; width: 10%">Tanggal</th>
        <th style="text-align: center; width: 10%">Nama Akun</th>
        <th style="text-align: center; width: 10%">Tipe Pembayaran</th>
        <th style="text-align: center">Memo</th>
        <th style="text-align: center; width: 10%">Hutang</th>
        <th style="text-align: center; width: 10%">Pembayaran</th>
        <th></th>
    </tr>

    <?php foreach ($purchasePayment->details as $i => $detail): ?>
        <?php $tabIndex = $i * 2; ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]purchase_invoice_id"); ?>
                <?php echo CHtml::encode($detail->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT)); ?>
                <?php echo CHtml::error($detail, 'purchase_invoice_id'); ?>
            </td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoice.supplier_document_number')); ?></td>
            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", CHtml::value($detail, 'purchaseInvoice.date'))); ?>
            </td>
            <td>
                <?php echo CHtml::activeDropDownList($detail, "[$i]account_id", CHtml::listData(Account::model()->findAllByAttributes(array(
                    'account_category_id' => 59,
                ), array('order' => 't.name ASC',)), 'id', 'name'), array('empty' => '-- Pilih --')); ?>
                <?php echo CHtml::error($detail, 'account_id'); ?>
            </td>
            <td style="text-align: center; margin-left: 20%">
                <?php echo CHtml::activeDropDownList($detail, "[$i]payment_type_id", CHtml::listData(PaymentType::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih --')); ?>
                <?php echo CHtml::error($detail, 'payment_type_id'); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::activeTextField($detail, "[$i]memo", array(
                    'size' => 40, 
                    'maxlength' => 60, 
                    'class' => 'TabOnEnter',
                    'tabindex' => $tabIndex + 2
                )); ?>
                <?php echo CHtml::error($detail, 'memo'); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::activeHiddenField($detail, "[$i]payable_amount"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'payable_amount'))); ?>
            </td>
            <td style="text-align: center; margin-left: 20%">
                <?php echo CHtml::activeTextField($detail, "[$i]amount", array('maxLength' => 18, 'size' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchasePayment->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#amount_' . $i . '").html(data.amount);
                            $("#payment").html(data.payment);
                            $("#remaining").html(data.remaining);
                            $("#receivable").html(data.receivable);
                        }',
                    )),
                    'class' => 'TabOnEnter',
                    'tabindex' => $tabIndex + 1
                )); ?>
                <div id="amount_<?php echo $i; ?>" style="text-align: left; font-size: smaller; margin-left: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
                </div>
                <?php echo CHtml::error($detail, 'amount'); ?>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $purchasePayment->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(
                        ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
                        ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL
                    )); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
        
    <tr style="background-color: aquamarine">
        <td colspan="6" style="text-align: right; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="receivable">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalPayable'))); ?>
            </span>
        </td>
        <td style="text-align: right;font-weight: bold">
            <span id="payment">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalPayment'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="7" style="text-align: right; font-weight: bold">Sisa:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="remaining">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalRemaining'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>