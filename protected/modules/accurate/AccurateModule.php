<?php

/**
 * Accurate Online integration.
 *
 * Pulls journal vouchers ("Jurnal Umum") from the Accurate Online API into
 * tblsp_accurate_journal_header / tblsp_accurate_journal_detail.
 *
 * Settings live in Yii::app()->params['accurate'] (protected/config/accurate.php).
 * Web pages: index.php?r=accurate/default/index
 * Console:   protected/yiic accuratejournal import
 */
class AccurateModule extends CWebModule
{
    public function init()
    {
        $this->setImport(array(
            'accurate.models.*',
            'accurate.components.*',
        ));
    }

    public function beforeControllerAction($controller, $action)
    {
        return parent::beforeControllerAction($controller, $action);
    }
}
