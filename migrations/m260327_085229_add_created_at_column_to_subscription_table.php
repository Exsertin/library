<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%subscription}}`.
 */
class m260327_085229_add_created_at_column_to_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%subscription}}', 'created_at', $this->integer()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%subscription}}', 'created_at');
    }
}
