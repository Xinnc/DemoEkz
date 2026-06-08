<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "request".
 *
 * @property int $id
 * @property int $user_id
 * @property string $course
 * @property string $start_date
 * @property string $start_time
 * @property string $payment
 * @property int $status_id
 *
 * @property Review[] $reviews
 * @property Status $status
 * @property User $user
 */
class Request extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const PAYMENT_CASH = 'Наличными';
    const PAYMENT_PHONE = 'Перевод на номер телефона';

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
            [['course', 'start_date', 'start_time', 'payment'], 'required'],

            [['payment'], 'string'],
            [['course'], 'string', 'max' => 255],
            [['start_date', 'start_time'], 'string', 'max' => 25],
            ['payment', 'in', 'range' => array_keys(self::optsPayment())],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => Status::class, 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            ['status_id', 'default', 'value' => 1],
            [['user_id'], 'default', 'value' => Yii::$app->user->id],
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
            'course' => 'Наименование курса',
            'start_date' => 'Дата начала',
            'start_time' => 'Время начала',
            'payment' => 'Способ оплаты',
            'status_id' => 'Статус',
        ];
    }

    /**
     * Gets query for [[Reviews]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReviews()
    {
        return $this->hasMany(Review::class, ['request_id' => 'id']);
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


    /**
     * column payment ENUM value labels
     * @return string[]
     */
    public static function optsPayment()
    {
        return [
            self::PAYMENT_CASH => 'Наличными',
            self::PAYMENT_PHONE => 'Перевод на номер телефона',
        ];
    }

    /**
     * @return string
     */
    public function displayPayment()
    {
        return self::optsPayment()[$this->payment];
    }

    /**
     * @return bool
     */
    public function isPaymentCash()
    {
        return $this->payment === self::PAYMENT_CASH;
    }

    public function setPaymentToCash()
    {
        $this->payment = self::PAYMENT_CASH;
    }

    /**
     * @return bool
     */
    public function isPaymentPhone()
    {
        return $this->payment === self::PAYMENT_PHONE;
    }

    public function setPaymentToPhone()
    {
        $this->payment = self::PAYMENT_PHONE;
    }
}
