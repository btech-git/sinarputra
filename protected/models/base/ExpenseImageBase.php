<?php

/**
 * @property integer $id
 * @property string $extension
 * @property string $filename
 * @property integer $expense_header_id
 * @property integer $is_inactive
 *
 * @property ExpenseHeader $expenseHeader
 */
class ExpenseImageBase extends ActiveRecord {

    public function tableName() {
        return 'tblsp_expense_image';
    }

    public function rules() {
        return array(
            array('extension, filename, expense_header_id', 'required'),
            array('expense_header_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('extension', 'length', 'max' => 5),
            array('filename', 'length', 'max' => 100),
            // The following rule is used by search().
            array('id, extension, filename, expense_header_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'expenseHeader' => array(self::BELONGS_TO, 'ExpenseHeader', 'expense_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'extension' => 'Extension',
            'filename' => 'Filename',
            'expense_header_id' => 'Expense Header',
            'is_inactive' => 'Is Inactive',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.extension', $this->extension, true);
        $criteria->compare('t.filename', $this->filename, true);
        $criteria->compare('t.expense_header_id', $this->expense_header_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}