<div class="form">
    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model'=>$purchasePayment->header,
                    'attribute'=>'date',
                    // additional javascript options for the date picker plugin
                    'options'=>array(
                        'dateFormat'=>'yy-mm-dd',
                    ),
                    'htmlOptions'=>array(
                        'readonly'=>true,
                    ),
                )); ?>
                <?php echo CHtml::error($purchasePayment->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($purchasePayment->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchasePayment->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <?php if ($purchasePayment->header->isNewRecord): ?>
                <div class="row">
                    <?php echo CHtml::label('Supplier', ''); ?>
                    <?php echo CHtml::activeTextField($purchasePayment->header, 'supplier_id', array('readonly' => true, 'onclick' => '$("#supplier-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }')); ?>
                    <?php echo CHtml::error($purchasePayment->header, 'supplier_id'); ?>

                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchasePayment->header, 'supplier.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
                <?php echo CHtml::encode(CHtml::value($purchasePayment->header, 'supplier.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Alamat', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_address_main')); ?>
                <?php echo CHtml::encode(CHtml::value($purchasePayment->header, 'supplier.address_main')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('TOP', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_due_days')); ?>
                <?php echo CHtml::encode(CHtml::value($purchasePayment->header, 'supplier.invoice_due_days')); ?>
                <?php echo CHtml::closeTag('span'); ?> hari
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Tambah Invoice', array('name' => 'Search', 'onclick' => '$("#purchase-invoice-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#purchase-invoice-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('PurchaseInvoiceId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchasePayment' => $purchasePayment)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>
            
    <?php echo IdempotentManager::generate(); ?>
    <?php echo CHtml::endForm(); ?>
</div><!-- form -->

<div>
    <?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
        'id' => 'supplier-dialog',
        // additional javascript options for the dialog plugin
        'options' => array(
            'title' => 'Supplier',
            'autoOpen' => false,
            'width' => 'auto',
            'modal' => true,
        ),
    )); ?>
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'supplier-grid',
        'dataProvider' => $supplierDataProvider,
        'filter' => $supplier,
        'selectionChanged' => 'js:function(id) {
            $("#' . CHtml::activeId($purchasePayment->header, 'supplier_id') . '").val($.fn.yiiGridView.getSelection(id));
            $("#supplier-dialog").dialog("close");
            if ($.fn.yiiGridView.getSelection(id) == "")
            {
                $("#supplier_id").html("");
                $("#supplier_name").html("");
                $("#supplier_company").html("");
                $("#supplier_address_main").html("");
                $("#supplier_due_days").html("");
            } else {
                $.ajax({
                    type: "POST",
                    dataType: "JSON",
                    url: "' . CController::createUrl('ajaxJsonSupplier', array('id' => $purchasePayment->header->id)) . '",
                    data: $("form").serialize(),
                    success: function(data) {
                        $("#supplier_id").html(data.supplier_id);
                        $("#supplier_name").html(data.supplier_name);
                        $("#supplier_company").html(data.supplier_company);
                        $("#supplier_address_main").html(data.supplier_address_main);
                        $("#supplier_due_days").html(data.supplier_due_days);

                    },
                });
            }
            $.ajax({
                type: "POST",
                url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $purchasePayment->header->id)) . '",
                data: $("form").serialize(),
                success: function(html) { $("#detail_div").html(html); },
            });
            $.fn.yiiGridView.update("purchase-invoice-grid", {
                data: $("form").serialize()
            });
        }',
        'columns' => array(
            'name',
            'company',
            'address_main',
            'invoice_due_days',
        ),
    )); ?>
    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>

    <?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
        'id' => 'purchase-invoice-dialog',
        // additional javascript options for the dialog plugin
        'options' => array(
            'title' => 'Purchase Invoice',
            'autoOpen' => false,
            'width' => 'auto',
            'modal' => true,
        ),
    )); ?>

    <?php echo CHtml::beginForm('', 'post'); ?>
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'purchase-invoice-grid',
        'dataProvider' => $purchaseInvoiceDataProvider,
        'filter' => $purchaseInvoice,
        'columns' => array(
            array(
                'id' => 'selectedIds',
                'class' => 'CCheckBoxColumn',
                'selectableRows' => '50',
            ),
            array(
                'name' => 'cn_ordinal',
                'header' => 'Faktur Pembelian #',
                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                '<div style="display: inline-block"> &nbsp; /' . PurchaseInvoice::CN_CONSTANT . '/ &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeDropDownList($purchaseInvoice, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                'value' => '$data->getCodeNumber(PurchaseInvoice::CN_CONSTANT)',
                'htmlOptions' => array('style' => 'width: 300px'),
            ),
            array(
                'header' => 'No. Dok / Inv',
                'name' => 'supplier_document_number',
                'value' => 'CHtml::value($data, "supplier_document_number")',
            ),
            array(
                'header' => 'Tanggal',
                'name' => 'date',
                'filter' => false,
                'value' => 'Yii::app()->dateFormatter->format("d MMM yyyy", $data->date)'
            ),
            array(
                'header' => 'Supplier',
                'name' => 'supplier_id',
                'filter' => false,
                'value' => 'CHtml::value($data, "supplier.company")',
            ),
            array(
                'header' => 'Total',
                'filter' => false,
                'value' => 'number_format(CHtml::value($data, "grand_total"), 2)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
            array(
                'header' => 'Payment',
                'filter' => false,
                'value' => 'number_format(CHtml::value($data, "total_payment"), 2)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
            array(
                'header' => 'Remaining',
                'filter' => false,
                'value' => 'number_format(CHtml::value($data, "payableAmount"), 2)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
        ),
    )); ?>

    <?php echo CHtml::ajaxSubmitButton('Add Invoice', CController::createUrl('ajaxHtmlAddInvoices', array('id' => $purchasePayment->header->id)), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
            $("#detail_div").html(html);
            $("#purchase-invoice-dialog").dialog("close");
        }'
    )); ?>

    <?php echo CHtml::endForm(); ?>

    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>