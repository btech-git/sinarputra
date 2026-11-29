<?php

class ReceiveItemController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('receiveItemReportView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        $receiveItemHeader = Search::bind(new ReceiveItemHeader('search'), isset($_GET['ReceiveItemHeader']) ? $_GET['ReceiveItemHeader'] : array());
        
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $receiveItemSummary = new ReceiveItemSummary($receiveItemHeader->search());
        $receiveItemSummary->setupLoading();
        $receiveItemSummary->setupPaging($pageSize, $currentPage);
        $receiveItemSummary->setupSorting();
        $receiveItemSummary->setupFilter($startDate, $endDate, $supplierName);

        if (isset($_GET['SaveToExcel'])) {
            $this->saveToExcel($receiveItemSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'receiveItemHeader' => $receiveItemHeader,
            'receiveItemSummary' => $receiveItemSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
        ));
    }

    protected function saveToExcel($receiveItemSummary, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT Sinar Putra Metalindo');
        $documentProperties->setTitle('Penerimaan Bahan Penunjang');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Penerimaan Bahan Penunjang');

        $worksheet->mergeCells('A1:J1');
        $worksheet->mergeCells('A2:J2');
        $worksheet->mergeCells('A3:J3');
        
        $worksheet->getStyle('A1:J5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:J5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'PT Sinar Putra Metalindo');
        $worksheet->setCellValue('A2', 'Laporan Penerimaan Bahan Penunjang');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->getStyle("A5:J5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:J5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Tanggal');
        $worksheet->setCellValue('B5', 'Penerimaan');
        $worksheet->setCellValue('C5', 'Supplier');
        $worksheet->setCellValue('D5', 'PO#');
        $worksheet->setCellValue('E5', 'Catatan');
        $worksheet->setCellValue('F5', 'Item');
        $worksheet->setCellValue('G5', 'Category');
        $worksheet->setCellValue('H5', 'Quantity Order');
        $worksheet->setCellValue('I5', 'Quantity Terima');
        $worksheet->setCellValue('J5', 'User');

        $counter = 6;

        foreach ($receiveItemSummary->dataProvider->data as $header) {
            foreach ($header->receiveItemDetails as $detail) {
                $worksheet->setCellValue("A{$counter}", CHtml::value($header,'date'));
                $worksheet->setCellValue("B{$counter}", $header->getCodeNumber(ReceiveItemHeader::CN_CONSTANT));
                $worksheet->setCellValue("C{$counter}", CHtml::value($header,'purchaseItemHeader.supplier.company'));
                $worksheet->setCellValue("D{$counter}", $header->purchaseItemHeader ? $header->purchaseItemHeader->getCodeNumber(PurchaseItemHeader::CN_CONSTANT) : "");
                $worksheet->setCellValue("E{$counter}", CHtml::value($header,'note'));
                $worksheet->setCellValue("F{$counter}", CHtml::value($detail,'purchaseItemDetail.item.name'));
                $worksheet->setCellValue("G{$counter}", CHtml::value($detail,'purchaseItemDetail.item.itemCategory.name'));
                $worksheet->setCellValue("H{$counter}", CHtml:: value($detail, 'purchaseItemDetail.quantity'));
                $worksheet->setCellValue("I{$counter}", CHtml:: value($detail, 'quantity'));
                $worksheet->setCellValue("J{$counter}", CHtml::value($header,'admin.username'));

                $counter++;
            }
        }



        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Penerimaan Bahan Penunjang.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
