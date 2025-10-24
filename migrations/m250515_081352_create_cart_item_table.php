<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%cart_item}}`.
 */
class m250515_081352_create_cart_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%cart_item}}', [
            'id' => $this->primaryKey(),
            'cart_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'price' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey(
            'fk-cart_item-cart_id',
            'cart_item',
            'cart_id',
            'cart',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-cart_item-product_id',
            'cart_item',
            'product_id',
            'product',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%cart_item}}');
    }
}
