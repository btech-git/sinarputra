<?php

class PurchasePaymentDetailController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('purchasePaymentReportView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        $purchasePaymentHeader = Search::bind(new PurchasePaymentHeader('search'), isset($_GET['PurchasePaymentHeader']) ? $_GET['PurchasePaymentHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
    
        $purchasePaymentSummary = new PurchasePaymentSummary($purchasePaymentHeader->search());
        $purchasePaymentSummary->setupLoading();
        $purchasePaymentSummary->setupPaging($pageSize, $currentPage);
        $purchasePaymentSummary->setupSorting();
        $purchasePaymentSummary->setupFilter($startDate, $endDate, $supplierName);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchasePaymentSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'purchasePaymentHeader' => $purchasePaymentHeader,
            'purchasePaymentSummary' => $purchasePaymentSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
        ));
    }

    protected function saveToExcel($purchasePaymentSummary, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Sinar Putra Metalindo');
        $documentProperties->setTitle('Laporan Pembayaran Pembelian');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Pembayaran Pembelian');

        $worksheet->mergeCells('A1:N1');
        $worksheet->mergeCells('A2:N2');
        $worksheet->mergeCells('A3:N3');
        
        $worksheet->getStyle('A1:N5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:N5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'Sinar Putra Metalindo');
        $worksheet->setCellValue('A2', 'Laporan Pembayaran Pembelian');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->getStyle("A5:N5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:N5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Tanggal');
        $worksheet->setCellValue('B5', 'NO Pembayaran');
        $worksheet->setCellValue('C5', 'Supplier');
        $worksheet->setCellValue('D5', 'TOP (hari)');
        $worksheet->setCellValue('E5', 'Jenis Pembayaran');
        $worksheet->setCellValue('F5', 'Invoice #');
        $worksheet->setCellValue('G5', 'Tanggal Invoice');
        $worksheet->setCellValue('H5', 'Jatuh Tempo');
        $worksheet->setCellValue('I5', 'User');
        $worksheet->setCellValue('J5', 'Keterangan');
        $worksheet->setCellValue('K5', 'Catatan');
        $worksheet->setCellValue('L5', 'Total');
        $worksheet->setCellValue('M5', 'Pembayaran');
        $worksheet->setCellValue('N5', 'Sisa');

        $counter = 6;

        $totalPayable = '0.00';
        $totalPayment = '0.00';
        $totalRemaining = '0.00';
        
        foreach ($purchasePaymentSummary->dataProvider->data as $header) {
            foreach ($header->purchasePaymentDetails as $detail) {
                $payableAmount = CHtml::value($detail, 'payable_amount');
                $paymentAmount = CHtml::value($detail, 'amount');
                $remainingAmount = CHtml::value($detail, 'remainingAmount');
                
                $worksheet->setCellValue("A{$counter}", CHtml::value($header, 'date'));
                $worksheet->setCellValue("B{$counter}", $header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT));
                $worksheet->setCellValue("C{$counter}", CHtml::value($header, 'supplier.company'));
                $worksheet->setCellValue("D{$counter}", CHtml::value($header, 'supplier.invoice_due_days'));
                $worksheet->setCellValue("E{$counter}", CHtml::value($detail, 'paymentType.name'));
                $worksheet->setCellValue("F{$counter}", $detail->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT));
                $worksheet->setCellValue("G{$counter}", CHtml::value($detail, 'purchaseInvoice.date'));
                $worksheet->setCellValue("H{$counter}", CHtml::value($detail, 'purchaseInvoice.due_date'));
                $worksheet->setCellValue("I{$counter}", CHtml::value($header, 'admin.name'));
                $worksheet->setCellValue("J{$counter}", CHtml::value($detail, 'memo'));
                $worksheet->setCellValue("K{$counter}", CHtml::value($header, 'note'));
                $worksheet->setCellValue("L{$counter}", $payableAmount);
                $worksheet->setCellValue("M{$counter}", $paymentAmount);
                $worksheet->setCellValue("N{$counter}", $remainingAmount);

                $totalPayable += $payableAmount;
                $totalPayment += $paymentAmount;
                $totalRemaining += $remainingAmount;
                
                $counter++;
            }
        }
        
        $worksheet->getStyle("A{$counter}:N{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A{$counter}:N{$counter}")->getFont()->setBold(true);

        $worksheet->setCellValue("K{$counter}", 'TOTAL');
        $worksheet->setCellValue("L{$counter}", $totalPayable);
        $worksheet->setCellValue("M{$counter}", $totalPayment);
        $worksheet->setCellValue("N{$counter}", $totalRemaining);

        $counter++;

        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Pelunasan Pembelian.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}
