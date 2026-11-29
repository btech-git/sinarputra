<div class="form">
    <?php echo CHtml::beginForm('', 'post', array('enctype' => 'multipart/form-data')); ?>
    <?php echo CHtml::errorSummary($requestMaterial->header); ?>

    <div class="container">
        <div class="span-12">
            <?php if (!$requestMaterial->header->isNewRecord): ?>
                <div class="row">
                    <?php echo CHtml::label('Permintaan #', false); ?>
                    <?php echo CHtml::encode($requestMaterial->header->getCodeNumber(RequestMaterialHeader::CN_CONSTANT)); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model'=>$requestMaterial->header,
                    'attribute'=>'transaction_date',
                    // additional javascript options for the date picker plugin
                    'options'=>array(
                        'dateFormat'=>'yy-mm-dd',
                    ),
                    'htmlOptions'=>array(
                        'readonly'=>true,
                    ),
                )); ?>
                <?php echo CHtml::error($requestMaterial->header, 'transaction_date'); ?>
            </div>
            
            <div class="row">
                Attach Files : 
                <?php $this->widget('CMultiFileUpload', array(
                    'model' => $requestMaterial->header,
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
                <?php echo CHtml::activeTextArea($requestMaterial->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($requestMaterial->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <?php echo CHtml::button('Tambah Material', array(
        'id' => 'btn_product',
        'onclick' => '$.ajax({
            type: "POST",
            data: $("form").serialize(),
            url: "' . CController::createUrl('ajaxHtmlAddMaterial', array('id' => $requestMaterial->header->id)) . '",
            success: function(html){
                $("#detail_div").html(html);
            }
        })'
    )); ?>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('requestMaterial' => $requestMaterial)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>
            
    <?php echo IdempotentManager::generate(); ?>
    <?php echo CHtml::endForm(); ?>
</div><!-- form -->