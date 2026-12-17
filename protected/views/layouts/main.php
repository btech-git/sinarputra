<?php /* @var $this Controller */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="language" content="en" />

        <!-- blueprint CSS framework -->
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print" />
        <!--[if lt IE 8]>
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection" />
        <![endif]-->

        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/custom.css" />

        <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    </head>

    <body>
        <div class="container" id="page">

            <div id="header">
                <div id="logo"><?php echo CHtml::encode(Yii::app()->name); ?></div>        
                <nav>
                    <ul class="nav">
                        <?php if (
                            Yii::app()->user->checkAccess('masterUserCreate') || Yii::app()->user->checkAccess('masterUserEdit') || Yii::app()->user->checkAccess('masterUserView') ||
                            Yii::app()->user->checkAccess('masterAccountCreate') || Yii::app()->user->checkAccess('masterAccountEdit') || Yii::app()->user->checkAccess('masterAccountView') ||
                            Yii::app()->user->checkAccess('masterCustomerCreate') || Yii::app()->user->checkAccess('masterCustomerEdit') || Yii::app()->user->checkAccess('masterCustomerView') ||
                            Yii::app()->user->checkAccess('masterSupplierCreate') || Yii::app()->user->checkAccess('masterSupplierEdit') || Yii::app()->user->checkAccess('masterSupplierView') ||
                            Yii::app()->user->checkAccess('masterEmployeeCreate') || Yii::app()->user->checkAccess('masterEmployeeEdit') || Yii::app()->user->checkAccess('masterEmployeeView') ||
                            Yii::app()->user->checkAccess('masterItemCreate') || Yii::app()->user->checkAccess('masterItemEdit') || Yii::app()->user->checkAccess('masterItemView') ||
                            Yii::app()->user->checkAccess('masterWarehouseCreate') || Yii::app()->user->checkAccess('masterWarehouseEdit') || Yii::app()->user->checkAccess('masterWarehouseView') ||
                            Yii::app()->user->checkAccess('masterLocationCreate') || Yii::app()->user->checkAccess('masterLocationEdit') || Yii::app()->user->checkAccess('masterLocationView') ||
                            Yii::app()->user->checkAccess('masterMachineCreate') || Yii::app()->user->checkAccess('masterMachineEdit') || Yii::app()->user->checkAccess('masterMachineView') ||
                            Yii::app()->user->checkAccess('masterDeliveryVehicleCreate') || Yii::app()->user->checkAccess('masterDeliveryVehicleEdit') || Yii::app()->user->checkAccess('masterDeliveryVehicleView') ||
                            Yii::app()->user->checkAccess('masterAccountCategoryCreate') || Yii::app()->user->checkAccess('masterAccountCategoryEdit') || Yii::app()->user->checkAccess('masterAccountCategoryView') ||
                            Yii::app()->user->checkAccess('masterEmployeeDepartmentCreate') || Yii::app()->user->checkAccess('masterEmployeeDepartmentEdit') || Yii::app()->user->checkAccess('masterEmployeeDepartmentView') ||
                            Yii::app()->user->checkAccess('masterEmployeeDivisionCreate') || Yii::app()->user->checkAccess('masterEmployeeDivisionEdit') || Yii::app()->user->checkAccess('masterEmployeeDivisionView') ||
                            Yii::app()->user->checkAccess('masterEmployeeCategoryCreate') || Yii::app()->user->checkAccess('masterEmployeeCategoryEdit') || Yii::app()->user->checkAccess('masterEmployeeCategoryView') ||
                            Yii::app()->user->checkAccess('masterItemCategoryCreate') || Yii::app()->user->checkAccess('masterItemCategoryEdit') || Yii::app()->user->checkAccess('masterItemCategoryView') ||
                            Yii::app()->user->checkAccess('masterPaymentTypeCreate') || Yii::app()->user->checkAccess('masterPaymentTypeEdit') || Yii::app()->user->checkAccess('masterPaymentTypeView') ||
                            Yii::app()->user->checkAccess('masterUnitCreate') || Yii::app()->user->checkAccess('masterUnitEdit') || Yii::app()->user->checkAccess('masterUnitView')
                        ): ?>
                            <li class="dropdown">
                                <?php echo CHtml::link('Master', array('/site/page', 'view' => 'master')); ?>
                            </li>
                        <?php endif; ?>

                        <?php if (
                            Yii::app()->user->checkAccess('quotationCreate') || Yii::app()->user->checkAccess('quotationEdit') || Yii::app()->user->checkAccess('quotationView') ||
                            Yii::app()->user->checkAccess('saleCreate') || Yii::app()->user->checkAccess('saleEdit') || Yii::app()->user->checkAccess('saleView') ||
                            Yii::app()->user->checkAccess('statusReviewView')
                        ): ?>            
                            <li class="dropdown"> 
                                <?php echo CHtml::link('Customer Care Center', array('/site/page', 'view' => 'customer_care_center')); ?>
                                <ul> 
                                    <li style="font-weight: bold; text-decoration: underline">TRANSACTION</li>                            
                                    <?php if (Yii::app()->user->checkAccess('quotationCreate') || Yii::app()->user->checkAccess('quotationEdit') || Yii::app()->user->checkAccess('quotationView')): ?>    
                                        <li><?php echo CHtml::link('Quotation Order', array('/transaction/quotation/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('saleCreate') || Yii::app()->user->checkAccess('saleEdit') || Yii::app()->user->checkAccess('saleView')): ?>    
                                        <li><?php echo CHtml::link('Customer Order', array('/transaction/sale/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('statusReviewView')): ?> 
                                        <li><?php echo CHtml::link('Status Review', array('/transaction/statusReview/summary')); ?></li>
                                        <li><?php echo CHtml::link('Produksi Status Review', array('/manufacture/statusReview/summary')); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                        
                        <?php if (
                            Yii::app()->user->checkAccess('workOrderCreate') || Yii::app()->user->checkAccess('workOrderEdit') || Yii::app()->user->checkAccess('workOrderView') ||
                            Yii::app()->user->checkAccess('workOrderReplacementCreate') || Yii::app()->user->checkAccess('workOrderReplacementEdit') || Yii::app()->user->checkAccess('workOrderReplacementView') ||
                            Yii::app()->user->checkAccess('receiveCreate') || Yii::app()->user->checkAccess('receiveEdit') || Yii::app()->user->checkAccess('receiveView') ||
                            Yii::app()->user->checkAccess('stockCheckView')
                        ): ?> 
                            <li class="dropdown"> 
                                <?php echo CHtml::link('Inventory', array('/site/page', 'view' => 'inventory')); ?>
                                <ul> 
                                    <li style="font-weight: bold; text-decoration: underline">TRANSACTION</li>
                                    <?php if (Yii::app()->user->checkAccess('workOrderCreate') || Yii::app()->user->checkAccess('workOrderEdit') || Yii::app()->user->checkAccess('workOrderView')): ?>
                                        <li><?php echo CHtml::link('Monitoring Stok', array('/manufacture/workOrderCutting/saleOrderList')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('workOrderReplacementCreate') || Yii::app()->user->checkAccess('workOrderReplacementEdit') || Yii::app()->user->checkAccess('workOrderReplacementView')): ?>
                                        <li><?php echo CHtml::link('SPK Replacement', array('/manufacture/workOrderReplacement/qualityControlList')); ?></li>
                                    <?php endif; ?>                            
                                    <?php if (Yii::app()->user->checkAccess('receiveCreate') || Yii::app()->user->checkAccess('receiveEdit') || Yii::app()->user->checkAccess('receiveView')): ?>
                                        <li><?php echo CHtml::link('Penerimaan Material', array('/transaction/receive/create')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('stockCheckView')): ?>
                                        <li><?php echo CHtml::link('Cek Stok', array('/transaction/stockCheck/summary')); ?></li>
                                        <li><?php echo CHtml::link('Update Lembaran', array('/transaction/stockCheck/adminReceive')); ?></li>
                                        <li><?php echo CHtml::link('Update Sipot', array('/transaction/stockCheck/adminCutting')); ?></li>
                                    <?php endif; ?>
                                    <?php /*if (Yii::app()->user->checkAccess('inventoryCreateMaster')): ?>
                                        <li><?php echo CHtml::link('Supplier Material', array('/admin/supplier/admin')); ?></li>
                                        <li><?php echo CHtml::link('Product Category', array('/admin/productCategory/admin')); ?></li>  
                                        <li><?php echo CHtml::link('Location', array('/admin/location/admin')); ?></li>
                                    <?php endif;*/ ?>   
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (
                            Yii::app()->user->checkAccess('ppcCuttingCreate') || Yii::app()->user->checkAccess('ppcCuttingEdit') || Yii::app()->user->checkAccess('ppcCuttingView') || 
                            Yii::app()->user->checkAccess('poCuttingCreate') || Yii::app()->user->checkAccess('poCuttingEdit') || Yii::app()->user->checkAccess('poCuttingView') || 
                            Yii::app()->user->checkAccess('ppcMilingCreate') || Yii::app()->user->checkAccess('ppcMilingEdit') || Yii::app()->user->checkAccess('ppcMilingView') || 
                            Yii::app()->user->checkAccess('poMilingCreate') || Yii::app()->user->checkAccess('poMilingEdit') || Yii::app()->user->checkAccess('poMilingView') || 
                            Yii::app()->user->checkAccess('qcCuttingCreate') || Yii::app()->user->checkAccess('qcCuttingEdit') || Yii::app()->user->checkAccess('qcCuttingView') || 
                            Yii::app()->user->checkAccess('qcMilingCreate') ||Yii::app()->user->checkAccess('qcMilingEdit') || Yii::app()->user->checkAccess('qcMilingView') ||
                            Yii::app()->user->checkAccess('statusReviewView')
                        ): ?> 
                            <li class="dropdown">  
                                <?php echo CHtml::link('Production', array('/site/page', 'view' => 'production')); ?>
                                <ul> 
                                    <li style="font-weight: bold; text-decoration: underline">POTONG</li>                            
                                    <?php if (Yii::app()->user->checkAccess('ppcCuttingCreate') || Yii::app()->user->checkAccess('ppcCuttingEdit') || Yii::app()->user->checkAccess('ppcCuttingView')): ?>
                                        <li><?php echo CHtml::link('Production and Planning Control (PPC)', array('/manufacture/productionPlanningCutting/workOrderList')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('poCuttingCreate') || Yii::app()->user->checkAccess('poCuttingEdit') || Yii::app()->user->checkAccess('poCuttingView')): ?>
                                        <li><?php echo CHtml::link('Production Output', array('/manufacture/productionCutting/productionPlanningList')); ?></li>
                                    <?php endif; ?>
                                        
                                    <li style="font-weight: bold; text-decoration: underline">MILING</li>
                                    <?php if (Yii::app()->user->checkAccess('ppcMilingCreate') || Yii::app()->user->checkAccess('ppcMilingEdit') || Yii::app()->user->checkAccess('ppcMilingView')): ?>
                                        <li><?php echo CHtml::link('Production and Planning Control (PPC)', array('/manufacture/productionPlanningMiling/workOrderList')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('poMilingCreate') || Yii::app()->user->checkAccess('poMilingEdit') || Yii::app()->user->checkAccess('poMilingView')): ?>
                                        <li><?php echo CHtml::link('Production Output', array('/manufacture/productionMiling/productionPlanningList')); ?></li>
                                    <?php endif; ?>
                                        
                                    <li style="font-weight: bold; text-decoration: underline">QUALITY CONTROL</li>
                                    <?php if (Yii::app()->user->checkAccess('qcCuttingCreate') || Yii::app()->user->checkAccess('qcCuttingEdit') || Yii::app()->user->checkAccess('qcCuttingView')): ?>
                                        <li><?php echo CHtml::link('Quality Control Cutting', array('/manufacture/qualityControlCutting/productionCuttingList')); ?></li>
                                    <?php endif; ?> 
                                    <?php if (Yii::app()->user->checkAccess('qcMilingCreate') ||Yii::app()->user->checkAccess('qcMilingEdit') || Yii::app()->user->checkAccess('qcMilingView')): ?>
                                        <li><?php echo CHtml::link('Quality Control Miling', array('/manufacture/qualityControlMiling/productionMilingList')); ?></li>
                                    <?php endif; ?>

                                    <li style="font-weight: bold; text-decoration: underline">PRODUCTION</li>
                                    <?php /*if (Yii::app()->user->checkAccess('productionCreateMaster')): ?>
                                        <li><?php echo CHtml::link('Employee Production', array('*')); ?></li>
                                        <li><?php echo CHtml::link('Machine', array('/admin/machine/admin')); ?></li>
                                    <?php endif;*/ ?>
                                    <?php if (Yii::app()->user->checkAccess('statusReviewView')): ?> 
                                        <li><?php echo CHtml::link('Produksi Status Review', array('/manufacture/statusReview/summary')); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </li>     
                        <?php endif; ?>

                        <?php if (
                            Yii::app()->user->checkAccess('purchaseRequestCreate') || Yii::app()->user->checkAccess('purchaseRequestEdit') || Yii::app()->user->checkAccess('purchaseRequestView') ||
                            Yii::app()->user->checkAccess('purchaseCreate') || Yii::app()->user->checkAccess('purchaseEdit') || Yii::app()->user->checkAccess('purchaseView') ||
                            Yii::app()->user->checkAccess('purchaseItemCreate') || Yii::app()->user->checkAccess('purchaseItemEdit') || Yii::app()->user->checkAccess('purchaseItemView') ||
                            Yii::app()->user->checkAccess('receiveItemCreate') || Yii::app()->user->checkAccess('receiveItemEdit') || Yii::app()->user->checkAccess('receiveItemView') ||
                            Yii::app()->user->checkAccess('deliveryCreate') || Yii::app()->user->checkAccess('deliveryEdit') || Yii::app()->user->checkAccess('deliveryView')
                        ): ?> 
                            <li class="dropdown"> 
                                <?php echo CHtml::link('Transaction', array('/site/page', 'view' => 'accounting')); ?>
                                <ul>
                                    <li style="font-weight: bold; text-decoration: underline">PURCHASE</li>
                                    <?php if (Yii::app()->user->checkAccess('purchaseRequestCreate') || Yii::app()->user->checkAccess('purchaseRequestEdit') || Yii::app()->user->checkAccess('purchaseRequestView')): ?>
                                        <li><?php echo CHtml::link('Permintaan Pembelian Material', array('/transaction/requestMaterial/admin')); ?></li> 
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('purchaseCreate') || Yii::app()->user->checkAccess('purchaseEdit') || Yii::app()->user->checkAccess('purchaseView')): ?>
                                        <li><?php echo CHtml::link('Purchase Order Material', array('/transaction/purchase/admin')); ?></li> 
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('purchaseRequestCreate') || Yii::app()->user->checkAccess('purchaseRequestEdit') || Yii::app()->user->checkAccess('purchaseRequestView')): ?>
                                        <li><?php echo CHtml::link('Permintaan Pembelian Barang Penunjang', array('/transaction/requestItem/admin')); ?></li> 
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('purchaseItemCreate') || Yii::app()->user->checkAccess('purchaseItemEdit') || Yii::app()->user->checkAccess('purchaseItemView')): ?>
                                        <li><?php echo CHtml::link('PO Barang Penunjang', array('/transaction/purchaseItem/admin')); ?></li> 
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('receiveItemCreate') || Yii::app()->user->checkAccess('receiveItemEdit') || Yii::app()->user->checkAccess('receiveItemView')): ?>
                                        <li><?php echo CHtml::link('Penerimaan Barang Penunjang', array('/transaction/receiveItem/admin')); ?></li> 
                                    <?php endif; ?>
                                    <li style="font-weight: bold; text-decoration: underline">PENJUALAN</li>  
                                    <?php if (Yii::app()->user->checkAccess('deliveryCreate') || Yii::app()->user->checkAccess('deliveryEdit') || Yii::app()->user->checkAccess('deliveryView')): ?>
                                        <li><?php echo CHtml::link('Surat Jalan', array('/transaction/delivery/qualityControlList')); ?></li>
                                        <li><?php echo CHtml::link('SJ Manual', array('/transaction/manualDelivery/workOrderList')); ?></li>
                                        <li><?php echo CHtml::link('SJ Manual 2', array('/transaction/deliveryBackup/admin')); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (
                            Yii::app()->user->checkAccess('saleInvoiceCreate') || Yii::app()->user->checkAccess('saleInvoiceEdit') || Yii::app()->user->checkAccess('saleInvoiceView') ||
                            Yii::app()->user->checkAccess('saleReceiptCreate') || Yii::app()->user->checkAccess('saleReceiptEdit') || Yii::app()->user->checkAccess('saleReceiptView') ||
                            Yii::app()->user->checkAccess('salePaymentCreate') || Yii::app()->user->checkAccess('salePaymentEdit') || Yii::app()->user->checkAccess('salePaymentView') ||
                            Yii::app()->user->checkAccess('purchaseInvoiceCreate') || Yii::app()->user->checkAccess('purchaseInvoiceEdit') || Yii::app()->user->checkAccess('purchaseInvoiceView') ||
                            Yii::app()->user->checkAccess('purchaseReceiptCreate') || Yii::app()->user->checkAccess('purchaseReceiptEdit') || Yii::app()->user->checkAccess('purchaseReceiptView') ||
                            Yii::app()->user->checkAccess('purchasePaymentCreate') || Yii::app()->user->checkAccess('purchasePaymentEdit') || Yii::app()->user->checkAccess('purchasePaymentView') ||
                            Yii::app()->user->checkAccess('expenseCreate') || Yii::app()->user->checkAccess('expenseEdit') || Yii::app()->user->checkAccess('expenseView') ||
                            Yii::app()->user->checkAccess('depositCreate') || Yii::app()->user->checkAccess('depositEdit') || Yii::app()->user->checkAccess('depositView') ||
                            Yii::app()->user->checkAccess('journalVoucherCreate') || Yii::app()->user->checkAccess('journalVoucherEdit') || Yii::app()->user->checkAccess('journalVoucherView') ||
                            Yii::app()->user->checkAccess('eFakturView')
                        ): ?> 
                            <li class="dropdown"> 
                                <?php echo CHtml::link('Finance/Accounting', array('/site/page', 'view' => 'accounting')); ?>
                                <ul>
                                    <li style="font-weight: bold; text-decoration: underline">ACCOUNTING</li>
                                    <?php if (Yii::app()->user->checkAccess('saleInvoiceCreate') || Yii::app()->user->checkAccess('saleInvoiceEdit') || Yii::app()->user->checkAccess('saleInvoiceView') || Yii::app()->user->checkAccess('eFakturView')): ?>
                                        <li><?php echo CHtml::link('Invoice Customer', array('/accounting/saleInvoice/workOrderList')); ?></li>
                                        <li><?php echo CHtml::link('Invoice Manual', array('/accounting/manualSaleInvoice/admin')); ?></li>
                                        <li><?php echo CHtml::link('Penjualan Manual INV', array('/accounting/materialInvoice/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('saleReceiptCreate') || Yii::app()->user->checkAccess('saleReceiptEdit') || Yii::app()->user->checkAccess('saleReceiptView')): ?>
                                        <li><?php echo CHtml::link('Tanda Terima Penjualan', array('/accounting/saleReceipt/admin')); ?></li>
                                        <li><?php echo CHtml::link('Tanda Terima Penjualan Manual', array('/accounting/manualSaleReceipt/admin')); ?></li>
                                        <li><?php echo CHtml::link('Tanda Terima Penjualan Manual 2', array('/accounting/materialReceipt/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('purchaseInvoiceCreate') || Yii::app()->user->checkAccess('purchaseInvoiceEdit') || Yii::app()->user->checkAccess('purchaseInvoiceView')): ?>
                                        <li><?php echo CHtml::link('Invoice Supplier', array('/accounting/purchaseInvoice/receiveList')); ?></li> 
                                    <?php endif; ?>
                                        
                                    <li style="font-weight: bold; text-decoration: underline">FINANCE</li>
                                    <?php if (Yii::app()->user->checkAccess('salePaymentCreate') || Yii::app()->user->checkAccess('salePaymentEdit') || Yii::app()->user->checkAccess('salePaymentView')): ?>
                                        <li><?php echo CHtml::link('Pelunasan Customer', array('/accounting/salePayment/admin')); ?></li>
                                        <li><?php echo CHtml::link('Pelunasan Manual', array('/accounting/manualSalePayment/admin')); ?></li>
                                        <li><?php echo CHtml::link('Pelunasan Manual 2', array('/accounting/materialPayment/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('purchasePaymentCreate') || Yii::app()->user->checkAccess('purchasePaymentEdit') || Yii::app()->user->checkAccess('purchasePaymentView')): ?>
                                        <li><?php echo CHtml::link('Pelunasan Supplier', array('/accounting/purchasePayment/admin')); ?></li> 
                                    <?php endif; ?>

                                    <li style="font-weight: bold; text-decoration: underline">GENERAL</li>
                                    <?php if (Yii::app()->user->checkAccess('expenseCreate') || Yii::app()->user->checkAccess('expenseEdit') || Yii::app()->user->checkAccess('expenseView')): ?>
                                        <li><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('depositCreate') || Yii::app()->user->checkAccess('depositEdit') || Yii::app()->user->checkAccess('depositView')): ?>
                                        <li><?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/admin')); ?></li>
                                    <?php endif; ?>
                                    <?php if (Yii::app()->user->checkAccess('journalVoucherCreate') || Yii::app()->user->checkAccess('journalVoucherEdit') || Yii::app()->user->checkAccess('journalVoucherView')): ?>
                                        <li><?php echo CHtml::link('Jurnal Umum', array('/accounting/journalVoucher/create')); ?></li>
                                        <li><?php echo CHtml::link('Import Jurnal Accurate', array('/accurate/default/index')); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (
                            Yii::app()->user->checkAccess('quotationReportView') || Yii::app()->user->checkAccess('saleMarketingReportView') ||
                            Yii::app()->user->checkAccess('receiveMaterialReportView') || Yii::app()->user->checkAccess('workOrderReportView') ||
                            Yii::app()->user->checkAccess('stockPieceReportView') || Yii::app()->user->checkAccess('stockMaterialReportView') ||
                            Yii::app()->user->checkAccess('monitoringStockReportView') || Yii::app()->user->checkAccess('productionPlanningCuttingReportView') ||
                            Yii::app()->user->checkAccess('productionOutstandingCuttingReportView') || Yii::app()->user->checkAccess('productionCuttingReportView') ||
                            Yii::app()->user->checkAccess('productionPlanningMilingReportView') || Yii::app()->user->checkAccess('productionMilingReportView') ||
                            Yii::app()->user->checkAccess('qualityControlCuttingReportView') || Yii::app()->user->checkAccess('qualityControlMilingReportView') ||
                            Yii::app()->user->checkAccess('deliveryReportView') || Yii::app()->user->checkAccess('saleInvoiceReportView') ||
                            Yii::app()->user->checkAccess('saleLedgerReportView') || Yii::app()->user->checkAccess('saleReceiptReportView') ||
                            Yii::app()->user->checkAccess('purchaseReportView') || Yii::app()->user->checkAccess('receiveItemReportView') ||
                            Yii::app()->user->checkAccess('purchaseInvoiceReportView') || Yii::app()->user->checkAccess('purchaseReceiptReportView') ||
                            Yii::app()->user->checkAccess('purchasePaymentReportView') || Yii::app()->user->checkAccess('salePaymentReportView') ||
                            Yii::app()->user->checkAccess('receivableCustomerReportView') || Yii::app()->user->checkAccess('expenseReportView') ||
                            Yii::app()->user->checkAccess('depositReportView') || Yii::app()->user->checkAccess('accountingLedgerReportView') ||
                            Yii::app()->user->checkAccess('journalVoucherReportView') || Yii::app()->user->checkAccess('balanceSheetReportView') ||
                            Yii::app()->user->checkAccess('profitLossReportView')
                        ):?> 
                            <li class="dropdown">
                                <?php echo CHtml::link('Report', array('/site/page', 'view' => 'report')); ?>
                            </li>
                        <?php endif; ?>

                        <li class="dropdown">                
                            <?php if (Yii::app()->user->isGuest): ?>
                            <?php echo CHtml::link('Login', array('/site/login'));?>
                            <?php endif; ?>
                        </li>
                    </ul>  
                     <!--            For Logout-->
                     <div class="nav-right">
                        <?php if (!Yii::app()->user->isGuest): ?>
                            <?php echo CHtml::link('Logout (' . Yii::app()->user->name . ')', array('/site/logout')); ?>
                        <?php endif; ?> 
                     </div>
                </nav>
            </div><!-- header -->

            <?php if (isset($this->breadcrumbs)): ?>
                <?php $this->widget('zii.widgets.CBreadcrumbs', array(
                    'links' => $this->breadcrumbs,
                )); ?><!-- breadcrumbs -->
            <?php endif ?>

            <?php echo $content; ?>

            <div class="clear"></div>

            <div id="footer">
                Copyright &copy; <?php echo date('Y'); ?> by PT. Sinar Putra Metalindo. All Rights Reserved.<br/>
                Powered by <?php echo CHtml::link('BloomingTech', 'http://www.bloomingtech.com'); ?>
            </div><!-- footer -->
        </div><!-- page -->
    </body>
</html>
