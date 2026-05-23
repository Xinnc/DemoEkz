<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "request".
 *
 * @property int $id
 * @property int $user_id
 * @property string $auto_num
 * @property string $description
 * @property int $status_id
 * @property string $rejected
 *
 * @property Status $status
 * @property User $user
 */
class Request extends \yii\db\ActiveRecord
{

    public $image_file;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'request';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['auto_num', 'description'], 'required'],
            [['user_id', 'status_id'], 'integer'],
            ['user_id', 'default', 'value' => Yii::$app->user->identity->id],
            ['status_id', 'default', 'value' => 1],
            [['description', 'rejected'], 'string'],
            [['auto_num'], 'string', 'max' => 10],
            [['image_file'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 2],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => Status::class, 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'auto_num' => 'Номер автомобиля',
            'description' => 'Описание нарушения',
            'status_id' => 'Статус',
            'rejected' => 'Причина отказа',
        ];
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(Status::class, ['id' => 'status_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->image_file = UploadedFile::getInstance($this, 'image_file');
            if ($this->image_file) {
                $fileName = uniqid() . '.' . $this->image_file->extension;
                $this->image_file->saveAs('uploads/' . $fileName);
                $this->image = '/uploads/' . $fileName;
            }
            return true;
        }
        return false;
    }

}
