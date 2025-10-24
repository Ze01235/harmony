<?php

namespace app\controllers;

use app\models\Category;
use app\models\Product;
use Yii;
use yii\data\Pagination;
use yii\web\Controller;

class MenuController extends Controller
{
    public function actionMenu()
    {
        if (Yii::$app->request->get('search')) {
            $search = Yii::$app->request->get('search');
            $products = Product::find()->where(['like', 'title', $search])->all();
        } else {
            $products = Product::find()->limit(4)->all();
        }

        $category = Category::find()->all();
        $hot = Product::find()->where(['category_id' => 1])->limit(4)->all();
        $cold = Product::find()->where(['category_id' => 2])->limit(4)->all();

        $context = [
            'products' => $products,
            'cold' => $cold,
            'hot' => $hot,
            'category' => $category
        ];

        return $this->render('menu', $context);
    }

    public function actionProduct($id)
    {
        $product = Product::findOne($id);
        $context = [
            'product' => $product
        ];
        return $this->render('product', $context);
    }

    public function actionAll()
    {
        $query = Product::find();

        $pagination = new Pagination([
            'defaultPageSize' => 12,
            'totalCount' => $query->count(),
        ]);

        $products = $query->orderBy('title ASC')
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $context = [
            'products' => $products,
            'pagination' => $pagination,
        ];
        return $this->render('all', $context);
    }

    public function actionHot()
    {
        $query = Product::find()->where(['category_id' => 1]);

        $pagination = new Pagination([
            'defaultPageSize' => 12,
            'totalCount' => $query->count(),
        ]);

        $products = $query->orderBy('title ASC')
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $context = [
            'products' => $products,
            'pagination' => $pagination,
        ];
        return $this->render('hot', $context);
    }

    public function actionCold()
    {
        $query = Product::find()->where(['category_id' => 2]);

        $pagination = new Pagination([
            'defaultPageSize' => 12,
            'totalCount' => $query->count(),
        ]);

        $products = $query->orderBy('title ASC')
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $context = [
            'products' => $products,
            'pagination' => $pagination,
        ];
        return $this->render('cold', $context);
    }
}