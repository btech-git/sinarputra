<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center;">Nama Material</th>
        <th style="text-align: center; width: 10%;">Kategori</th>
        <th style="text-align: center; width: 10%;">Tbl/Dmtr</th>
        <th style="text-align: center; width: 10%;">Lbr/Dmtr</th>
        <th style="text-align: center; width: 10%;">Panjang</th>
        <th style="text-align: center; width: 5%;">Berat</th>
        <th style="text-align: center; width: 5%;">Quantity</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php foreach ($requestMaterial->details as $i => $detail): ?>
        <?php $tabIndex = $i * 2; ?>
        <tr>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]material_name", array('size' => 70, 'maxLength' => 100)); ?>
                <?php echo CHtml::error($detail, 'material_name'); ?>
            </td>
            <td>
                <?php echo CHtml::activeDropDownList($detail, "[$i]product_category_id", CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'), array(
                    'empty' => '-Select Category-',
                )); ?>
                <?php echo CHtml::error($detail, 'product_category_id'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]height", array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($detail, 'height'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]width", array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($detail, 'width'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]length", array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($detail, 'length'); ?>
            </td>
            <td>
                <?php echo CHtml::activeTextField($detail, "[$i]weight", array(
                    'size' => 15, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $requestMaterial->header->id)),
                        'success' => 'function(data) {
                            $("#total_weight").html(data.totalWeight);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array(
                    'size' => 15, 'maxLength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $requestMaterial->header->id)),
                        'success' => 'function(data) {
                            $("#total_quantity").html(data.totalQuantity);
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
                            'url' => CController::createUrl('ajaxHtmlRemoveItem', array('id' => $requestMaterial->header->id, 'index' => $i)),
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
        <td style="text-align: right; font-weight: bold" colspan="5">Total</td>
        <td style="text-align: right; font-weight: bold">
            <span id="total_weight">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestMaterial->header->totalWeight)); ?>
            </span>
        </td>
        <td style="text-align: right; font-weight: bold">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestMaterial->header->totalQuantity)); ?>
            </span>
        </td>
        <td>&nbsp;</td>
    </tr>
</table>