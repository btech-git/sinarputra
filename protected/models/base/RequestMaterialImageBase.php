<?php

/**
 * @property integer $id
 * @property string $extension
 * @property string $filename
 * @property integer $request_material_header_id
 * @property integer $is_inactive
 *
 * @property RequestMaterialHeader $requestMaterialHeader
 */
class RequestMaterialImageBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_request_material_image';
    }

    public function rules() {
        return array(
            array('extension, filename, request_material_header_id', 'required'),
            array('request_material_header_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('extension', 'length', 'max' => 5),
            array('filename', 'length', 'max' => 60),
            // The following rule is used by search().
            array('id, extension, filename, request_material_header_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'requestMaterialHeader' => array(self::BELONGS_TO, 'RequestMaterialHeader', 'request_material_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'extension' => 'Extension',
            'filename' => 'Filename',
            'request_material_header_id' => 'Request Material Header',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.extension', $this->extension, true);
        $criteria->compare('t.filename', $this->filename, true);
        $criteria->compare('t.request_material_header_id', $this->request_material_header_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

}
