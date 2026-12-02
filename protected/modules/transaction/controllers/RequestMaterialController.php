<?php

class RequestMaterialController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }
    
    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('purchaseRequestCreate'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('purchaseRequestEdit'))) {
                $this->redirect(array('/site/login'));
            }
        }
        if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'view') {
            if (!(Yii::app()->user->checkAccess('purchaseRequestCreate') || Yii::app()->user->checkAccess('purchaseRequestEdit') || Yii::app()->user->checkAccess('purchaseRequestView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }


    public function actionCreate() {
        $requestMaterial = $this->instantiate(null);
        $requestMaterial->header->transaction_date = date('Y-m-d');
        $requestMaterial->header->admin_id = Yii::app()->user->id;
        $requestMaterial->header->created_datetime = date('Y-m-d H:i:s');

        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($requestMaterial);
            $requestMaterial->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($requestMaterial->header->transaction_date)), Yii::app()->dateFormatter->format('yy', strtotime($requestMaterial->header->transaction_date)));
            
            if ($requestMaterial->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $requestMaterial->header->id));
            }
        }

        $this->render('create', array(
            'requestMaterial' => $requestMaterial,
        ));
    }

    public function actionUpdate($id) {
        $requestMaterial = $this->instantiate($id);
        $requestMaterial->header->admin_id_updated = Yii::app()->user->id;
        $requestMaterial->header->updated_datetime = date('Y-m-d H:i:s');

        if (isset($_POST['Submit'])) {
            $this->loadState($requestMaterial);
            
            if ($requestMaterial->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $requestMaterial->header->id));
            }
        }

        $this->render('update', array(
            'requestMaterial' => $requestMaterial,
        ));
    }

    public function actionView($id) {
        $requestMaterial = $this->loadModel($id);
        $postImages = RequestMaterialImage::model()->findAllByAttributes(array('request_material_header_id' => $requestMaterial->id, 'is_inactive' => 0));
        
        $this->render('view', array(
            'requestMaterial' => $requestMaterial,
            'postImages' => $postImages,
        ));
    }

    public function actionMemo($id) {
        $requestMaterial = $this->loadModel($id);

        $this->render('memo', array(
            'requestMaterial' => $requestMaterial,
        ));
    }

    public function actionAdmin() {
        $requestMaterial = Search::bind(new RequestMaterialHeader('search'), isset($_GET['RequestMaterialHeader']) ? $_GET['RequestMaterialHeader'] : array());
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        $dataProvider = $requestMaterial->search();

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'requestMaterial' => $requestMaterial,
            'dataProvider' => $dataProvider,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $requestMaterialHeader = $this->loadModel($id);
            if ($requestMaterialHeader !== null) {
                $requestMaterialHeader->is_inactive = ActiveRecord::INACTIVE;
                $requestMaterialHeader->update(array('is_inactive'));
                
                foreach ($requestMaterialHeader->requestMaterialDetails as $detail) {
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

    public function actionAjaxHtmlAddMaterial($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestMaterial = $this->instantiate($id);
            $this->loadState($requestMaterial);

            $quantity = isset($_POST['Quantity']) ? $_POST['Quantity'] : 0;
            $materialName = isset($_POST['MaterialName']) ? $_POST['MaterialName'] : '';
            $productCategoryId = isset($_POST['ProductCategoryId']) ? $_POST['ProductCategoryId'] : '';
            $height = isset($_POST['Height']) ? $_POST['Height'] : '0.00';
            $width = isset($_POST['Width']) ? $_POST['Width'] : '0.00';
            $length = isset($_POST['Length']) ? $_POST['Length'] : '0.00';
            
            if (!empty($materialName) && !empty($productCategoryId) && !empty($height) && !empty($length)) {
                for ($i = 0; $i < $quantity; $i++) {
                    $requestMaterialDetail = new RequestMaterialDetail();
                    $requestMaterialDetail->material_name = $materialName;
                    $requestMaterialDetail->product_category_id = $productCategoryId;
                    $requestMaterialDetail->quantity = 1;
                    $requestMaterialDetail->height = $height;
                    $requestMaterialDetail->width = $width;
                    $requestMaterialDetail->length = $length;
                    $requestMaterialDetail->weight = $requestMaterialDetail->getWeightForRequestMaterial();
                    $requestMaterial->details[] = $requestMaterialDetail;
                }
            }

            $this->renderPartial('_detail', array(
                'requestMaterial' => $requestMaterial,
            ));
        }
    }

    public function actionAjaxHtmlRemoveMaterial($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestMaterial = $this->instantiate($id);
            $this->loadState($requestMaterial);

            $requestMaterial->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'requestMaterial' => $requestMaterial,
            ));
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestMaterial = $this->instantiate($id);
            $this->loadState($requestMaterial);

            $object = array(
                'totalQuantity' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestMaterial->totalQuantity)),
                'totalWeight' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $requestMaterial->totalWeight)),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonGetProductWeight($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestMaterial = $this->instantiate($id);
            $this->loadState($requestMaterial);

            $requestMaterial->details[$index]->weight = $requestMaterial->details[$index]->weightForRequestMaterial;

            $object = array(
                'weight' => CHtml::encode(CHtml::value($requestMaterial->details[$index], 'weightForRequestMaterial')),
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $requestMaterial = new RequestMaterial(new RequestMaterialHeader(), array());
        } else {
            $requestMaterialHeader = $this->loadModel($id);
            $requestMaterial = new RequestMaterial($requestMaterialHeader, $requestMaterialHeader->requestMaterialDetails);
        }

        return $requestMaterial;
    }

    public function loadModel($id) {
        $model = RequestMaterialHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        
        return $model;
    }

    public function loadState($requestMaterial) {
        if (isset($_POST['RequestMaterialHeader'])) {
            $requestMaterial->header->attributes = $_POST['RequestMaterialHeader'];
        }

        if (isset($_POST['RequestMaterialDetail'])) {
            foreach ($_POST['RequestMaterialDetail'] as $i => $material) {
                if (isset($requestMaterial->details[$i])) {
                    $requestMaterial->details[$i]->attributes = $material;
                } else {
                    $detail = new RequestMaterialDetail();
                    $detail->attributes = $material;
                    $requestMaterial->details[] = $detail;
                }
            }
            if (count($_POST['RequestMaterialDetail']) < count($requestMaterial->details)) {
                array_splice($requestMaterial->details, $i + 1);
            }
        } else {
            $requestMaterial->details = array();
        }
    }
}