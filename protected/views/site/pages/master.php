<?php
$this->pageTitle = Yii::app()->name . ' - Master';
$this->breadcrumbs = array(
    'Sinar Putra Metalindo',
);
?>

<h1>Master Data</h1>
<div class="form">
    <div class="form-row">
        <div class="form-group">
            <?php if (
                Yii::app()->user->checkAccess('masterUserCreate') || Yii::app()->user->checkAccess('masterUserEdit') || Yii::app()->user->checkAccess('masterUserView') ||
                Yii::app()->user->checkAccess('masterItemCreate') || Yii::app()->user->checkAccess('masterItemEdit') || Yii::app()->user->checkAccess('masterItemView') ||
                Yii::app()->user->checkAccess('masterAccountCreate') || Yii::app()->user->checkAccess('masterAccountEdit') || Yii::app()->user->checkAccess('masterAccountView') ||
                Yii::app()->user->checkAccess('masterCustomerCreate') || Yii::app()->user->checkAccess('masterCustomerEdit') || Yii::app()->user->checkAccess('masterCustomerView') ||
                Yii::app()->user->checkAccess('masterSupplierCreate') || Yii::app()->user->checkAccess('masterSupplierEdit') || Yii::app()->user->checkAccess('masterSupplierView') ||
                Yii::app()->user->checkAccess('masterWarehouseCreate') || Yii::app()->user->checkAccess('masterWarehouseEdit') || Yii::app()->user->checkAccess('masterWarehouseView') ||
                Yii::app()->user->checkAccess('masterEmployeeCreate') || Yii::app()->user->checkAccess('masterEmployeeEdit') || Yii::app()->user->checkAccess('masterEmployeeView')
            ):  ?>
                <fieldset>
                    <legend>Data Utama</legend>
                    <ul style="display: table-cell; width: 800px">
                        <?php if (Yii::app()->user->checkAccess('masterUserCreate') || Yii::app()->user->checkAccess('masterUserEdit') || Yii::app()->user->checkAccess('masterUserView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('User Profile', array('/admin/admin/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterItemCreate') || Yii::app()->user->checkAccess('masterItemEdit') || Yii::app()->user->checkAccess('masterItemView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Item Penunjang', array('/admin/item/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterAccountCreate') || Yii::app()->user->checkAccess('masterAccountEdit') || Yii::app()->user->checkAccess('masterAccountView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Chart of Account', array('/admin/account/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterCustomerCreate') || Yii::app()->user->checkAccess('masterCustomerEdit') || Yii::app()->user->checkAccess('masterCustomerView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Customer', array('/admin/customer/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterSupplierCreate') || Yii::app()->user->checkAccess('masterSupplierEdit') || Yii::app()->user->checkAccess('masterSupplierView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Supplier', array('/admin/supplier/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterWarehouseCreate') || Yii::app()->user->checkAccess('masterWarehouseEdit') || Yii::app()->user->checkAccess('masterWarehouseView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Gudang', array('/admin/warehouse/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterEmployeeCreate') || Yii::app()->user->checkAccess('masterEmployeeEdit') || Yii::app()->user->checkAccess('masterEmployeeView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Karyawan', array('/admin/employee/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterMachineCreate') || Yii::app()->user->checkAccess('masterMachineEdit') || Yii::app()->user->checkAccess('masterMachineView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Mesin', array('/admin/machine/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterLocationCreate') || Yii::app()->user->checkAccess('masterLocationEdit') || Yii::app()->user->checkAccess('masterLocationView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Lokasi Stok Material', array('/admin/location/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterDeliveryVehicleCreate') || Yii::app()->user->checkAccess('masterDeliveryVehicleEdit') || Yii::app()->user->checkAccess('masterDeliveryVehicleView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Kendaraan Operasional', array('/admin/deliveryVehicle/admin')); ?></li>
                            <br class="clear" />
                    </ul>
                </fieldset>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <?php if (
                Yii::app()->user->checkAccess('masterAccountCategoryCreate') || Yii::app()->user->checkAccess('masterAccountCategoryEdit') || Yii::app()->user->checkAccess('masterAccountCategoryView') ||
                Yii::app()->user->checkAccess('masterMachineCreate') || Yii::app()->user->checkAccess('masterMachineEdit') || Yii::app()->user->checkAccess('masterMachineView') ||
                Yii::app()->user->checkAccess('masterItemCategoryCreate') || Yii::app()->user->checkAccess('masterItemCategoryEdit') || Yii::app()->user->checkAccess('masterItemCategoryView') ||
                Yii::app()->user->checkAccess('masterLocationCreate') || Yii::app()->user->checkAccess('masterLocationEdit') || Yii::app()->user->checkAccess('masterLocationView') ||
                Yii::app()->user->checkAccess('masterUnitCreate') || Yii::app()->user->checkAccess('masterUnitEdit') || Yii::app()->user->checkAccess('masterUnitView') ||
                Yii::app()->user->checkAccess('masterPaymentTypeCreate') || Yii::app()->user->checkAccess('masterPaymentTypeEdit') || Yii::app()->user->checkAccess('masterPaymentTypeView') ||
                Yii::app()->user->checkAccess('masterDeliveryVehicleCreate') || Yii::app()->user->checkAccess('masterDeliveryVehicleEdit') || Yii::app()->user->checkAccess('masterDeliveryVehicleView') ||
                Yii::app()->user->checkAccess('masterEmployeeCategoryCreate') || Yii::app()->user->checkAccess('masterEmployeeCategoryEdit') || Yii::app()->user->checkAccess('masterEmployeeCategoryView') ||
                Yii::app()->user->checkAccess('masterEmployeeDepartmentCreate') || Yii::app()->user->checkAccess('masterEmployeeDepartmentEdit') || Yii::app()->user->checkAccess('masterEmployeeDepartmentView') ||
                Yii::app()->user->checkAccess('masterEmployeeDivisionCreate') || Yii::app()->user->checkAccess('masterEmployeeDivisionEdit') || Yii::app()->user->checkAccess('masterEmployeeDivisionView')
            ):  ?>
                <fieldset>
                    <legend>Data Pembantu</legend>
                    <ul style="display: table-cell; width: 800px">
                        <?php if (Yii::app()->user->checkAccess('masterAccountCategoryCreate') || Yii::app()->user->checkAccess('masterAccountCategoryEdit') || Yii::app()->user->checkAccess('masterAccountCategoryView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('COA Kategori', array('/admin/accountCategory/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterItemCategoryCreate') || Yii::app()->user->checkAccess('masterItemCategoryEdit') || Yii::app()->user->checkAccess('masterItemCategoryView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Kategori Item Penunjang', array('/admin/itemCategory/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterUnitCreate') || Yii::app()->user->checkAccess('masterUnitEdit') || Yii::app()->user->checkAccess('masterUnitView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Satuan', array('/admin/unit/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterPaymentTypeCreate') || Yii::app()->user->checkAccess('masterPaymentTypeEdit') || Yii::app()->user->checkAccess('masterPaymentTypeView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Jenis Pembayaran', array('/admin/paymentType/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterEmployeeCategoryCreate') || Yii::app()->user->checkAccess('masterEmployeeCategoryEdit') || Yii::app()->user->checkAccess('masterEmployeeCategoryView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Kategori Karyawan', array('/admin/employeeCategory/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterEmployeeDepartmentCreate') || Yii::app()->user->checkAccess('masterEmployeeDepartmentEdit') || Yii::app()->user->checkAccess('masterEmployeeDepartmentView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Departemen Karyawan', array('/admin/department/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                        <?php if (Yii::app()->user->checkAccess('masterEmployeeDivisionCreate') || Yii::app()->user->checkAccess('masterEmployeeDivisionEdit') || Yii::app()->user->checkAccess('masterEmployeeDivisionView')): ?>
                            <li style="width: 50%"><?php echo CHtml::link('Divisi Karyawan', array('/admin/division/admin')); ?></li>
                            <br class="clear" />
                        <?php endif; ?>
                    </ul>
                </fieldset>
            <?php endif; ?>
        </div>
    </div>
</div>