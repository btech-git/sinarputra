<?php

class ExpenseController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('expenseCreate'))) {
                $this->redirect(array('/site/login'));
            }
        }

        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('expenseEdit'))) {
                $this->redirect(array('/site/login'));
            }
        }

        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'admin'
        ) {
            if (!(Yii::app()->user->checkAccess('expenseCreate') || Yii::app()->user->checkAccess('expenseEdit') || Yii::app()->user->checkAccess('expenseView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = ExpenseHeader::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }
        
        return $model;
    }

    public function loadState($expense) {
        if (isset($_POST['ExpenseHeader'])) {
            $expense->header->attributes = $_POST['ExpenseHeader'];
        }
        if (isset($_POST['ExpenseDetail'])) {
            foreach ($_POST['ExpenseDetail'] as $i => $item) {
                if (isset($expense->details[$i])) {
                    $expense->details[$i]->attributes = $item;
                } else {
                    $detail = new ExpenseDetail();
                    $detail->attributes = $item;
                    $expense->details[] = $detail;
                }
            }
            if (count($_POST['ExpenseDetail']) < count($expense->details)) {
                array_splice($expense->details, $i + 1);
            }
        } else {
            $expense->details = array();
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $expense = new Expense(new ExpenseHeader(), array());
        } else {
            $expenseHeader = $this->loadModel($id);
            $expense = new Expense($expenseHeader, $expenseHeader->expenseDetails);
        }

        return $expense;
    }

    public function actionCreate() {
        $expense = $this->instantiate(null);
        $expense->header->date = date('Y-m-d');
        $expense->header->admin_id = Yii::app()->user->id;
        $expense->header->created_datetime = date('Y-m-d H:i:s');

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($expense);
            $expense->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($expense->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($expense->header->date)));
            
            if ($expense->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $expense->header->id));
            }
        }

        $this->render('create', array(
            'expense' => $expense,
            'account' => $account,
            'customer' => $customer,
            'accountDataProvider' => $accountDataProvider
        ));
    }

    public function actionView($id) {
        $expense = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('expense_header_id', $expense->id);
        $detailsDataProvider = new CActiveDataProvider('ExpenseDetail', array(
            'criteria' => $criteria,
        ));

        $postImages = ExpenseImage::model()->findAllByAttributes(array('expense_header_id' => $expense->id, 'is_inactive' => 0));
        
        $this->render('view', array(
            'expense' => $expense,
            'detailsDataProvider' => $detailsDataProvider,
            'postImages' => $postImages,
        ));
    }

    public function actionMemo($id) {
        $expense = $this->loadModel($id);

        $this->render('memo', array(
            'expense' => $expense
        ));
    }

    public function actionAdmin() {
        $expense = Search::bind(new ExpenseHeader('search'), isset($_GET['ExpenseHeader']) ? $_GET['ExpenseHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $expense->searchWithPaging();
        $dataProvider->criteria->condition = 't.is_inactive = 0';
        $dataProvider->criteria->with = array(
            'customer',
            'branch',
        );

        $this->render('admin', array(
            'expense' => $expense,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionUpdate($id) {
        $expense = $this->instantiate($id);
        $expense->header->admin_id_updated = Yii::app()->user->id;
        $expense->header->updated_datetime = date('Y-m-d H:i:s');

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit']) && IdempotentManager::check()) {
            $this->loadState($expense);
            if ($expense->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $expense->header->id));
            }
        }

        $this->render('update', array(
            'expense' => $expense,
            'account' => $account,
            'customer' => $customer,
            'accountDataProvider' => $accountDataProvider
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $expenseHeader = ExpenseHeader::model()->resetScope()->findByPk($id);
            
            if ($expenseHeader !== null) {
                JournalAccounting::model()->deleteAllByAttributes(array(
                    'transaction_number' => $expenseHeader->getCodeNumber(ExpenseHeader::CN_CONSTANT),
                    'transaction_type' => AccountingJournalHelper::EXPENSE,
                ));

                $expenseHeader->is_inactive = !$expenseHeader->is_inactive;
                $expenseHeader->update(array('is_inactive'));
                
                foreach ($expenseHeader->expenseDetails as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $accountId = isset($_POST['AccountId']) ? $_POST['AccountId'] : '';
            if (!empty($accountId))
                $expense->addDetail($accountId);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $expense->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);

            $this->loadState($expense);

            $object = array(
                'amount' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($expense->details[$index], 'amount')),
                'grandTotal' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($expense, 'grandTotal')),
            );

            echo CJSON::encode($object);
        }
    }

}