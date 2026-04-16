<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users}}`.
 */
class m260416_081435_create_users_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'fullname' => $this->string(255)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'email' => $this->string(255)->notNull()->unique(),
            'role' => $this->string(20)->defaultValue('client'),
            'auth_key' => $this->string(32),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

         $this->insert('{{%users}}', [
            'username' => 'FotoAdmin',
            'password_hash' => Yii::$app->security->generatePasswordHash('FotoAdmin123'),
            'fullname' => 'Администратор',
            'phone' => '+7(999)999-99-99',
            'email' => 'admin@fotostudio.ru',
            'role' => 'admin',
            'auth_key' => Yii::$app->security->generateRandomString(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
