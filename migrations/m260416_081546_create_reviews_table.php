<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%reviews}}`.
 */
class m260416_081546_create_reviews_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
     {
        $this->createTable('{{%reviews}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'booking_id' => $this->integer(),
            'rating' => $this->tinyInteger(1)->notNull(),
            'comment' => $this->text(),
            'is_approved' => $this->boolean()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk_reviews_user', '{{%reviews}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
        $this->addForeignKey('fk_reviews_booking', '{{%reviews}}', 'booking_id', '{{%bookings}}', 'id', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%reviews}}');
    }
}
