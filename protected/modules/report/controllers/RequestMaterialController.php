<?php

class RequestMaterialController extends Controller {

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
		
        $requestMaterialHeader = Search::bind(new RequestMaterialHeader('search'), isset($_GET['RequestMaterialHeader']) ? $_GET['RequestMaterialHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $requestMaterial = new RequestMaterial($requestMaterialHeader->search());
        $requestMaterial->setupLoading();
        $requestMaterial->setupPaging($pageSize, $currentPage);
        $requestMaterial->setupSorting();
        $requestMaterial->setupFilter($startDate, $endDate);

        if (isset($_GET['SaveToExcel'])) {
            $this->saveToExcel($requestMaterial, $startDate, $endDate);
        }

        $this->render('summary', array(
            'requestMaterialHeader' => $requestMaterialHeader,
            'requestMaterial' => $requestMaterial,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function saveToExcel($requestMaterial, $startDate, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Sinar Putra Metalindo');
        $documentProperties->setTitle('Permintaan Pembelian Material');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Permintaan Pembelian Material');

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A2:L2');
        $worksheet->mergeCells('A3:L3');
        
        $worksheet->getStyle('A1:L5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:L5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'PT. SINAR PUTRA METALINDO');
        $worksheet->setCellValue('A2', 'Form Permintaan Pembelian Material');
        $worksheet->setCellValue('A3', 'Tanggal : ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->getStyle("A5:L5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:L5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'NO');
        $worksheet->setCellValue('B5', 'Tanggal');
        $worksheet->setCellValue('C5', 'FPP #');
        $worksheet->setCellValue('D5', 'User');
        $worksheet->setCellValue('E5', 'Note');
        $worksheet->setCellValue('F5', 'Nama Material');
        $worksheet->setCellValue('G5', 'Kategori');
        $worksheet->setCellValue('H5', 'Tbl/Dmtr');
        $worksheet->setCellValue('I5', 'Lbr/Dmtr');
        $worksheet->setCellValue('J5', 'Panjang');
        $worksheet->setCellValue('K5', 'Berat');
        $worksheet->setCellValue('L5', 'Quantity');
        
        $counter = 6;
        $runningNumber = 1;
        $totalQuantity = 0;

        foreach ($requestMaterial->dataProvider->data as $header) {
            foreach ($header->requestMaterialDetails as $detail){
                $quantity = CHtml::value($detail, 'quantity');
                
                $worksheet->setCellValue("A{$counter}", $runningNumber);
                $worksheet->setCellValue("B{$counter}", CHtml::value($header, 'transaction_date'));
                $worksheet->setCellValue("C{$counter}", $header->getCodeNumber(RequestMaterialHeader::CN_CONSTANT));
                $worksheet->setCellValue("D{$counter}", CHtml::value($header, 'admin.name'));
                $worksheet->setCellValue("E{$counter}", CHtml::value($header, 'note'));
                $worksheet->setCellValue("F{$counter}", CHtml::value($detail, 'material_name'));
                $worksheet->setCellValue("G{$counter}", CHtml::value($detail, 'productCategory.name'));
                $worksheet->setCellValue("H{$counter}", CHtml::value($detail, 'height'));
                $worksheet->setCellValue("I{$counter}", CHtml::value($detail, 'width'));
                $worksheet->setCellValue("J{$counter}", CHtml::value($detail, 'length'));
                $worksheet->setCellValue("K{$counter}", CHtml::value($detail, 'weight'));
                $worksheet->setCellValue("L{$counter}", $quantity);
            
                $counter++;
                $runningNumber++;
                $totalQuantity += $quantity; 
            }
        }
        
        $worksheet->getStyle("A{$counter}:L{$counter}")->getFont()->setBold(true);
        $worksheet->getStyle("A{$counter}:L{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue("K{$counter}", 'TOTAL');
        $worksheet->setCellValue("L{$counter}", $totalQuantity);

        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="laporan_permintaan_pembelian_material.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}