<?php
$local = require_once __DIR__ . '/db_local.php';

return [
    // TODO: В реальном проекте выносится в db_local.php
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=library_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
