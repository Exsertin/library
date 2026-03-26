<?php
namespace app\console\components;

class Migration extends \yii\db\Migration
{
    protected $tableOptions = null;

    public function init()
    {
        parent::init();
        if (in_array($this->db->driverName, ['mysql', 'mariadb'])) {
            $this->tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
    }
}
