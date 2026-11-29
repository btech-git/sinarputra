<?php

class RequestItemController extends Controller {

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
        $requestItem = $this->instantiate(null);
        $requestItem->header->transaction_date = date('Y-m-d');
        $requestItem->header->admin_id = Yii::app()->user->id;
        $requestItem->header->created_datetime = date('Y-m-d H:i:s');

        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : array());
        $itemDataProvider = $item->searchForPurchaseItem();

        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($requestItem);
            $requestItem->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($requestItem->header->transaction_date)), Yii::app()->dateFormatter->format('yy', strtotime($requestItem->header->transaction_date)));
            
            if ($requestItem->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $requestItem->header->id));
            }
        }

        $this->render('create', array(
            'requestItem' => $requestItem,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $requestItem = $this->instantiate($id);
        $requestItem->header->admin_id_updated = Yii::app()->user->id;
        $requestItem->header->updated_datetime = date('Y-m-d H:i:s');

        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : array());
        $itemDataProvider = $item->searchForPurchaseItem();

        if (isset($_POST['Submit'])) {
            $this->loadState($requestItem);
            
            if ($requestItem->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $requestItem->header->id));
            }
        }

        $this->render('update', array(
            'requestItem' => $requestItem,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider,
        ));
    }

    public function actionView($id) {
        $requestItem = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('t.request_item_header_id', $requestItem->id);
        $detailsDataProvider = new CActiveDataProvider('RequestItemDetail', array(
            'criteria' => $criteria,
        ));

        $postImages = RequestItemImage::model()->findAllByAttributes(array('request_item_header_id' => $requestItem->id, 'is_inactive' => 0));
        
        $this->render('view', array(
            'requestItem' => $requestItem,
            'detailsDataProvider' => $detailsDataProvider,
            'postImages' => $postImages,
        ));
    }

    public function actionMemo($id) {
        $requestItem = $this->loadModel($id);

        $this->render('memo', array(
            'requestItem' => $requestItem,
        ));
    }

    public function actionAdmin() {
        $requestItem = Search::bind(new RequestItemHeader('search'), isset($_GET['RequestItemHeader']) ? $_GET['RequestItemHeader'] : array());
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        $dataProvider = $requestItem->search();

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'requestItem' => $requestItem,
            'dataProvider' => $dataProvider,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $requestItemHeader = $this->loadModel($id);
            if ($requestItemHeader !== null) {
                $requestItemHeader->is_inactive = ActiveRecord::INACTIVE;
                $requestItemHeader->update(array('is_inactive'));
                
                foreach ($requestItemHeader->requestItemDetails as $detail) {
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

    public function actionAjaxHtmlAddItem($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestItem = $this->instantiate($id);
            $this->loadState($requestItem);

            if (isset($_POST['ItemId'])) {
                $requestItem->addDetail($_POST['ItemId']);
            }

            $this->renderPartial('_detail', array(
                'requestItem' => $requestItem,
            ));
        }
    }

    public function actionAjaxHtmlRemoveItem($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestItem = $this->instantiate($id);
            $this->loadState($requestItem);

            $requestItem->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'requestItem' => $requestItem,
            ));
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $requestItem = $this->instantiate($id);
            $this->loadState($requestItem);

            $object = array(
                'totalQuantity' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $requestItem->totalQuantity)),
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $requestItem = new RequestItem(new RequestItemHeader(), array());
        } else {
            $requestItemHeader = $this->loadModel($id);
            $requestItem = new RequestItem($requestItemHeader, $requestItemHeader->requestItemDetails);
        }

        return $requestItem;
    }

    public function loadModel($id) {
        $model = RequestItemHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        
        return $model;
    }

    public function loadState($requestItem) {
        if (isset($_POST['RequestItemHeader'])) {
            $requestItem->header->attributes = $_POST['RequestItemHeader'];
        }

        if (isset($_POST['RequestItemDetail'])) {
            foreach ($_POST['RequestItemDetail'] as $i => $item) {
                if (isset($requestItem->details[$i])) {
                    $requestItem->details[$i]->attributes = $item;
                } else {
                    $detail = new RequestItemDetail();
                    $detail->attributes = $item;
                    $requestItem->details[] = $detail;
                }
            }
            if (count($_POST['RequestItemDetail']) < count($requestItem->details)) {
                array_splice($requestItem->details, $i + 1);
            }
        } else {
            $requestItem->details = array();
        }
    }
}