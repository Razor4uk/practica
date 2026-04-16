<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%services}}`.
 */
class m260416_081506_create_services_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
     {
        $this->createTable('{{%services}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'category' => $this->string(50)->notNull(), // rent, photoshoot, retouch, photobook
            'description' => $this->text(),
            'duration' => $this->string(50),
            'price' => $this->integer()->notNull(),
            'hall_type' => $this->string(20), // small, big
            'is_active' => $this->boolean()->defaultValue(1),
            'sort_order' => $this->integer()->defaultValue(0),
        ]);

        // Добавление услуг
        $services = [
            ['Аренда малого зала (25 мин)', 'rent', 'Уютный зал в стиле минимализм', '25 минут', 1200, 'small', 1],
            ['Аренда малого зала (55 мин)', 'rent', 'Уютный зал в стиле минимализм', '55 минут', 2000, 'small', 2],
            ['Аренда малого зала (2 часа)', 'rent', 'Уютный зал в стиле минимализм', '2 часа', 4000, 'small', 3],
            ['Аренда малого зала (3 часа)', 'rent', 'Уютный зал в стиле минимализм', '3 часа', 6000, 'small', 4],
            ['Аренда большого зала (25 мин)', 'rent', 'Просторный зал в стиле лофт', '25 минут', 1500, 'big', 5],
            ['Аренда большого зала (55 мин)', 'rent', 'Просторный зал в стиле лофт', '55 минут', 2500, 'big', 6],
            ['Аренда большого зала (2 часа)', 'rent', 'Просторный зал в стиле лофт', '2 часа', 5000, 'big', 7],
            ['Аренда большого зала (3 часа)', 'rent', 'Просторный зал в стиле лофт', '3 часа', 7500, 'big', 8],
            ['Фотосессия (малый зал, 25 мин)', 'photoshoot', 'Профессиональная фотосессия', '25 минут', 6000, 'small', 9],
            ['Фотосессия (малый зал, 55 мин)', 'photoshoot', 'Профессиональная фотосессия', '55 минут', 10000, 'small', 10],
            ['Фотосессия (большой зал, 25 мин)', 'photoshoot', 'Профессиональная фотосессия', '25 минут', 6000, 'big', 11],
            ['Фотосессия (большой зал, 55 мин)', 'photoshoot', 'Профессиональная фотосессия', '55 минут', 10000, 'big', 12],
            ['Ретушь фотографий', 'retouch', 'Профессиональная обработка', 'от 1 дня', 5000, null, 13],
            ['Фотокнига', 'photobook', 'Дизайнерская фотокнига', 'от 3 дней', 3000, null, 14],
        ];

        foreach ($services as $service) {
            $this->insert('{{%services}}', [
                'name' => $service[0],
                'category' => $service[1],
                'description' => $service[2],
                'duration' => $service[3],
                'price' => $service[4],
                'hall_type' => $service[5],
                'sort_order' => $service[6],
            ]);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%services}}');
    }
}
