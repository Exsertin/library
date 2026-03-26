<?php

use app\console\components\Migration;

/**
 * Handles the creation of table `{{%subscription}}`.
 */
class m260326_203656_create_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),
        ], $this->tableOptions);

        $this->addForeignKey('fk-sub-author', '{{%subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-sub-author', '{{%subscription}}');
        $this->dropTable('{{%subscription}}');
    }
}
