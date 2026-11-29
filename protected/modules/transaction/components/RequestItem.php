<?php

class RequestItem extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $requestItemHeader = RequestItemHeader::model()->find(array(
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
            'order' => 'cn_year DESC, cn_month DESC, cn_ordinal DESC',
        ));

        if ($requestItemHeader !== null) {
            $this->header->setCodeNumber($requestItemHeader->cn_ordinal, $requestItemHeader->cn_month, $requestItemHeader->cn_year);
        }

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $item = Item::model()->findByPk($id);

        if ($item !== null) {
            $detail = new RequestItemDetail();
            $detail->item_id = $item->id;
            $this->details[] = $detail;
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && IdempotentManager::build()->save() && $this->flush();

            if ($valid) {
                $dbTransaction->commit();
            } else {
                $dbTransaction->rollback();
            }
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function validate() {
        $valid = $this->header->validate();

        if (!$valid) {
            $this->header->addError('error', 'Header Error');
        } else {
            $valid = $this->validateDetailsCount() && $valid;
            if (!$valid) {
                $this->header->addError('error', 'Validate Details Count Error');
            } else {
                //validate details
                if (count($this->details) > 0) {
                    foreach ($this->details as $detail) {
                        $fields = array('quantity', 'unit_price');
                        $valid = $detail->validate($fields) && $valid;
                    }
                } else {
                    $valid = false;
                }
            }
        }

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;

        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function flush() {
        //save header
        $valid = $this->header->save(false);

        //save details
        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0) {
                continue;
            }

            if ($detail->isNewRecord){
                $detail->request_item_header_id = $this->header->id;
            }
            
            $valid = $detail->save(false) && $valid;
        }

        $this->header->images = CUploadedFile::getInstances($this->header, 'images');
        foreach ($this->header->images as $file) {
            $contentImage = new RequestItemImage();
            $contentImage->request_item_header_id = $this->header->id;
            $contentImage->is_inactive = 0;
            $contentImage->extension = $file->extensionName;
            $contentImage->filename = $file->name;
            $valid = $contentImage->save(false) && $valid;

            $originalPath = dirname(Yii::app()->request->scriptFile) . '/images/requestItem/' . $contentImage->fullFilename;
            $file->saveAs($originalPath);
        }
        
        return $valid;
    }
    
    public function getTotalQuantity() {
        $total = 0; 
        
        foreach ($this->details as $detail) {
            $total += $detail->quantity;
        }
        
        return $total;
    }
}