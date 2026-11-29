<?php

class RequestItemController extends Controller {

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
		
        $requestItemHeader = Search::bind(new RequestItemHeader('search'), isset($_GET['RequestItemHeader']) ? $_GET['RequestItemHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $requestItem = new RequestItem($requestItemHeader->search());
        $requestItem->setupLoading();
        $requestItem->setupPaging($pageSize, $currentPage);
        $requestItem->setupSorting();
        $requestItem->setupFilter($startDate, $endDate);

        if (isset($_GET['SaveToExcel'])) {
            $this->saveToExcel($requestItem, $startDate, $endDate);
        }

        $this->render('summary', array(
            'requestItemHeader' => $requestItemHeader,
            'requestItem' => $requestItem,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function saveToExcel($requestItem, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Sinar Putra Metalindo');
        $documentProperties->setTitle('Permintaan Pembelian');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Permintaan Pembelian');

        $worksheet->mergeCells('A1:I1');
        $worksheet->mergeCells('A2:I2');
        $worksheet->mergeCells('A3:I3');
        
        $worksheet->getStyle('A1:I5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:I5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'PT. SINAR PUTRA METALINDO');
        $worksheet->setCellValue('A2', 'Form Permintaan Pembelian Barang Penunjang');
        $worksheet->setCellValue('A3', 'Tanggal : ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->getStyle("A5:I5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:I5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'NO');
        $worksheet->setCellValue('B5', 'Tanggal');
        $worksheet->setCellValue('C5', 'FPP #');
        $worksheet->setCellValue('D5', 'User');
        $worksheet->setCellValue('E5', 'Note');
        $worksheet->setCellValue('F5', 'Nama Barang');
        $worksheet->setCellValue('G5', 'Ukuran');
        $worksheet->setCellValue('H5', 'Quantity');
        $worksheet->setCellValue('I5', 'Satuan');
        
        $counter = 6;
        $runningNumber = 1;
        $totalQuantity = 0;

        foreach ($requestItem->dataProvider->data as $header) {
            foreach ($header->requestItemDetails as $detail){
                $quantity = CHtml::value($detail, 'quantity');
                
                $worksheet->setCellValue("A{$counter}", $runningNumber);
                $worksheet->setCellValue("B{$counter}", CHtml::value($header, 'transaction_date'));
                $worksheet->setCellValue("C{$counter}", $header->getCodeNumber(RequestItemHeader::CN_CONSTANT));
                $worksheet->setCellValue("D{$counter}", CHtml::value($header, 'admin.name'));
                $worksheet->setCellValue("E{$counter}", CHtml::value($header, 'note'));
                $worksheet->setCellValue("F{$counter}", CHtml::value($detail, 'item.name'));
                $worksheet->setCellValue("G{$counter}", CHtml::value($detail, 'item.description'));
                $worksheet->setCellValue("H{$counter}", $quantity);
                $worksheet->setCellValue("I{$counter}", CHtml::value($detail, 'item.unit.name'));
            
                $counter++;
                $runningNumber++;
                $totalQuantity += $quantity; 
            }
        }
        
        $worksheet->getStyle("A{$counter}:I{$counter}")->getFont()->setBold(true);
        $worksheet->getStyle("A{$counter}:I{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue("G{$counter}", 'TOTAL');
        $worksheet->setCellValue("H{$counter}", $totalQuantity);

        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="laporan_permintaan_pembelian_barang_penunjang.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}