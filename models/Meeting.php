<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "meeting".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $date
 * @property string $time
 * @property string $image
 */
class Meeting extends \yii\db\ActiveRecord
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'meeting';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description', 'date', 'time', 'image'], 'required', 'message' => 'Поле не может быть пустым'],
            [['date', 'time'], 'safe'],
            [['title', 'description', 'image'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 2],
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $filePath = 'images/meetings/' . uniqid() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($filePath);
            $this->image = $filePath;
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Название'),
            'description' => Yii::t('app', 'Описание'),
            'date' => Yii::t('app', 'Дата'),
            'time' => Yii::t('app', 'Время'),
            'image' => Yii::t('app', 'Изображение'),
            'imageFile' => Yii::t('app', 'Изображение'),
        ];
    }
}
