<?php

class PurchaseController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('purchaseReportView'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';

        $purchaseSummary = new PurchaseSummary($purchaseHeader->search());
        $purchaseSummary->setupLoading();
        $purchaseSummary->setupPaging($pageSize, $currentPage);
        $purchaseSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierName' => $supplierName,
            'status' => $status
        );
        $purchaseSummary->setupFilter($filters);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchaseSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'purchaseHeader' => $purchaseHeader,
            'purchaseSummary' => $purchaseSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
            'status' => $status
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data) {
            $grandTotal += $data->grandTotal;
        }

        return $grandTotal;
    }

    protected function saveToExcel($purchaseSummary, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT Sinar Putra Metalindo');
        $documentProperties->setTitle('Laporan Order Pembelian');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Order Pembelian');

        $worksheet->mergeCells('A1:R1');
        $worksheet->mergeCells('A2:R2');
        $worksheet->mergeCells('A3:R3');
        
        $worksheet->getStyle('A1:R5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:R5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'PT Sinar Putra Metalindo');
        $worksheet->setCellValue('A2', 'Laporan Order Pembelian');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->getStyle("A5:R5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:R5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Tanggal');
        $worksheet->setCellValue('B5', 'Pembelian#');
        $worksheet->setCellValue('C5', 'Supplier');
        $worksheet->setCellValue('D5', 'Catatan');
        $worksheet->setCellValue('E5', 'Nama Barang');
        $worksheet->setCellValue('F5', 'Panjang');
        $worksheet->setCellValue('G5', 'Lebar');
        $worksheet->setCellValue('H5', 'Tinggi');
        $worksheet->setCellValue('I5', 'Quantity');
        $worksheet->setCellValue('J5', 'Satuan');
        $worksheet->setCellValue('K5', 'Harga Satuan');
        $worksheet->setCellValue('L5', 'Total');
        $worksheet->setCellValue('M5', 'Sub Total');
        $worksheet->setCellValue('N5', 'Disc');
        $worksheet->setCellValue('O5', 'Total Before Tax');
        $worksheet->setCellValue('P5', 'PPN');
        $worksheet->setCellValue('Q5', 'Grand Total');
        $worksheet->setCellValue('R5', 'User');

        $counter = 6;

        $grandTotalSum = '0.00';
        foreach ($purchaseSummary->dataProvider->data as $header) {
            $grandTotal = $header->grandTotal;
            
            if ($header->is_service == 1) {
                foreach ($header->purchaseDetailServices as $service) {
                    $worksheet->setCellValue("A{$counter}", $header->date);
                    $worksheet->setCellValue("B{$counter}", $header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
                    $worksheet->setCellValue("C{$counter}", CHtml::value($header,'supplier.company'));
                    $worksheet->setCellValue("D{$counter}", CHtml::value($header,'note'));
                    $worksheet->setCellValue("E{$counter}", CHtml::value($service,'name'));
                    $worksheet->setCellValue("F{$counter}", CHtml::value($service,'length_final'));
                    $worksheet->setCellValue("G{$counter}", CHtml::value($service,'width_final'));
                    $worksheet->setCellValue("H{$counter}", CHtml::value($service,'height_final'));
                    $worksheet->setCellValue("I{$counter}", CHtml::value($service,'quantity'));
                    $worksheet->setCellValue("J{$counter}", CHtml::value($service,'purchaseHeader.currency.code'));
                    $worksheet->setCellValue("K{$counter}", CHtml::value($service,'amount'));
                    $worksheet->setCellValue("L{$counter}", CHtml::value($service,'total'));
                    $worksheet->setCellValue("M{$counter}", $header->serviceSubTotal);
                    $worksheet->setCellValue("N{$counter}", $header->discount);
                    $worksheet->setCellValue("O{$counter}", $header->serviceTax);
                    $worksheet->setCellValue("P{$counter}", $header->calculatedTax);
                    $worksheet->setCellValue("Q{$counter}", $grandTotal);
                    $worksheet->setCellValue("M{$counter}", CHtml::value($header,'admin.name'));

                    $counter++;
                }
            } else {
                foreach ($header->purchaseDetails as $detail) {
                    $worksheet->setCellValue("A{$counter}", $header->date);
                    $worksheet->setCellValue("B{$counter}", $header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
                    $worksheet->setCellValue("C{$counter}", CHtml::value($header,'supplier.company'));
                    $worksheet->setCellValue("D{$counter}", CHtml::value($header,'note'));
                    $worksheet->setCellValue("E{$counter}", CHtml::value($detail,'product_name'). ' '. CHtml::value($detail,'productCategory.name'));
                    $worksheet->setCellValue("F{$counter}", CHtml::value($detail,'length'));
                    $worksheet->setCellValue("G{$counter}", CHtml::value($detail,'width'));
                    $worksheet->setCellValue("H{$counter}", CHtml::value($detail,'height'));
                    $worksheet->setCellValue("I{$counter}", CHtml::value($detail,'quantity'));
                    $worksheet->setCellValue("J{$counter}", CHtml::value($detail,'purchaseHeader.currency.code'));
                    $worksheet->setCellValue("K{$counter}", $detail->unit_price);
                    $worksheet->setCellValue("L{$counter}", $detail->total);
                    $worksheet->setCellValue("M{$counter}", $header->subTotal);
                    $worksheet->setCellValue("N{$counter}", $header->discount);
                    $worksheet->setCellValue("O{$counter}", $header->totalBeforeTax);
                    $worksheet->setCellValue("P{$counter}", $header->calculatedTax);
                    $worksheet->setCellValue("Q{$counter}", $grandTotal);
                    $worksheet->setCellValue("R{$counter}", CHtml::value($header,'admin.name'));
                    $counter++;
                }
            }
            
            $grandTotalSum += $grandTotal;
        }
        $worksheet->getStyle("A{$counter}:R{$counter}")->getFont()->setBold(true);
        $worksheet->getStyle("A{$counter}:R{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        
        $worksheet->setCellValue("P{$counter}", 'Total Pembelian ');
        $worksheet->setCellValue("Q{$counter}", $grandTotalSum);

        $counter++;

        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        ob_end_clean();
        // We'll be outputting an excel file
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Laporan Order Pembelian.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
