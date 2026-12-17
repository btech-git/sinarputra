<?php

/**
 * Browse journal vouchers imported from Accurate.
 */
class JournalController extends Controller
{
    public function filters()
    {
        return array('access');
    }

    public function filterAccess($filterChain)
    {
        if (!(Yii::app()->user->checkAccess('journalVoucherCreate') || Yii::app()->user->checkAccess('journalVoucherEdit') || Yii::app()->user->checkAccess('journalVoucherView'))) {
            $this->redirect(array('/site/login'));
        }
        $filterChain->run();
    }

    public function actionAdmin()
    {
        $model = new AccurateJournalHeader('search');
        $model->unsetAttributes();
        if (isset($_GET['AccurateJournalHeader'])) {
            $model->attributes = $_GET['AccurateJournalHeader'];
        }

        $this->render('admin', array(
            'model' => $model,
            'dataProvider' => $model->search(),
        ));
    }

    public function actionView($id)
    {
        $journal = AccurateJournalHeader::model()->findByPk($id);
        if ($journal === null) {
            throw new CHttpException(404, 'Journal not found.');
        }

        $detailsDataProvider = new CActiveDataProvider('AccurateJournalDetail', array(
            'criteria' => array(
                'condition' => 'accurate_journal_header_id = :id',
                'params' => array(':id' => $journal->id),
                'order' => 'line_number ASC',
            ),
            'pagination' => false,
        ));

        $this->render('view', array(
            'journal' => $journal,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }
}
