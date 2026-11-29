<?php

class PurchaseDetailController extends Controller {

    public function filters() {
        return array(
            'access',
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

        $purchaseDetailSummary = new PurchaseDetailSummary($purchaseHeader->search());
        $purchaseDetailSummary->setupLoading();
        $purchaseDetailSummary->setupPaging($pageSize, $currentPage);
        $purchaseDetailSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierName' => $supplierName,
            'status' => $status
        );
        $purchaseDetailSummary->setupFilter($filters);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchaseDetailSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'purchaseHeader' => $purchaseHeader,
            'purchaseDetailSummary' => $purchaseDetailSummary,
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
            foreach ($data->purchaseDetails as $detail) {
                $grandTotal += $detail->total;
            }
        }

        return $grandTotal;
    }

    protected function saveToExcel($purchaseDetailSummary, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
		
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Sinar Putra Metalindo');
        $documentProperties->setTitle('Laporan Pembelian Detail');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Order Pembelian');

        $worksheet->mergeCells('A1:V1');
        $worksheet->mergeCells('A2:V2');
        $worksheet->mergeCells('A3:V3');
        
        $worksheet->getStyle('A1:AB5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:AB5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'PT Sinar Putra Metalindo');
        $worksheet->setCellValue('A2', 'Laporan Pembelian Detail');
        $worksheet->setCellValue('A3', $startDate . ' - ' . $endDate);

        $worksheet->getStyle("A5:AB5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:AB5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Tanggal');
        $worksheet->setCellValue('B5', 'PO #');
        $worksheet->setCellValue('C5', 'Divisi');
        $worksheet->setCellValue('D5', 'Payment');
        $worksheet->setCellValue('E5', 'Supplier');
        $worksheet->setCellValue('F5', 'Tipe');
        $worksheet->setCellValue('G5', 'Grade');
        $worksheet->setCellValue('H5', 'Kategori');
        $worksheet->setCellValue('I5', 'Tbl/Dmtr');
        $worksheet->setCellValue('J5', 'Lbr');
        $worksheet->setCellValue('K5', 'Pjg');
        $worksheet->setCellValue('L5', 'Qty PO');
        $worksheet->setCellValue('M5', 'Qty Terima');
        $worksheet->setCellValue('N5', 'Outstanding');
        $worksheet->setCellValue('O5', 'Satuan');
        $worksheet->setCellValue('P5', 'Berat');
        $worksheet->setCellValue('Q5', 'Harga');
        $worksheet->setCellValue('R5', 'Jumlah');
        $worksheet->setCellValue('S5', 'Discount');
        $worksheet->setCellValue('T5', 'DPP');
        $worksheet->setCellValue('U5', 'PPN');
        $worksheet->setCellValue('V5', 'PPH');
        $worksheet->setCellValue('W5', 'Total');
        $worksheet->setCellValue('X5', 'Tgl Dibutuhkan');
        $worksheet->setCellValue('Y5', 'Tgl Received');
        $worksheet->setCellValue('Z5', 'Catatan');
        $worksheet->setCellValue('AA5', 'Keterangan');
        $worksheet->setCellValue('AB5', 'User');

        $counter = 6;

        foreach ($purchaseDetailSummary->dataProvider->data as $header) {
            if ($header->is_service == 1) {
                foreach ($header->purchaseDetailServices as $service) {
                    $worksheet->setCellValue("A{$counter}", $header->date);
                    $worksheet->setCellValue("B{$counter}", $header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
                    $worksheet->setCellValue("E{$counter}", CHtml::value($header, 'supplier.company'));
                    $worksheet->setCellValue("F{$counter}", CHtml::value($header, 'importStatus'));
                    $worksheet->setCellValue("G{$counter}", CHtml::value($service, 'name'));
                    $worksheet->setCellValue("I{$counter}", CHtml::value($service, 'height_final'));
                    $worksheet->setCellValue("J{$counter}", CHtml::value($service, 'width_final'));
                    $worksheet->setCellValue("K{$counter}", CHtml::value($service, 'length_final'));
                    $worksheet->setCellValue("L{$counter}", CHtml::value($service, 'quantity'));
                    $worksheet->setCellValue("P{$counter}", CHtml::value($service, 'weight'));
                    $worksheet->setCellValue("Q{$counter}", CHtml::value($service, 'unit_price'));
                    $worksheet->setCellValue("R{$counter}", CHtml::value($service, 'totalService'));
                    $worksheet->setCellValue("S{$counter}", CHtml::value($service, 'reportDiscountItem'));
                    $worksheet->setCellValue("T{$counter}", CHtml::value($service, 'reportTotalAfterDiscountItem'));
                    $worksheet->setCellValue("U{$counter}", CHtml::value($service, 'reportTaxItem'));
                    $worksheet->setCellValue("V{$counter}", CHtml::value($service, 'totalServiceTax'));
                    $worksheet->setCellValue("W{$counter}", CHtml::value($service, 'reportTotalAfterTaxItem'));
                    $worksheet->setCellValue("X{$counter}", CHtml::value($header, 'estimate_receive_date'));
                    $worksheet->setCellValue("Z{$counter}", CHtml::value($header, 'note'));
                    $worksheet->setCellValue("AB{$counter}", CHtml::value($header,'admin.name'));

                    $counter++;
                }
            } else {
                foreach ($header->purchaseDetails as $detail) {
                    $worksheet->setCellValue("A{$counter}", CHtml::value($header, 'date'));
                    $worksheet->setCellValue("B{$counter}", $header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
                    $worksheet->setCellValue("E{$counter}", CHtml::value($header, 'supplier.company'));
                    $worksheet->setCellValue("F{$counter}", CHtml::value($header, 'importStatus'));
                    $worksheet->setCellValue("G{$counter}", CHtml::value($detail, 'product_name'));
                    $worksheet->setCellValue("H{$counter}", CHtml::value($detail, 'productCategory.name'));
                    $worksheet->setCellValue("I{$counter}", CHtml::value($detail, 'height'));
                    $worksheet->setCellValue("J{$counter}", CHtml::value($detail, 'width'));
                    $worksheet->setCellValue("K{$counter}", CHtml::value($detail, 'length'));
                    $worksheet->setCellValue("L{$counter}", CHtml::value($detail, 'quantity'));
                    $worksheet->setCellValue("M{$counter}", CHtml::value($detail, 'totalReceived'));
                    $worksheet->setCellValue("N{$counter}", CHtml::value($detail,'remainingQuantity'));
                    $worksheet->setCellValue("P{$counter}", CHtml::value($detail, 'weight'));
                    $worksheet->setCellValue("Q{$counter}", CHtml::value($detail, 'unit_price'));
                    $worksheet->setCellValue("R{$counter}", CHtml::value($detail, 'total'));
                    $worksheet->setCellValue("S{$counter}", CHtml::value($detail, 'reportDiscountItem'));
                    $worksheet->setCellValue("T{$counter}", CHtml::value($detail, 'reportTotalAfterDiscountItem'));
                    $worksheet->setCellValue("U{$counter}", CHtml::value($detail, 'reportTaxItem'));
                    $worksheet->setCellValue("V{$counter}", CHtml::value($detail, 'reportTaxService'));
                    $worksheet->setCellValue("W{$counter}", CHtml::value($detail, 'reportTotalAfterTaxItem'));
                    $worksheet->setCellValue("X{$counter}", CHtml::value($header, 'estimate_receive_date'));
                    $worksheet->setCellValue("Y{$counter}", $header->getReceiveDates());
                    $worksheet->setCellValue("Z{$counter}", CHtml::value($header, 'note'));
                    $worksheet->setCellValue("AB{$counter}", CHtml::value($header,'admin.name'));

                    $counter++;
                }
            }
        }

        $counter++;

        for ($col = 'A'; $col !== 'AZ'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        ob_end_clean();
        // We'll be outputting an excel file
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Laporan Pembelian Detail.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
