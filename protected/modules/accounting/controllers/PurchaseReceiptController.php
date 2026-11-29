<?php

class PurchaseReceiptController extends Controller {

     public function filters() {
        return array(
            'access',
        );
    }
    
    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('purchaseReceiptCreate'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('purchaseReceiptEdit'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'view') {
            if (!(Yii::app()->user->checkAccess('purchaseReceiptCreate') || Yii::app()->user->checkAccess('purchaseReceiptEdit') || Yii::app()->user->checkAccess('purchaseReceiptView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }
    
    public function loadModel($id) {
        $model = PurchaseReceiptHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        
        return $model;
    }

    public function loadState($model) {
        if (isset($_POST['PurchaseReceiptHeader'])) {
            $model->header->attributes = $_POST['PurchaseReceiptHeader'];
        }
        if (isset($_POST['PurchaseReceiptDetail'])) {
            foreach ($_POST['PurchaseReceiptDetail'] as $i => $item) {
                if (isset($model->details[$i])) {
                    $model->details[$i]->attributes = $item;
                } else {
                    $detail = new PurchaseReceiptDetail();
                    $detail->attributes = $item;
                    $model->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseReceiptDetail']) < count($model->details)) {
                array_splice($model->details, $i + 1);
            }
        } else {
            $model->details = array();
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $model = new PurchaseReceiptComponent(new PurchaseReceiptHeader(), array());
        } else {
            $header = $this->loadModel($id);
            $model = new PurchaseReceiptComponent($header, $header->purchaseReceiptDetails);
        }

        return $model;
    }

    public function actionCreate() {
        $model = $this->instantiate(null);
        $model->header->date = date('Y-m-d');
        $model->header->admin_id = Yii::app()->user->id;
        $model->header->created_datetime = date('Y-m-d H:i:s');

        $purchaseInvoice = Search::bind(new PurchaseInvoice, isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : '');
        $purchaseInvoiceDataProvider = $purchaseInvoice->searchForPurchaseReceipt();
        $purchaseInvoiceDataProvider->criteria->with = array('supplier');

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : '');
        $supplierDataProvider = $supplier->search();
        $supplierDataProvider->criteria->compare('t.is_inactive', 0);

        //filter after user has chosen supplier
        $supplierId = isset($_GET['PurchaseReceiptHeader']['supplier_id']) ? $_GET['PurchaseReceiptHeader']['supplier_id'] : '';
        if (!empty($supplierId)) {
            $purchaseInvoiceDataProvider->criteria->compare('t.supplier_id', $supplierId);
        }

        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($model);
            $model->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($model->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($model->header->date)));
            if ($model->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $model->header->id));
            }
        }

        $this->render('create', array(
            'model' => $model,
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider
        ));
    }

    public function actionView($id) {
        $model = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_receipt_header_id', $model->id);
        $detailsDataProvider = new CActiveDataProvider('PurchaseReceiptDetail', array(
            'criteria' => $criteria,
        ));

        $this->render('view', array(
            'model' => $model,
            'detailsDataProvider' => $detailsDataProvider
        ));
    }

    public function actionUpdate($id) {
        $model = $this->instantiate($id);
        $model->header->admin_id_updated = Yii::app()->user->id;
        $model->header->updated_datetime = date('Y-m-d H:i:s');

        $purchaseInvoice = Search::bind(new PurchaseInvoice, isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : '');
        $purchaseInvoiceDataProvider = $purchaseInvoice->searchForPurchaseReceipt();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : '');
        $supplierDataProvider = $supplier->search();
        $supplierDataProvider->criteria->compare('t.is_inactive', 0);

        //filter after user has chosen supplier
        $supplierId = isset($_GET['PurchaseReceiptHeader']['supplier_id']) ? $_GET['PurchaseReceiptHeader']['supplier_id'] : '';
        if (!empty($supplierId)) {
            $purchaseInvoiceDataProvider->criteria->with = array(
                'receiveHeader' => array(
                    'with' => array('purchaseHeader')
                )
            );
            $purchaseInvoiceDataProvider->criteria->compare('purchaseHeader.supplier_id', $supplierId);
        }

        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($model);
            if ($model->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $model->header->id));
            }
        }

        $this->render('update', array(
            'model' => $model,
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider
        ));
    }

    public function actionAdmin() {
        $model = Search::bind(new PurchaseReceiptHeader, isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : '');
        
        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }
        
        $dataProvider = $model->searchWithPaging();
        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );
        
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        if (!empty($supplierCompany)) {
            $dataProvider->criteria->addCondition('supplier.company LIKE :supplier_company');
            $dataProvider->criteria->params[':supplier_company'] = "%{$supplierCompany}%";
        }

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'model' => $model,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel($id);
            if ($model !== null) {
                $dbTransaction = Yii::app()->db->beginTransaction();
                try {
                    $valid = true;
                    foreach ($model->purchaseReceiptDetails as $detail) {
                        $detail->is_inactive = ActiveRecord::INACTIVE;
                        $valid = $valid && $detail->update(array('is_inactive'));
                    }

                    $model->is_inactive = ActiveRecord::INACTIVE;
                    $valid = $valid && $model->update(array('is_inactive'));

                    if ($valid)
                        $dbTransaction->commit();
                    else
                        $dbTransaction->rollBack();
                } catch (Exception $e) {
                    $dbTransaction->rollback();
                }
            }

            if (!isset($_GET['ajax'])) {
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
            }
        } else {
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
        }
    }

    public function actionAjaxJsonSupplier() {
        if (Yii::app()->request->isAjaxRequest) {
            $supplierId = (isset($_POST['PurchaseReceiptHeader']['supplier_id'])) ? $_POST['PurchaseReceiptHeader']['supplier_id'] : '';

            $supplier = Supplier::model()->findByPk($supplierId);

            $object = array(
                'supplier_name' => CHtml::value($supplier, 'name'),
                'supplier_company' => CHtml::value($supplier, 'company'),
                'supplier_address' => CHtml::value($supplier, 'address_main'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddInvoices($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $model = $this->instantiate($id);
            $this->loadState($model);

            if (isset($_POST['selectedIds'])) {
                $invoices = array();
                $invoices = $_POST['selectedIds'];

                foreach ($invoices as $invoice) {
                    $model->addInvoice($invoice);
                }
            }

            $this->renderPartial('_detail', array(
                'model' => $model,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $model = $this->instantiate($id);
            $this->loadState($model);

            $model->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'model' => $model
            ));
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $model = $this->instantiate($id);
            $this->loadState($model);

            $model->details = array();

            $this->renderPartial('_detail', array(
                'model' => $model
            ));
        }
    }
}