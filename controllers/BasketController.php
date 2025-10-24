<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Cart;
use app\models\Product;
use app\models\CartItem;

class BasketController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        $cart = Cart::getCurrentCart();

        if (Yii::$app->request->isPost && Yii::$app->request->post('updateQuantity')) {
            $items = Yii::$app->request->post('CartItem', []);
            foreach ($items as $id => $quantity) {
                $cartItem = CartItem::findOne($id);
                if ($cartItem && $cartItem->cart_id == $cart->id) {
                    if ($quantity > 0) {
                        $cartItem->quantity = $quantity;
                        $cartItem->save();
                    } else {
                        $cartItem->delete();
                    }
                }
            }
            return $this->refresh();
        }

        return $this->render('index', [
            'cart' => $cart,
        ]);
    }

    public function actionAdd($productId)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        $product = Product::findOne($productId);
        if (!$product) {
            throw new \yii\web\NotFoundHttpException('Товар не найден');
        }

        $cart = Cart::getCurrentCart();

        $cartItem = CartItem::find()->where([
            'cart_id' => $cart->id,
            'product_id' => $product->id
        ])->one();

        if ($cartItem) {
            $cartItem->quantity++;
        } else {
            $cartItem = new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->product_id = $product->id;
            $cartItem->quantity = 1;
            $cartItem->price = $product->price;
        }
        $cartItem->save();
        return $this->redirect(['index']);
    }

    public function actionRemove($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        $cartItem = CartItem::findOne($id);
        if ($cartItem && $cartItem->cart->user_id == Yii::$app->user->id) {
            $cartItem->delete();
        }

        return $this->redirect(['index']);
    }

    public function actionUpdateAddress()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        $cart = Cart::getCurrentCart();
        if (Yii::$app->request->isPost) {
            $cart->address = Yii::$app->request->post('Cart')['address'];
            $cart->save();
        }
        return $this->redirect(['index']);
    }

    public function actionUpdatePayment()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        $cart = Cart::getCurrentCart();
        if (Yii::$app->request->isPost) {
            $cart->payment_method = Yii::$app->request->post('Cart')['payment_method'];
            $cart->save();
        }
        return $this->redirect(['index']);
    }

    public function actionCheckout()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        $cart = Cart::getCurrentCart();
        if (count($cart->cartItems) > 0) {
            $cart->status = Cart::STATUS_COMPLETED;
            $cart->save();

            Yii::$app->session->setFlash('success', 'Заказ успешно оформлен!');
        } else {
            Yii::$app->session->setFlash('error', 'Корзина пуста!');
        }

        return $this->redirect(['index']);
    }

    public function actionChangeQuantity()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/login');
        }
        if (!Yii::$app->request->isPost || !Yii::$app->request->validateCsrfToken()) {
            throw new \yii\web\BadRequestHttpException('Неверный запрос');
        }

        Yii::debug([
            'post' => Yii::$app->request->post(),
            'user' => Yii::$app->user->id,
        ], 'cart');

        $cart = Cart::getCurrentCart();
        $id = Yii::$app->request->post('id');
        $action = Yii::$app->request->post('action');


        if (empty($id) || empty($action)) {
            throw new \yii\web\BadRequestHttpException('Неверные параметры запроса');
        }

        $cartItem = CartItem::findOne([
            'id' => $id,
            'cart_id' => $cart->id
        ]);

        if (!$cartItem) {
            throw new \yii\web\NotFoundHttpException('Элемент корзины не найден');
        }

        if ($action === 'increase') {
            $cartItem->quantity++;
        } elseif ($action === 'decrease') {
            if ($cartItem->quantity > 1) {
                $cartItem->quantity--;
            } else {
                $cartItem->delete();
                return $this->redirect(['index']);
            }
        } else {
            throw new \yii\web\BadRequestHttpException('Неизвестное действие');
        }

        if (!$cartItem->save()) {
            Yii::error('Ошибка сохранения элемента корзины: ' . print_r($cartItem->errors, true));
            Yii::$app->session->setFlash('error', 'Ошибка обновления количества');
        }

        return $this->redirect(['index']);
    }
}