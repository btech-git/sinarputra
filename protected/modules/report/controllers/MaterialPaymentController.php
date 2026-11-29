<?php

class MaterialPaymentController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('salePaymentReportView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        $materialPaymentHeader = Search::bind(new MaterialPaymentHeader('search'), isset($_GET['MaterialPaymentHeader']) ? $_GET['MaterialPaymentHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
    
        $materialPaymentSummary = new MaterialPaymentSummary($materialPaymentHeader->search());
        $materialPaymentSummary->setupLoading();
        $materialPaymentSummary->setupPaging($pageSize, $currentPage);
        $materialPaymentSummary->setupSorting();
        $materialPaymentSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($materialPaymentSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'materialPaymentHeader' => $materialPaymentHeader,
            'materialPaymentSummary' => $materialPaymentSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            
        ));
    }

    protected function saveToExcel($materialPaymentSummary, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Sinar Putra Metalindo');
        $documentProperties->setTitle('Laporan Pelunasan Manual');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Pelunasan Manual');

        $worksheet->mergeCells('A1:U1');
        $worksheet->mergeCells('A2:U2');
        $worksheet->mergeCells('A3:U3');
        $worksheet->getStyle('A1:U3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:U3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Sinar Putra Metalindo');
        $worksheet->setCellValue('A2', 'Laporan Pelunasan Manual');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:U4');
    
        $worksheet->getStyle("A6:U6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:U6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:U6')->getFont()->setBold(true);

        $worksheet->setCellValue('A6', 'Tgl');
        $worksheet->setCellValue('B6', 'NO Nota');
        $worksheet->setCellValue('C6', 'Kode Customer');
        $worksheet->setCellValue('D6', 'Customer');
        $worksheet->setCellValue('E6', 'Jenis');
        $worksheet->setCellValue('F6', 'Sales');
        $worksheet->setCellValue('G6', 'Invoice');
        $worksheet->setCellValue('H6', 'No Tax');
        $worksheet->setCellValue('I6', 'Tgl INV');
        $worksheet->setCellValue('J6', 'Tgl TT');
        $worksheet->setCellValue('K6', 'TOP');
        $worksheet->setCellValue('L6', 'Tgl TOP');
        $worksheet->setCellValue('M6', 'Jumlah');
        $worksheet->setCellValue('N6', 'PPH 23');
        $worksheet->setCellValue('O6', 'Selisih Bayar 1');
        $worksheet->setCellValue('P6', 'Jumlah 1');
        $worksheet->setCellValue('Q6', 'Selisih Bayar 2');
        $worksheet->setCellValue('R6', 'Jumlah 2');
        $worksheet->setCellValue('S6', 'User');
        $worksheet->setCellValue('T6', 'Keterangan');
        $worksheet->setCellValue('U6', 'Catatan');

        $counter = 7;

        foreach ($materialPaymentSummary->dataProvider->data as $header) {
            $lastId = '';
            foreach ($header->materialPaymentDetails as $detail) {
                
                $worksheet->setCellValue("A{$counter}", CHtml::encode($header->date_transaction));
                $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(MaterialPaymentHeader::CN_CONSTANT)));
                $worksheet->setCellValue("C{$counter}", CHtml::encode(CHtml::value($header, 'customer.code')));
                $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'customer.company')));
                $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($detail, 'paymentType.name')));
                $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'materialInvoiceHeader.employeeIdSalesman.name')));
                $worksheet->setCellValue("G{$counter}", CHtml::encode($detail->materialInvoiceHeader->getCodeNumber(MaterialInvoiceHeader::CN_CONSTANT)));
                $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'materialInvoiceHeader.tax_number')));
                $worksheet->setCellValue("I{$counter}", CHtml::encode($detail->materialInvoiceHeader->date));
                $materialReceiptDetail = MaterialReceiptDetail::model()->findByAttributes(array('material_invoice_header_id' => $detail->material_invoice_header_id));
                $worksheet->setCellValue("J{$counter}", CHtml::encode(CHtml::value($materialReceiptDetail, 'materialReceiptHeader.date')));
                $worksheet->setCellValue("K{$counter}", CHtml::encode(CHtml::value($header, 'customer.invoice_due_days')));
                $worksheet->setCellValue("L{$counter}", CHtml::encode($detail->materialInvoiceHeader->due_date));
                $worksheet->setCellValue("M{$counter}", CHtml::encode(CHtml::value($detail, 'amount')));
                $worksheet->setCellValue("N{$counter}", CHtml::encode(CHtml::value($detail, 'amountAfterIncomeTax')));
                $worksheet->setCellValue("O{$counter}", CHtml::value($detail, 'accountIdAdditionalPayment1.name'));
                $worksheet->setCellValue("P{$counter}", CHtml::value($detail, 'additional_payment_1'));
                $worksheet->setCellValue("Q{$counter}", CHtml::value($detail, 'accountIdAdditionalPayment2.name'));
                $worksheet->setCellValue("R{$counter}", CHtml::value($detail, 'additional_payment_2'));
                $worksheet->setCellValue("S{$counter}", CHtml::encode(CHtml::value($header, 'admin.name')));
                $worksheet->setCellValue("T{$counter}", CHtml::encode(CHtml::value($detail, 'memo')));
                $worksheet->setCellValue("U{$counter}", CHtml::encode(CHtml::value($header, 'note')));

                $lastId = $header->id; 
                $counter++;
            }
        }

        $counter++;

        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Pelunasan Manual.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}
