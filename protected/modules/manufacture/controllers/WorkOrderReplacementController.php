<?php

class WorkOrderReplacementController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('workOrderReplacementCreate'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('workOrderReplacementEdit'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'admin') {
            if (!(Yii::app()->user->checkAccess('workOrderReplacementCreate') || Yii::app()->user->checkAccess('workOrderReplacementEdit') || Yii::app()->user->checkAccess('workOrderReplacementView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = WorkOrderReplacementHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        return $model;
    }

    public function instantiate($id) {
        if (empty($id)) {
            $model = new WorkOrderReplacementComponent(new WorkOrderReplacementHeader(), array(), array(), array(), array());
        }
        
        return $model;
    }

    public function loadState($model) {
        //load header
        if (isset($_POST['WorkOrderReplacementHeader'])) {
            $model->header->attributes = $_POST['WorkOrderReplacementHeader'];
        }

        //load detail product
        if (isset($_POST['WorkOrderReplacementDetail'])) {
            foreach ($_POST['WorkOrderReplacementDetail'] as $i => $item) {
                if (isset($model->details[$i])) {
                    $model->details[$i]->attributes = $item;
                } else {
                    $detail = new WorkOrderReplacementDetail();
                    $detail->attributes = $item;
                    $model->details[] = $detail;
                }
            }
            if (count($_POST['WorkOrderReplacementDetail']) < count($model->details)) {
                array_splice($model->details, $i + 1);
            }
        } else {
            $model->details = array();
        }
    }

    public function loadStateOffCut($workOrderReplacement) {
        //load detail offCart
        if (isset($_POST['WorkOrderCuttingDetailMaterial'])) {
            foreach ($_POST['WorkOrderCuttingDetailMaterial'] as $i => $item) {

                if (isset($workOrderReplacement->detailOffCuts[$i])) {
                    $workOrderReplacement->detailOffCuts[$i]->attributes = $item;
                } else {
                    $detail = new WorkOrderCuttingDetailMaterial();
                    $detail->attributes = $item;
                    $workOrderReplacement->detailOffCuts[] = $detail;
                }
            }
            if (count($_POST['WorkOrderCuttingDetailMaterial']) < count($workOrderReplacement->detailOffCuts)) {
                array_splice($workOrderReplacement->detailOffCuts, $i + 1);
            }
        } else {
            $workOrderReplacement->detailOffCuts = array();
        }
    }

    public function loadStateUpdate($workOrderCuttingDetailComponent) {
        if (isset($_POST['WorkOrderCuttingDetailMaterial'])) {
            foreach ($_POST['WorkOrderCuttingDetailMaterial'] as $i => $item) {
                if (isset($workOrderCuttingDetailComponent->details[$i])) {
                    $workOrderCuttingDetailComponent->details[$i]->attributes = $item;
                }
            }
        }
    }

    public function actionQualityControlList() {

        $customerCompanyCutting = isset($_GET['CustomerCompanyCutting']) ? $_GET['CustomerCompanyCutting'] : '';
        $customerCompanyMiling = isset($_GET['CustomerCompanyMiling']) ? $_GET['CustomerCompanyMiling'] : '';
        
        $qualityControlCuttingHeader = Search::bind(new QualityControlCuttingHeader, isset($_GET['QualityControlCuttingHeader']) ? $_GET['QualityControlCuttingHeader'] : '');
        $qualityControlCuttingHeaderDataProvider = $qualityControlCuttingHeader->searchForWorkOrderReplacement();

        $qualityControlCuttingHeaderDataProvider->criteria->with = array(
            'workOrderCuttingHeader' => array(
                'with' => array(
                    'saleHeader' => array(
                        'with' => array(
                            'customer:resetScope'                    
                        )
                    )
                )
            )
        );

        if (!empty($customerCompanyCutting)) {
            $qualityControlCuttingHeaderDataProvider->criteria->addCondition('customer.company LIKE :customer_company');
            $qualityControlCuttingHeaderDataProvider->criteria->params[':customer_company'] = "%{$customerCompanyCutting}%";
        }

        $qualityControlMilingHeader = Search::bind(new QualityControlMilingHeader, isset($_GET['QualityControlMilingHeader']) ? $_GET['QualityControlMilingHeader'] : '');
        $qualityControlMilingHeaderDataProvider = $qualityControlMilingHeader->searchForWorkOrderReplacement();

        $qualityControlMilingHeaderDataProvider->criteria->with = array(
            'workOrderCuttingHeader' => array(
                'with' => array(
                    'saleHeader' => array(
                        'with' => array(
                            'customer:resetScope'                    
                        )
                    )
                )
            )
        );

        if (!empty($customerCompanyMiling)) {
            $qualityControlMilingHeaderDataProvider->criteria->addCondition('customer.company LIKE :customer_company');
            $qualityControlMilingHeaderDataProvider->criteria->params[':customer_company'] = "%{$customerCompanyMiling}%";
        }

        $this->render('qualityControlList', array(
            'qualityControlCuttingHeader' => $qualityControlCuttingHeader,
            'qualityControlCuttingHeaderDataProvider' => $qualityControlCuttingHeaderDataProvider,
            'customerCompanyCutting' => $customerCompanyCutting,
            'qualityControlMilingHeader' => $qualityControlMilingHeader,
            'qualityControlMilingHeaderDataProvider' => $qualityControlMilingHeaderDataProvider,
            'customerCompanyMiling' => $customerCompanyMiling,
        ));
    }

    public function actionCreate($qualityControlCuttingId, $qualityControlMilingId) {
        $model = $this->instantiate(null);
        $qualityControlCuttingHeader = QualityControlCuttingHeader::model()->findByPk($qualityControlCuttingId);
        $qualityControlMilingHeader = QualityControlMilingHeader::model()->findByPk($qualityControlMilingId);
        
        $model->header->date = date('Y-m-d');
        $model->generateCodeNumber(date('m'), date('y'));
        $model->header->admin_id = Yii::app()->user->id;
        $model->header->created_datetime = date('Y-m-d H:i:s');
        $model->header->work_order_cutting_header_id = empty($qualityControlCuttingId) ? $qualityControlMilingHeader->work_order_cutting_header_id : $qualityControlCuttingHeader->work_order_cutting_header_id;
        $model->header->quality_control_cutting_header_id = $qualityControlCuttingId;
        $model->header->quality_control_miling_header_id = $qualityControlMilingId;
        $model->addQualityControlCuttingDetails($qualityControlCuttingId);
        
        if (!empty($qualityControlCuttingId))
            $model->addQualityControlCuttingDetails($qualityControlCuttingId);
        else
            $model->addQualityControlMilingDetails($qualityControlMilingId);

        if (isset($_POST['Next'])) {
            $this->loadState($model);
            unset(Yii::app()->session['WorkOrderReplacement']);
            
//            $details = $model->details;
//            $model->details = array();
//            foreach ($details as $i => $detail) {
//                if (isset($selectedId[$i])) {
//                    $model->details[] = $detail;
//                }
//            }

            Yii::app()->session['WorkOrderReplacement'] = $model;

            $this->redirect(array('loop', 'index' => 0));
        }

        $this->render('create', array(
            'model' => $model,
        ));
    }

    public function actionLoop($index) {
        $workOrderReplacement = isset(Yii::app()->session['WorkOrderReplacement']) ? Yii::app()->session['WorkOrderReplacement'] : array();
        $productName = isset($_GET['ProductName']) ? $_GET['ProductName'] : '';
//		$workOrderCuttingHeader = WorkOrderCuttingHeader::model()->findByPk($workOrderReplacement->work_order_cutting_header_id);
//        $customerId = isset($_GET['CustomerId']) ? $_GET['CustomerId'] : '';

        $receiveDetail = Search::bind(new ReceiveDetail(), isset($_GET['ReceiveDetail']) ? $_GET['ReceiveDetail'] : '');
        $receiveDetailDataProvider = $receiveDetail->searchNotSelectedInCuttingDetailMaterial();

        if (!empty($productName)) {
            $receiveDetailDataProvider->criteria->addCondition('t.product_name LIKE :productName');
            $receiveDetailDataProvider->criteria->params[':productName'] = "%$productName%";
        }

        $receiveDetailDataProvider->criteria->compare('t.height', $receiveDetail->height);
        $receiveDetailDataProvider->criteria->compare('t.width', $receiveDetail->width);
        $receiveDetailDataProvider->criteria->compare('t.length', $receiveDetail->length);

        $receiveSerialNumber = isset($_GET['ReceiveSerialNumber']) ? $_GET['ReceiveSerialNumber'] : '';
        $workOrderCuttingDetailMaterial = Search::bind(new WorkOrderCuttingDetailMaterial(), isset($_GET['WorkOrderCuttingDetailMaterial']) ? $_GET['WorkOrderCuttingDetailMaterial'] : '');
        $workOrderCuttingDetailMaterialDataProvider = $workOrderCuttingDetailMaterial->searchProcessedStock();
        $workOrderCuttingDetailMaterialDataProvider->criteria->with = array('receiveDetail');
        $workOrderCuttingDetailMaterialDataProvider->criteria->addCondition("receiveDetail.serial_number LIKE :serial_number");
        $workOrderCuttingDetailMaterialDataProvider->criteria->params[':serial_number'] = "%{$receiveSerialNumber}%";

        $count = count($workOrderReplacement->details);

        if ($count === 0)
            $this->redirect(array('qualityControlList'));
        
        $workOrderReplacement->detailOffCuts = array();

        if (isset($_POST['Next'])) {

            $this->loadStateOffCut($workOrderReplacement);
            $workOrderReplacement->detailMaterials[$index] = $workOrderReplacement->detailOffCuts;

            Yii::app()->session['WorkOrderReplacement'] = $workOrderReplacement;
            
            if ($index < $count - 1) {
                $this->redirect(array('loop', 'index' => ++$index));
            } else {
                $this->redirect(array('finish'));
            }
        } else if (isset($_POST['Back'])) {
            if ($index > 0) {
                $this->redirect(array('loop', 'index' => --$index));
            } else {
                $this->redirect(array('workOrderCuttingList'));
            }
        }

        $this->render('loop', array(
            'model' => $workOrderReplacement,
            'receiveDetail' => $receiveDetail,
            'receiveDetailDataProvider' => $receiveDetailDataProvider,
            'workOrderCuttingDetailMaterial' => $workOrderCuttingDetailMaterial,
            'workOrderCuttingDetailMaterialDataProvider' => $workOrderCuttingDetailMaterialDataProvider,
            'index' => $index,
            'receiveSerialNumber' => $receiveSerialNumber,
        ));
    }

    public function actionFinish() {
        $workOrderReplacement = isset(Yii::app()->session['WorkOrderReplacement']) ? Yii::app()->session['WorkOrderReplacement'] : $this->instantiate(null);

        $workOrderReplacement->detailOffCuts = array();

        if ($workOrderReplacement->save(Yii::app()->db)) {
            unset(Yii::app()->session['WorkOrderReplacement']);
            $this->redirect(array('view', 'id' => $workOrderReplacement->header->id));
        } else {
            $this->redirect(array('create', 'workOrderCuttingId' => $workOrderReplacement->header->work_order_cutting_header_id));
        }
    }

    public function actionView($id) {
        $model = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('work_order_replacement_header_id', $model->id);

        $detailProductsDataProvider = new CActiveDataProvider('WorkOrderReplacementDetail', array(
            'criteria' => $criteria,
        ));

        $flagCutting = 0;
        foreach ($detailProductsDataProvider->getData() as $detail) {
            if ($detail->is_cut == 1)
                $flagCutting = 1;
        }
        
        $flagMachining = 0;
        foreach ($detailProductsDataProvider->getData() as $detail) {
            if ($detail->is_miling == 1)
                $flagMachining = 1;
            else if ($detail->is_grinding == 1)
                $flagMachining = 1;
            else if ($detail->is_hardness == 1)
                $flagMachining = 1;
            else if ($detail->is_annelying == 1)
                $flagMachining = 1;
            else if ($detail->is_sidemiling == 1)
                $flagMachining = 1;
        }

        $this->render('view', array(
            'model' => $model,
            'detailProductsDataProvider' => $detailProductsDataProvider,
            'flagCutting' => $flagCutting,
            'flagMachining' => $flagMachining,
        ));
    }

    public function actionMemo($id) {
        $model = $this->loadModel($id);

        $this->render('memoMain', array(
            'model' => $model,
        ));
    }

    public function actionMemoMiling($id) {
        $model = $this->loadModel($id);

        $this->render('memoMilling', array(
            'model' => $model,
        ));
    }

    public function actionUpdate($workOrderReplacementDetailId) {
        $workOrderReplacementDetail = WorkOrderReplacementDetail::model()->findByPk($workOrderReplacementDetailId);
        $workOrderReplacementDetailComponent = new WorkOrderReplacementDetailComponent($workOrderReplacementDetail->workOrderCuttingDetailMaterials);
        
        if (isset($_POST['Submit'])) {
            $this->loadStateUpdate($workOrderReplacementDetailComponent);
            if ($workOrderReplacementDetailComponent->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $workOrderReplacementDetail->work_order_replacement_header_id));
        }

        $this->render('update', array(
            'workOrderReplacementDetail' => $workOrderReplacementDetail,
            'workOrderReplacementDetailComponent' => $workOrderReplacementDetailComponent,
        ));
    }

    public function actionAdmin() {
        $model = Search::bind(new WorkOrderReplacementHeader('search'), isset($_GET['WorkOrderReplacementHeader']) ? $_GET['WorkOrderReplacementHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $modelDataProvider = $model->search();
        $modelDataProvider->criteria->with = array(
            'workOrderCuttingHeader' => array(
                'with' => array(
                    'saleHeader' => array(
                        'with' => array(
                            'customer',
                        ),
                    ),
                ),
            ),
        );
        
		$modelDataProvider->criteria->addCondition("customer.company LIKE :company");
		$modelDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $modelDataProvider->criteria->addCondition('t.is_inactive = 0');
        $modelDataProvider->criteria->order = 't.date DESC';

        $this->render('admin', array(
            'model' => $model,
            'modelDataProvider' => $modelDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel($id);
            if ($model !== null) {
                $dbTransaction = Yii::app()->db->beginTransaction();
                try {
                    $valid = true;
                    if ($model->WorkOrderReplacementDetailProducts != NULL) {
                        foreach ($model->WorkOrderReplacementDetailProducts as $detail) {
                            $detail->is_inactive = ActiveRecord::INACTIVE;
                            $valid = $valid && $detail->update(array('is_inactive'));
                        }
                    }

                    if ($model->WorkOrderReplacementDetailServices != NULL) {
                        foreach ($model->WorkOrderReplacementDetailServices as $detail) {
                            $detail->is_inactive = ActiveRecord::INACTIVE;
                            $valid = $valid && $detail->update(array('is_inactive'));
                        }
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

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxHtmlAddDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $model = $this->instantiate($id);
            $this->loadStateOffcut($model);

            if (!empty($_POST['ReceiveDetailId']))
                $model->addDetail($_POST['ReceiveDetailId'], $index, 'receive', $_POST['RowQuantity']);
            else if (!empty($_POST['WorkOrderCuttingDetailMaterialId']))
                $model->addDetail($_POST['WorkOrderCuttingDetailMaterialId'], $index, 'work_order', $_POST['RowQuantity']);

            $this->renderPartial('_detailMaterial', array(
                'model' => $model
            ));
        }
    }
    
    public function actionAjaxHtmlRemoveDetailMaterial($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $model = $this->instantiate($id);
            $this->loadStateOffcut($model);

            $model->removeDetailMaterial($index);

            $this->renderPartial('_detailOffCut', array(
                'model' => $model,
            ));
        }
    }

    public function actionAjaxJsonGetProductWeight($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $model = $this->instantiate($id);
            $this->loadStateOffCut($model);

            $model->detailOffCuts[$index]->weight = $model->detailOffCuts[$index]->weightCalculation;

            $object = array(
                'weight' => CHtml::encode(CHtml::value($model->detailOffCuts[$index], 'weightCalculation')),
            );

            echo CJSON::encode($object);
        }
    }
}