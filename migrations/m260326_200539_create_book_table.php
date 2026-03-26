<?php

use app\console\components\Migration;

/**
 * Handles the creation of table `{{%book}}`.
 */
class m260326_200539_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year' => $this->integer(4)->notNull(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(32)->notNull()->unique(),
            'image' => $this->string()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $this->tableOptions);

        $this->createIndex('idx-book-year', '{{%book}}', 'year');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-book-year', '{{%book}}');
        $this->dropTable('{{%book}}');
    }
}
