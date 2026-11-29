<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 10%;">Kode</th>
        <th style="text-align: center;">Nama Barang</th>
        <th style="text-align: center;">Description</th>
        <th style="text-align: center; width: 10%;">Satuan</th>
        <th style="text-align: center; width: 5%;">Quantity</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php foreach ($requestItem->details as $i => $detail): ?>
        <?php $tabIndex = $i * 2; ?>
        <tr>
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]item_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, "item.code")); ?>
            </td>
            <td><?php echo CHtml::encode(CHtml::value($detail, "item.name")); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, "item.description")); ?></td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array(
                    'size' => 5, 
                    'maxLength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $requestItem->header->id)),
                        'success' => 'function(data) {
                            $("#total_quantity").html(data.totalQuantity);
                        }',
                    )),
                    'class' => 'TabOnEnter',
                    'tabindex' => $tabIndex + 1,
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td><?php echo CHtml::encode(CHtml::value($detail, "item.unit.name")); ?></td>
            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveItem', array('id' => $requestItem->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(
                        ActiveRecord::ACTIVE => 'Active', 
                        ActiveRecord::INACTIVE => 'Inactive',
                    )); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>

    <tr style="background-color: aquamarine">
        <td style="text-align: right; font-weight: bold" colspan="4">Total</td>
        <td style="text-align: right; font-weight: bold">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestItem->header->totalQuantity)); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>