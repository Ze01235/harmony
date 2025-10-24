<?php

namespace app\controllers;
use app\models\LoginForm;
use app\models\RegisterForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

class MainController extends Controller
{
    public function actionIndex(){
        return $this->render('index');
    }

    public function actionMenu(){
        return $this->render('menu');
    }

    public function actionMeetings(){
        return $this->render('meetings');
    }

    public function actionBasket(){
        return $this->render('basket');
    }

    public function actionAbout(){
        return $this->render('about');
    }


}