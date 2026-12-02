<?php

class ManualSaleInvoiceController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceCreate'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceEdit'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'memoDelivery' || $filterChain->action->id === 'admin') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceCreate') || Yii::app()->user->checkAccess('saleInvoiceEdit') || Yii::app()->user->checkAccess('saleInvoiceView'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'indexCoretax') {
            if (!(Yii::app()->user->checkAccess('eFakturView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $saleInvoice = $this->instantiate(null);

        $saleInvoice->header->date = date('Y-m-d');
        $saleInvoice->header->date_created = date('Y-m-d H:i:s');
        $saleInvoice->header->admin_id = Yii::app()->user->id;
        $saleInvoice->header->is_tax = 1;
        $saleInvoice->header->tax_percentage = 11;
        
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        $customerId = isset($_GET['ManualSaleInvoiceHeader']['customer_id']) ? $_GET['ManualSaleInvoiceHeader']['customer_id'] : '';

        $deliveryDetail = Search::bind(new DeliveryDetail('search'), isset($_GET['DeliveryDetail']) ? $_GET['DeliveryDetail'] : array());
        $deliveryDetailDataProvider = $deliveryDetail->searchForSaleInvoice();

        $deliveryDetailDataProvider->criteria->with = array(
            'deliveryHeader' => array(
                'with' => array(
                    'workOrderCuttingHeader' => array(
                        'with' => array(
                            'saleHeader'
                        ),
                    ),
                ),
            ),
        );
        
        if (!empty($customerId)) {
            $deliveryDetailDataProvider->criteria->addCondition("saleHeader.customer_id = :customer_id");
            $deliveryDetailDataProvider->criteria->params[':customer_id'] = $customerId;
        }
        
        $deliveryOrdinal = isset($_GET['DeliveryOrdinal']) ? $_GET['DeliveryOrdinal'] : '';
        $deliveryMonth = isset($_GET['DeliveryMonth']) ? $_GET['DeliveryMonth'] : '';
        $deliveryYear = isset($_GET['DeliveryYear']) ? $_GET['DeliveryYear'] : '';
        $customerOrderNumber = isset($_GET['CustomerOrderNumber']) ? $_GET['CustomerOrderNumber'] : '';
        
        if (!empty($deliveryOrdinal)) {
            $deliveryDetailDataProvider->criteria->addCondition('deliveryHeader.cn_ordinal = :cn_ordinal');
            $deliveryDetailDataProvider->criteria->params[':cn_ordinal'] = $deliveryOrdinal;
        }
        if (!empty($deliveryMonth)) {
            $deliveryDetailDataProvider->criteria->addCondition('deliveryHeader.cn_month = :cn_month');
            $deliveryDetailDataProvider->criteria->params[':cn_month'] = $deliveryMonth;
        }
        if (!empty($deliveryYear)) {
            $deliveryDetailDataProvider->criteria->addCondition('deliveryHeader.cn_year = :cn_year');
            $deliveryDetailDataProvider->criteria->params[':cn_year'] = $deliveryYear;
        }
        if (!empty($customerOrderNumber)) {
            $deliveryDetailDataProvider->criteria->addCondition('saleHeader.customer_order_number LIKE :customer_order_number');
            $deliveryDetailDataProvider->criteria->params[':customer_order_number'] = "%{$customerOrderNumber}%";
        }
        
        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($saleInvoice);
            $saleInvoice->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleInvoice->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleInvoice->header->date)));
            
            if ($saleInvoice->save(Yii::app()->db)) {
                Yii::app()->session['SaleInvoiceMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
            }
        }

        $this->render('create', array(
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
//            'workOrderCuttingHeader' => $workOrderCuttingHeader,
            'deliveryDetail' => $deliveryDetail,
            'deliveryDetailDataProvider' => $deliveryDetailDataProvider,
            'deliveryOrdinal' => $deliveryOrdinal,
            'deliveryMonth' => $deliveryMonth,
            'deliveryYear' => $deliveryYear,
            'customerOrderNumber' => $customerOrderNumber,
        ));
    }

    public function actionUpdate($id) {
        $saleInvoice = $this->instantiate($id);
        $saleInvoice->header->admin_id_updated = Yii::app()->user->id;
        $saleInvoice->header->updated_datetime = date('Y-m-d H:i:s');
        $saleInvoice->header->is_tax = 1;

        $deliveryDetail = Search::bind(new DeliveryDetail('search'), isset($_GET['DeliveryDetail']) ? $_GET['DeliveryDetail'] : array());
        $deliveryDetailDataProvider = $deliveryDetail->searchForSaleInvoice();

        $deliveryDetailDataProvider->criteria->with = array(
            'deliveryHeader' => array(
                'with' => array(
                    'workOrderCuttingHeader' => array(
                        'with' => array(
                            'saleHeader'
                        ),
                    ),
                ),
            ),
        );
        
        $deliveryDetailDataProvider->criteria->addCondition("saleHeader.customer_id = :customer_id");
        $deliveryDetailDataProvider->criteria->params[':customer_id'] = $saleInvoice->header->customer_id;
        
        $deliveryOrdinal = isset($_GET['DeliveryOrdinal']) ? $_GET['DeliveryOrdinal'] : '';
        $deliveryMonth = isset($_GET['DeliveryMonth']) ? $_GET['DeliveryMonth'] : '';
        $deliveryYear = isset($_GET['DeliveryYear']) ? $_GET['DeliveryYear'] : '';
        $customerOrderNumber = isset($_GET['CustomerOrderNumber']) ? $_GET['CustomerOrderNumber'] : '';
        
        if (!empty($deliveryOrdinal)) {
            $deliveryDetailDataProvider->criteria->addCondition('deliveryHeader.cn_ordinal = :cn_ordinal');
            $deliveryDetailDataProvider->criteria->params[':cn_ordinal'] = $deliveryOrdinal;
        }
        if (!empty($deliveryMonth)) {
            $deliveryDetailDataProvider->criteria->addCondition('deliveryHeader.cn_month = :cn_month');
            $deliveryDetailDataProvider->criteria->params[':cn_month'] = $deliveryMonth;
        }
        if (!empty($deliveryYear)) {
            $deliveryDetailDataProvider->criteria->addCondition('deliveryHeader.cn_year = :cn_year');
            $deliveryDetailDataProvider->criteria->params[':cn_year'] = $deliveryYear;
        }
        if (!empty($customerOrderNumber)) {
            $deliveryDetailDataProvider->criteria->addCondition('saleHeader.customer_order_number LIKE :customer_order_number');
            $deliveryDetailDataProvider->criteria->params[':customer_order_number'] = "%{$customerOrderNumber}%";
        }
        
        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($saleInvoice);
            $saleInvoice->header->due_date = date('Y-m-d', strtotime($saleInvoice->header->date . ' + ' . $saleInvoice->header->customer->invoice_due_days . ' days'));
        
            if ($saleInvoice->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
            }
        }

        $this->render('update', array(
            'saleInvoice' => $saleInvoice,
//            'workOrderCuttingHeader' => $workOrderCuttingHeader,
            'deliveryDetail' => $deliveryDetail,
            'deliveryDetailDataProvider' => $deliveryDetailDataProvider,
            'deliveryOrdinal' => $deliveryOrdinal,
            'deliveryMonth' => $deliveryMonth,
            'deliveryYear' => $deliveryYear,
            'customerOrderNumber' => $customerOrderNumber,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $saleInvoice = $this->loadModel($id);
            
            if ($saleInvoice !== null) {
                $saleInvoice->is_inactive = ActiveRecord::INACTIVE;
                $saleInvoice->update(array('is_inactive'));
                
                foreach ($saleInvoice->saleInvoiceDetails as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax'])) {
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
            }
        } else {
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
        }
    }

    public function actionView($id) {
        $saleInvoice = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('manual_sale_invoice_header_id', $saleInvoice->id);
        $detailsDataProvider = new CActiveDataProvider('ManualSaleInvoiceDetail', array(
            'criteria' => $criteria,
        ));

        $this->render('view', array(
            'saleInvoice' => $saleInvoice,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $saleInvoice = $this->loadModel($id);

        $this->render('memo', array(
            'saleInvoice' => $saleInvoice,
        ));
    }
    
    public function actionAdmin() {
        $saleInvoice = Search::bind(new ManualSaleInvoiceHeader('search'), isset($_GET['ManualSaleInvoiceHeader']) ? $_GET['ManualSaleInvoiceHeader'] : array());
        
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $workOrderOrdinal = isset($_GET['WorkOrderOrdinal']) ? $_GET['WorkOrderOrdinal'] : '';
        $workOrderMonth = isset($_GET['WorkOrderMonth']) ? $_GET['WorkOrderMonth'] : '';
        $workOrderYear = isset($_GET['WorkOrderYear']) ? $_GET['WorkOrderYear'] : '';
        $customerPurchaseNumber = isset($_GET['CustomerPurchaseNumber']) ? $_GET['CustomerPurchaseNumber'] : '';

        $dataProvider = $saleInvoice->search();
        $dataProvider->criteria->with = array(
            'workOrderCuttingHeader' => array(
                'with' => array(
                    'saleHeader:resetScope'
                ),
            ),
            'customer:resetScope',
            'employeeIdSalesman:resetScope',
        );
        $dataProvider->criteria->order = 't.id DESC';
        
        if (!empty($customerCompany)) {
            $dataProvider->criteria->addCondition('customer.company LIKE :customer_company');
            $dataProvider->criteria->params[':customer_company'] = "%{$customerCompany}%";
        }
        
        if (!empty($workOrderOrdinal)) {
            $dataProvider->criteria->addCondition('workOrderCuttingHeader.cn_ordinal LIKE :cn_ordinal');
            $dataProvider->criteria->params[':cn_ordinal'] = "%{$workOrderOrdinal}%";
        }
        
        if (!empty($workOrderMonth)) {
            $dataProvider->criteria->addCondition('workOrderCuttingHeader.cn_month = :cn_month');
            $dataProvider->criteria->params[':cn_month'] = $workOrderMonth;
        }
        
        if (!empty($workOrderYear)) {
            $dataProvider->criteria->addCondition('workOrderCuttingHeader.cn_year LIKE :cn_year');
            $dataProvider->criteria->params[':cn_year'] = "%{$workOrderYear}%";
        }
        
        if (!empty($customerPurchaseNumber)) {
            $dataProvider->criteria->addCondition('saleHeader.customer_order_number LIKE :customer_order_number');
            $dataProvider->criteria->params[':customer_order_number'] = "%{$customerPurchaseNumber}%";
        }
        
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $arr_category = array();
        if (isset($_GET['SaveXml'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $saleInvoice = $this->loadModel($id);
                    array_push($arr_category, $saleInvoice);
                }
            }
        }

        if ($arr_category) {
            if (isset($_GET['SaveXml'])) {
                $this->saveToXml($arr_category);
            }
        }

        $this->render('admin', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'workOrderOrdinal' => $workOrderOrdinal,
            'workOrderMonth' => $workOrderMonth,
            'workOrderYear' => $workOrderYear,
            'customerPurchaseNumber' => $customerPurchaseNumber,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionIndexCoretax() {
        $saleInvoice = Search::bind(new ManualSaleInvoiceHeader('search'), isset($_GET['ManualSaleInvoiceHeader']) ? $_GET['ManualSaleInvoiceHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $workOrderOrdinal = isset($_GET['WorkOrderOrdinal']) ? $_GET['WorkOrderOrdinal'] : '';
        $workOrderMonth = isset($_GET['WorkOrderMonth']) ? $_GET['WorkOrderMonth'] : '';
        $workOrderYear = isset($_GET['WorkOrderYear']) ? $_GET['WorkOrderYear'] : '';
        $customerPurchaseNumber = isset($_GET['CustomerPurchaseNumber']) ? $_GET['CustomerPurchaseNumber'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleInvoice->search();
        $dataProvider->criteria->with = array(
            'workOrderCuttingHeader' => array(
                'with' => array(
                    'saleHeader:resetScope'
                ),
            ),
            'customer:resetScope',
            'employeeIdSalesman:resetScope',
        );
        
        $dataProvider->criteria->addCondition('t.is_inactive = 0 AND (t.tax_number is null OR t.tax_number = "")');
        $dataProvider->criteria->order = 't.id DESC';
        
        if (!empty($customerCompany)) {
            $dataProvider->criteria->addCondition('customer.company LIKE :customer_company');
            $dataProvider->criteria->params[':customer_company'] = "%{$customerCompany}%";
        }
        
        if (!empty($workOrderOrdinal)) {
            $dataProvider->criteria->addCondition('workOrderCuttingHeader.cn_ordinal LIKE :cn_ordinal');
            $dataProvider->criteria->params[':cn_ordinal'] = "%{$workOrderOrdinal}%";
        }
        
        if (!empty($workOrderMonth)) {
            $dataProvider->criteria->addCondition('workOrderCuttingHeader.cn_month = :cn_month');
            $dataProvider->criteria->params[':cn_month'] = $workOrderMonth;
        }
        
        if (!empty($workOrderYear)) {
            $dataProvider->criteria->addCondition('workOrderCuttingHeader.cn_year LIKE :cn_year');
            $dataProvider->criteria->params[':cn_year'] = "%{$workOrderYear}%";
        }
        
        if (!empty($customerPurchaseNumber)) {
            $dataProvider->criteria->addCondition('saleHeader.customer_order_number LIKE :customer_order_number');
            $dataProvider->criteria->params[':customer_order_number'] = "%{$customerPurchaseNumber}%";
        }
        
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $arr_category = array();
        if (isset($_GET['SaveXml'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $saleInvoice = $this->loadModel($id);
                    array_push($arr_category, $saleInvoice);
                }
            }
        }

        if ($arr_category) {
            if (isset($_GET['SaveXml'])) {
                $this->saveToXml($arr_category);
            }
        }

        $this->render('indexCoretax', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'workOrderOrdinal' => $workOrderOrdinal,
            'workOrderMonth' => $workOrderMonth,
            'workOrderYear' => $workOrderYear,
            'customerPurchaseNumber' => $customerPurchaseNumber,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    protected function saveToXml($saleInvoiceHeaders) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        // Render first (3rd param = true returns the output as a string)
        $xml = $this->renderPartial('exportXml', array(
            'saleInvoiceHeaders' => $saleInvoiceHeaders,
        ), true);

        // Drop any stray output (warnings, whitespace, BOM) before the XML
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: text/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="eFaktur Manual Invoice Coretax.xml"');
        header('Cache-Control: max-age=0');

        echo $xml;
        Yii::app()->end();
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['ManualSaleInvoiceHeader']['customer_id'])) ? $_POST['ManualSaleInvoiceHeader']['customer_id'] : '';
            $customer = Customer::model()->findByPk($customerId);

            $date = $_POST['ManualSaleInvoiceHeader']['date'];
            $dueDays = $customer->invoice_due_days;
            $dueDate = date('Y-m-d', strtotime("+{$dueDays} days", strtotime($date)));

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address_main' => CHtml::value($customer, 'tax_address_main'),
                'customer_due_days' => CHtml::value($customer, 'invoice_due_days'),
                'customer_salesman' => CHtml::value($customer, 'employee.name'),
                'salesman' => CHtml::value($customer, 'employee_id'),
                'due_date_formatted' => CHtml::encode(Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($dueDate))),
                'due_date_label' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($dueDate))),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->resetDetail();

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlAddDeliveries($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['selectedIds'])) {
                $deliveryDetails = array();
                $deliveryDetails = $_POST['selectedIds'];

                foreach ($deliveryDetails as $deliveryDetail) {
                    $saleInvoice->addDelivery($deliveryDetail);
                }
            }

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxJsonDateChanged($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $customer = Customer::model()->findByPk($saleInvoice->header->customer_id);

            $date = $_POST['ManualSaleInvoiceHeader']['date'];
            $dueDays = $customer->invoice_due_days;
            $dueDate = date('Y-m-d', strtotime("+{$dueDays} days", strtotime($date)));

            $object = array(
                'due_date_formatted' => CHtml::encode(Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($dueDate))),
                'due_date_label' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($dueDate))),
//                'customer_top' => $workOrderCuttingHeader->saleHeader->customer->invoice_due_days . ' hari',
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);
            
            $total= CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice->details[$index], 'total')));         
            $subTotal= CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00',$saleInvoice->subTotal));    
            $ppn = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->calculatedTax));
            $pph = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->calculatedTaxIncome));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->grandTotal));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'ppn' => $ppn,
                'pph' => $pph,
                'grandTotal' => $grandTotal,
            )); 
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $ppn = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->calculatedTax));
            $pph = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->calculatedTaxIncome));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->grandTotal));

            echo CJSON::encode(array(
                'ppn' => $ppn,
                'pph' => $pph,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $saleInvoice = new ManualSaleInvoice(new ManualSaleInvoiceHeader, array());
        } else {
            $saleInvoiceHeader = $this->loadModel($id);
            $saleInvoice = new ManualSaleInvoice($saleInvoiceHeader, $saleInvoiceHeader->manualSaleInvoiceDetails);
        }
        
        return $saleInvoice;
    }

    public function loadModel($id) {
        $model = ManualSaleInvoiceHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        
        return $model;
    }

    protected function loadState(&$saleInvoice) {
        if (isset($_POST['ManualSaleInvoiceHeader'])) {
            $saleInvoice->header->attributes = $_POST['ManualSaleInvoiceHeader'];
        }
        
        if (isset($_POST['ManualSaleInvoiceDetail'])) {
            foreach ($_POST['ManualSaleInvoiceDetail'] as $i => $item) {
                if (isset($saleInvoice->details[$i])) {
                    $saleInvoice->details[$i]->attributes = $item;
                } else {
                    $detail = new ManualSaleInvoiceDetail();
                    $detail->attributes = $item;
                    $saleInvoice->details[] = $detail;
                }
            }
            
            if (count($_POST['ManualSaleInvoiceDetail']) < count($saleInvoice->details)) {
                array_splice($saleInvoice->details, $i + 1);
            }
        } else {
            $saleInvoice->details = array();
        }
    }

    protected function saveToExcel($arr_category, array $options = array()) {

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Sinar Putra Metalindo');
        $documentProperties->setTitle('Faktur Pajak Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Faktur Pajak Penjualan');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);
        $worksheet->getColumnDimension('J')->setAutoSize(true);
        $worksheet->getColumnDimension('K')->setAutoSize(true);
        $worksheet->getColumnDimension('L')->setAutoSize(true);
        $worksheet->getColumnDimension('M')->setAutoSize(true);
        $worksheet->getColumnDimension('N')->setAutoSize(true);
        $worksheet->getColumnDimension('P')->setAutoSize(true);
        $worksheet->getColumnDimension('Q')->setAutoSize(true);
        $worksheet->getColumnDimension('R')->setAutoSize(true);
        $worksheet->getColumnDimension('S')->setAutoSize(true);


        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:S3')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'FK');
        $worksheet->setCellValue('B1', 'KD_JENIS_TRANSAKSI');
        $worksheet->setCellValue('C1', 'FG_PENGGANTI');
        $worksheet->setCellValue('D1', 'NOMOR_FAKTUR');
        $worksheet->setCellValue('E1', 'MASA_PAJAK');
        $worksheet->setCellValue('F1', 'TAHUN_PAJAK');
        $worksheet->setCellValue('G1', 'TANGGAL_FAKTUR');
        $worksheet->setCellValue('H1', 'NPWP');
        $worksheet->setCellValue('I1', 'NAMA');
        $worksheet->setCellValue('J1', 'ALAMAT_LENGKAP');
        $worksheet->setCellValue('K1', 'JUMLAH_DPP');
        $worksheet->setCellValue('L1', 'JUMLAH_PPN');
        $worksheet->setCellValue('M1', 'JUMLAH PPNBM');
        $worksheet->setCellValue('N1', 'ID_KETERANGAN_TAMBAHAN');
        $worksheet->setCellValue('O1', 'FG_UANG_MUKA');
        $worksheet->setCellValue('P1', 'UANG_MUKA_DPP');
        $worksheet->setCellValue('Q1', 'UANG_MUKA_PPN');
        $worksheet->setCellValue('R1', 'UANG_MUKA_PPNBM');
        $worksheet->setCellValue('S1', 'REFERENSI');
        $worksheet->setCellValue('T1', 'KODE_DOKUMEN_PENDUKUNG');

        $worksheet->setCellValue('A2', 'LT');
        $worksheet->setCellValue('B2', 'NPWP');
        $worksheet->setCellValue('C2', 'NAMA');
        $worksheet->setCellValue('D2', 'JALAN');
        $worksheet->setCellValue('E2', 'BLOK');
        $worksheet->setCellValue('F2', 'NOMOR');
        $worksheet->setCellValue('G2', 'RT');
        $worksheet->setCellValue('H2', 'RW');
        $worksheet->setCellValue('I2', 'KECAMATAN');
        $worksheet->setCellValue('J2', 'KELURAHAN');
        $worksheet->setCellValue('K2', 'KABUPATEN');
        $worksheet->setCellValue('L2', 'PROPINSI');
        $worksheet->setCellValue('M2', 'KODE_POS');
        $worksheet->setCellValue('N2', 'NOMOR_TELEPON');

        $worksheet->setCellValue('A3', 'OF');
        $worksheet->setCellValue('B3', 'KODE_OBJEK');
        $worksheet->setCellValue('C3', 'NAMA');
        $worksheet->setCellValue('D3', 'HARGA_SATUAN');
        $worksheet->setCellValue('E3', 'JUMLAH_BARANG');
        $worksheet->setCellValue('F3', 'HARGA_TOTAL');
        $worksheet->setCellValue('G3', 'DISKON');
        $worksheet->setCellValue('H3', 'DPP');
        $worksheet->setCellValue('I3', 'PPN');
        $worksheet->setCellValue('J3', 'TARIF_PPNBM');
        $worksheet->setCellValue('K3', 'PPNBM');

        $counter = 4;
        foreach ($arr_category as $i => $header) {
            $saleInvoice = ManualSaleInvoiceHeader::model()->findByPk($header['id']);

            $worksheet->setCellValue("A{$counter}", 'FK');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("B{$counter}", '01', PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("C{$counter}", '0');

            $invoiceNumber = $saleInvoice->tax_number;
            $invoiceNumber = str_replace('.', '', $invoiceNumber);
            $invoiceNumber = str_replace('-', '', $invoiceNumber);
            $invoiceNumber = substr($invoiceNumber, 3);

            $worksheet->setCellValueExplicit("D{$counter}", $invoiceNumber, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("E{$counter}", Yii::app()->dateFormatter->format("MM", strtotime($saleInvoice['date'])));
            $worksheet->setCellValue("F{$counter}", Yii::app()->dateFormatter->format("yyyy", strtotime($saleInvoice['date'])));
            $worksheet->setCellValue("G{$counter}", Yii::app()->dateFormatter->format("dd/MM/yyyy", strtotime($saleInvoice['date'])));

            $worksheet->getStyle("H{$counter}")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

            $npwp = str_replace('.', '', CHtml::value($saleInvoice, 'customer.tax_registration_number'));
            $npwp = str_replace('-', '', $npwp);

            $worksheet->setCellValueExplicit("H{$counter}", $npwp, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("I{$counter}", strtoupper(CHtml::value($saleInvoice, 'customer.company')));
            $worksheet->setCellValue("J{$counter}", strtoupper(CHtml::value($saleInvoice, 'customer.tax_address_main')));
            $worksheet->setCellValue("K{$counter}", floor(CHtml::encode(CHtml::value($saleInvoice, 'subTotal'))));
            $worksheet->setCellValue("L{$counter}", round(CHtml::encode(CHtml::value($saleInvoice, 'calculatedTax'))));
            $worksheet->setCellValue("M{$counter}", '0');
            $worksheet->setCellValue("N{$counter}", '0');
            $worksheet->setCellValue("O{$counter}", '0');
            $worksheet->setCellValue("P{$counter}", '0');
            $worksheet->setCellValue("Q{$counter}", '0');
            $worksheet->setCellValue("R{$counter}", '0');
            $worksheet->setCellValue("S{$counter}", CHtml::encode($saleInvoice->getCodeNumber(ManualSaleInvoiceHeader::CN_CONSTANT)));
            $worksheet->setCellValue("T{$counter}", '');

            $counter++;

            $nomor = 1;
            foreach ($saleInvoice->manualSaleInvoiceDetails as $i => $detail) {
                if ($detail->is_inactive == 0) {
                    $worksheet->setCellValue("A{$counter}", 'OF');
                    $worksheet->setCellValue("B{$counter}", CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.job_number'));

                    $worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                    $worksheet->setCellValue("C{$counter}", 
                        CHtml::value($saleInvoice, "note") . " " .
                        CHtml::value($detail, "deliveryDetail.workOrderCuttingDetail.product_name") . " - " .
                        CHtml::encode(CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.height_quote')) . " x " .
                        CHtml::encode(($detail->deliveryDetail->workOrderCuttingDetail->product_category_id == 2) ? " " : CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.width_quote')) . CHtml::encode(($detail->deliveryDetail->workOrderCuttingDetail->product_category_id == 2) ? "" : " x ") .
                        CHtml::encode(CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.length_quote')) . " || " .
                        CHtml::encode(CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.height_request')) . " x " .
                        CHtml::encode(($detail->deliveryDetail->workOrderCuttingDetail->product_category_id == 2) ? " " : CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.width_request')) . CHtml::encode(($detail->deliveryDetail->workOrderCuttingDetail->product_category_id == 2) ? "" : " x ") .
                        CHtml::encode(CHtml::value($detail, 'deliveryDetail.workOrderCuttingDetail.length_request'))
                    );

                    $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($detail, 'unitPriceForTaxForm')));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($detail, 'quantity')));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'total')));
                    $worksheet->getStyle("G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                    $worksheet->setCellValue("G{$counter}", '0');
                    $worksheet->setCellValue("H{$counter}", floor(CHtml::encode(CHtml::value($detail, 'total'))));
                    $worksheet->setCellValue("I{$counter}", round(CHtml::encode(CHtml::value($detail, 'totalWithTax'))));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(0));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode(0));

                    $counter++;
                }
            }

            $counter++;
        }

        header('Content-Disposition: attachment;filename="Faktur Pajak.csv"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}