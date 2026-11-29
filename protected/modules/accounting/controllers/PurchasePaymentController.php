<?php

class PurchasePaymentController extends Controller {

     public function filters() {
        return array(
            'access',
        );
    }
    
    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('purchasePaymentCreate'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('purchasePaymentEdit'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'view') {
            if (!(Yii::app()->user->checkAccess('purchasePaymentCreate') || Yii::app()->user->checkAccess('purchasePaymentEdit') || Yii::app()->user->checkAccess('purchasePaymentView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }
    
    public function actionCreate() {
        $purchasePayment = $this->instantiate(null);
        $purchasePayment->header->date = date('Y-m-d');
        $purchasePayment->header->admin_id = Yii::app()->user->id;
        $purchasePayment->header->created_datetime = date('Y-m-d H:i:s');

        $purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : '');
        $purchaseInvoiceDataProvider = $purchaseInvoice->searchForPurchasePayment();
        $purchaseInvoiceDataProvider->criteria->with = array(
            'supplier:resetScope',
        );

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();

        $supplierId = isset($_GET['PurchasePaymentHeader']['supplier_id']) ? $_GET['PurchasePaymentHeader']['supplier_id'] : '';

        if (!empty($supplierId)) {
            $purchaseInvoiceDataProvider->criteria->addCondition("t.supplier_id = :supplier_id");
            $purchaseInvoiceDataProvider->criteria->params[':supplier_id'] = $supplierId;
        }
        
        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($purchasePayment);
            $purchasePayment->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchasePayment->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchasePayment->header->date)));
            
            if ($purchasePayment->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $purchasePayment->header->id));
            }
        }

        $this->render('create', array(
            'purchasePayment' => $purchasePayment,
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionView($id) {
        $model = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_payment_header_id', $model->id);
        $detailsDataProvider = new CActiveDataProvider('PurchasePaymentDetail', array(
            'criteria' => $criteria,
        ));

        $this->render('view', array(
            'model' => $model,
            'detailsDataProvider' => $detailsDataProvider
        ));
    }

    public function actionUpdate($id) {
        $purchasePayment = $this->instantiate($id);
        $purchasePayment->header->admin_id_updated = Yii::app()->user->id;
        $purchasePayment->header->updated_datetime = date('Y-m-d H:i:s');

        $purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : '');
        $purchaseInvoiceDataProvider = $purchaseInvoice->searchForPurchasePayment();
        $purchaseInvoiceDataProvider->criteria->with = array(
            'supplier:resetScope',
        );

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();

        if (!empty($purchasePayment->header->supplier_id)) {
            $purchaseInvoiceDataProvider->criteria->addCondition("t.supplier_id = :supplier_id");
            $purchaseInvoiceDataProvider->criteria->params[':supplier_id'] = $purchasePayment->header->supplier_id;
        }
        
        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($purchasePayment);
            
            if ($purchasePayment->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $purchasePayment->header->id));
            }
        }

        $this->render('update', array(
            'purchasePayment' => $purchasePayment,
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionAdmin() {
        $model = Search::bind(new PurchasePaymentHeader, isset($_GET['PurchasePaymentHeader']) ? $_GET['PurchasePaymentHeader'] : '');
        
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
        
        if (!empty($startDate && $endDate)) {
            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'model' => $model,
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
                    foreach ($model->purchasePaymentDetails as $detail) {
                        $detail->is_inactive = ActiveRecord::INACTIVE;
                        $valid = $valid && $detail->update(array('is_inactive'));
                    }

                    $model->is_inactive = ActiveRecord::INACTIVE;
                    $valid = $valid && $model->update(array('is_inactive'));

                    if ($valid) {
                        $dbTransaction->commit();
                    } else {
                        $dbTransaction->rollBack();
                    }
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

    public function actionMemo($id) {
        $model = $this->loadModel($id);

        $this->render('memo', array(
            'model' => $model,
        ));
    }

    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);
            $supplier = Supplier::model()->findByPk($purchasePayment->header->supplier_id);

            $object = array(
                'supplier_id' => CHtml::value($supplier, 'id'),
                'supplier_name' => CHtml::value($supplier, 'name'),
                'supplier_company' => CHtml::value($supplier, 'company'),
                'supplier_address_main' => CHtml::value($supplier, 'address_main'),
                'supplier_due_days' => CHtml::value($supplier, 'invoice_due_days'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddInvoices($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            if (isset($_POST['selectedIds'])) {
                $invoices = array();
                $invoices = $_POST['selectedIds'];

                foreach ($invoices as $invoice) {
                    $purchasePayment->addInvoice($invoice);
                }
            }

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            $purchasePayment->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }
    
    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            $purchasePayment->resetDetail();

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);

            $this->loadState($purchasePayment);

            $object = array(
                'amount' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment->details[$index], 'amount'))),
                'payment' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalPayment'))),
                'payable' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalPayable'))),
                'remaining' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'remaining'))),
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $model = new PurchasePaymentComponent(new PurchasePaymentHeader(), array());
        } else {
            $header = $this->loadModel($id);
            $model = new PurchasePaymentComponent($header, $header->purchasePaymentDetails);
        }

        return $model;
    }
    
    public function loadModel($id) {
        $model = PurchasePaymentHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        
        return $model;
    }

    public function loadState($model) {
        if (isset($_POST['PurchasePaymentHeader'])) {
            $model->header->attributes = $_POST['PurchasePaymentHeader'];
        }
        if (isset($_POST['PurchasePaymentDetail'])) {
            foreach ($_POST['PurchasePaymentDetail'] as $i => $item) {
                if (isset($model->details[$i])) {
                    $model->details[$i]->attributes = $item;
                } else {
                    $detail = new PurchasePaymentDetail();
                    $detail->attributes = $item;
                    $model->details[] = $detail;
                }
            }
            if (count($_POST['PurchasePaymentDetail']) < count($model->details)) {
                array_splice($model->details, $i + 1);
            }
        } else {
            $model->details = array();
        }
    }
}