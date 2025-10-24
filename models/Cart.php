<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cart".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int $created_at
 * @property int $updated_at
 * @property int $status
 * @property string|null $address
 * @property string|null $payment_method
 *
 * @property User $user
 * @property CartItem[] $cartItems
 */
class Cart extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 1;
    const STATUS_COMPLETED = 0;

    public static function tableName()
    {
        return 'cart';
    }

    public function rules()
    {
        return [
            [['user_id', 'created_at', 'updated_at', 'status'], 'integer'],
            [['created_at', 'updated_at'], 'required'],
            [['address', 'payment_method'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'created_at' => 'Создан',
            'updated_at' => 'Изменен',
            'status' => 'Статус',
            'address' => 'Адрес',
            'payment_method' => 'Способ оплаты',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getCartItems()
    {
        return $this->hasMany(CartItem::class, ['cart_id' => 'id']);
    }

    public function getTotalPrice()
    {
        $total = 0;
        foreach ($this->cartItems as $item) {
            $total += $item->price * $item->quantity;
        }
        return $total;
    }

    public static function getCurrentCart()
    {
        $userId = Yii::$app->user->id;
        $cart = self::find()->where(['user_id' => $userId, 'status' => self::STATUS_ACTIVE])->one();

        if (!$cart) {
            $cart = new self();
            $cart->user_id = $userId;
            $cart->created_at = time();
            $cart->updated_at = time();
            $cart->status = self::STATUS_ACTIVE;
            $cart->save();
        }

        return $cart;
    }
}