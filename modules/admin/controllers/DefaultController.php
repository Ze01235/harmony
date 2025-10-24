<?php

namespace app\modules\admin\controllers;

use yii\web\Controller;

/**
 * Default controller for the `admin` module
 */
class DefaultController extends Controller
{
    public $layout = 'main.php';
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionProducts(){
        return $this->render('products');
    }

    public function actionCategory(){
        return $this->render('category');
    }

    public function actionOrders(){
        return $this->render('orders');
    }
}
