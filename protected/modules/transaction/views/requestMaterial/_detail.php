<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 3%">No.</th>
        <th style="text-align: center;">Nama Material</th>
        <th style="text-align: center; width: 10%;">Kategori</th>
        <th style="text-align: center; width: 10%;">Tbl/Dmtr</th>
        <th style="text-align: center; width: 10%;">Lbr/Dmtr</th>
        <th style="text-align: center; width: 10%;">Panjang</th>
        <th style="text-align: center; width: 10%;">Berat</th>
        <th style="text-align: center; width: 10%;">Quantity</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php foreach ($requestMaterial->details as $i => $detail): ?>
        <?php $tabIndex = $i * 2; ?>
        <tr>
            <td style="text-align: center;"><?php echo $i +1; ?></td>
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]material_name"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'material_name')); ?>
                <?php echo CHtml::error($detail, 'material_name'); ?>
            </td>
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]quantity"); ?>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_category_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?>
                <?php echo CHtml::error($detail, 'product_category_id'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]height", array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonGetProductWeight', array('id' => $requestMaterial->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#weight_span_' . $i . '").html(data.weight);
                            $("#' . CHtml::activeId($detail, "[$i]weight") . '").val(data.weight);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'height'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]width", array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonGetProductWeight', array('id' => $requestMaterial->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#weight_span_' . $i . '").html(data.weight);
                            $("#' . CHtml::activeId($detail, "[$i]weight") . '").val(data.weight);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'width'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]length", array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonGetProductWeight', array('id' => $requestMaterial->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#weight_span_' . $i . '").html(data.weight);
                            $("#' . CHtml::activeId($detail, "[$i]weight") . '").val(data.weight);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'length'); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::activeHiddenField($detail, "[$i]weight"); ?>
                <span id="weight_span_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
                </span>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonGetProductWeight', array('id' => $requestMaterial->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#weight_span_' . $i . '").html(data.weight);
                            $("#' . CHtml::activeId($detail, "[$i]weight") . '").val(data.weight);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveMaterial', array('id' => $requestMaterial->header->id, 'index' => $i)),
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

<!--    <tr style="background-color: aquamarine">
        <td style="text-align: right; font-weight: bold" colspan="6">Total</td>
        <td style="text-align: right; font-weight: bold">
            <span id="total_weight">
                <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestMaterial->header->totalWeight)); ?>
            </span>
        </td>
        <td>&nbsp;</td>
    </tr>-->
</table>