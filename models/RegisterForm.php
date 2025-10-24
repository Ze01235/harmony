<?php

namespace app\models;
use Yii;
use yii\base\Model;

class RegisterForm extends Model
{
    public $email;
    public $password;
    public $first_name;
    public $last_name;
    public $phone;
    public $password_repeat;

    public function rules()
    {
        return [
            [['email', 'password', 'first_name', 'last_name', 'phone'], 'required', 'message' => 'Поле не может быть пустым'],
            [['first_name', 'last_name'], 'match', 'pattern' => '/^[а-яёА-ЯЁ\s\-]+$/u', 'message' => 'Используйте только кириллицу'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => '\app\models\User', 'message' => 'Данный email уже используется в системе'],
            ['phone', 'unique', 'targetClass' => '\app\models\User', 'message' => 'Данный номер телефона уже используется в системе'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
            ['password', 'string', 'min' => 6, 'tooShort' => 'Пароль должен содержать более 6 символов'],
        ];
    }

    public function attributeLabels(){
        return [
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'email' => 'Email',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль'
        ];
    }

    public function register()
    {
        if (!$this->validate()) {
            return false;
        }
        $user = new User();
        $user->email = $this->email;
        $user->password = Yii::$app->security->generatePasswordHash($this->password);
        $user->first_name = $this->first_name;
        $user->last_name = $this->last_name;
        $user->phone = $this->phone;
        $user->save();
        return true;
    }
}