<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%bookings}}`.
 */
class m260416_081526_create_bookings_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%bookings}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'service_id' => $this->integer()->notNull(),
            'hall_type' => $this->string(20),
            'time_slot' => $this->string(20),
            'photoshoot_type' => $this->string(50),
            'booking_date' => $this->date()->notNull(),
            'booking_time' => $this->time()->notNull(),
            'persons_count' => $this->integer()->defaultValue(1),
            'wishes' => $this->text(),
            'payment_method' => $this->string(50)->notNull(),
            'status' => $this->string(20)->defaultValue('new'), // new, accepted, completed, cancelled
            'client_name' => $this->string(255)->notNull(),
            'client_phone' => $this->string(20)->notNull(),
            'client_email' => $this->string(255)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk_bookings_user', '{{%bookings}}', 'user_id', '{{%users}}', 'id', 'SET NULL');
        $this->addForeignKey('fk_bookings_service', '{{%bookings}}', 'service_id', '{{%services}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%bookings}}');
    }
}
