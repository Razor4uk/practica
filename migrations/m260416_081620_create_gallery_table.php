<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%gallery}}`.
 */
class m260416_081620_create_gallery_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
     {
        $this->createTable('{{%gallery}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255),
            'image' => $this->string(255)->notNull(),
            'category' => $this->string(50)->notNull(), // portrait, family, wedding, kids
            'style' => $this->string(50),
            'hall_type' => $this->string(20),
            'sort_order' => $this->integer()->defaultValue(0),
            'is_active' => $this->boolean()->defaultValue(1),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%gallery}}');
    }
}
