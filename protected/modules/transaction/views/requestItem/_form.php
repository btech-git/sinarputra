<div class="form">
    <?php echo CHtml::beginForm('', 'post', array('enctype' => 'multipart/form-data')); ?>
    <?php echo CHtml::errorSummary($requestItem->header); ?>

    <div class="container">
        <div class="span-12">
            <?php if (!$requestItem->header->isNewRecord): ?>
                <div class="row">
                    <?php echo CHtml::label('Permintaan #', false); ?>
                    <?php echo CHtml::encode($requestItem->header->getCodeNumber(RequestItemHeader::CN_CONSTANT)); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model'=>$requestItem->header,
                    'attribute'=>'transaction_date',
                    // additional javascript options for the date picker plugin
                    'options'=>array(
                        'dateFormat'=>'yy-mm-dd',
                    ),
                    'htmlOptions'=>array(
                        'readonly'=>true,
                    ),
                )); ?>
                <?php echo CHtml::error($requestItem->header, 'transaction_date'); ?>
            </div>
            
            <div class="row">
                Attach Files : 
                <?php $this->widget('CMultiFileUpload', array(
                    'model' => $requestItem->header,
                    'attribute' => 'images',
                    'accept' => 'jpg|jpeg|png|pdf',
                    'denied' => 'Only jpg, jpeg, png and pdf are allowed',
//                    'max' => 10,
                    'remove' => '[x]',
                    'duplicate' => 'Already Selected',
                )); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($requestItem->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($requestItem->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <?php echo CHtml::button('Cari Item', array(
        'id' => 'btn_product',
        'name' => 'Search',
        'onclick' => '$("#search-dialog").dialog("open"); return false;',
        'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }'
    )); ?>
    <?php echo CHtml::hiddenField('ItemId'); ?>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('requestItem' => $requestItem)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>
            
    <?php echo IdempotentManager::generate(); ?>
    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'search-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Bahan Penunjang',
        'autoOpen' => false,
        'width' => 'auto',
        'modal' => true,
    ),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'product-grid',
    'dataProvider' => $itemDataProvider,
    'filter' => $item,
    'selectionChanged' => 'js:function(id) {
        $("#ItemId").val($.fn.yiiGridView.getSelection(id));
        $("#search-dialog").dialog("close");
        $.ajax({
            type: "POST",
            url: "' . CController::createUrl('ajaxHtmlAddItem', array('id' => $requestItem->header->id,)) . '",
            data: $("form").serialize(),
            success: function(html) { $("#detail_div").html(html); },
        });
    }',
    'columns' => array(
        'code',
        array(
            'header' => 'Item Name',
            'filter' => CHtml::activeTextField($item, 'name'),
            'value' => 'CHtml::encode(CHtml::value($data, "name"))'
        ),
        'description',
        array(
            'header' => 'Category',
            'filter' => CHtml::activeDropDownList($item, 'item_category_id', CHtml::listData(ItemCategory::model()->findAll(array('order' => 't.name ASC')), 'id', 'name'), array(
                'empty' => ''
            )),
            'value' => 'CHtml::encode(CHtml::value($data, "itemCategory.name"))'
        ),
        array(
            'header' => 'Item / Jasa',
//            'filter' => CHtml::dropDownList($item, 'is_service_category', array(0 => 'Item', 1 => 'Jasa'), array('empty' => '')),
            'value' => 'CHtml::encode(CHtml::value($data, "itemCategory.serviceCategory"))'
        ),
    ),
)); ?>

<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>