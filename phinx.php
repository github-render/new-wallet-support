<?php
 
require_once("vendor/autoload.php");

require_once("server/env.php");

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__, ['.env', '.env.local'], false);
$dotenv->load();

return [
    'paths' => [
        'seeds' => 'database/Seeds',
        'migrations' => 'database/Migrations',
    ],
    'environments' => [
        'warm' => [
            'name' => $_ENV["DEV_DB_NAME"],
            'user' => $_ENV["DEV_DB_USER"],
            'pass' => $_ENV["DEV_DB_PASS"],
            'port' => $_ENV["DEV_DB_PORT"],
            'host' => $_ENV['DEV_DB_HOST'],
            'adapter' => 'mysql',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ]
    ],
    'migration_base_class' => 'Database\Migrations\Base\ParentMigration',
    'templates' => ['file' => 'database/Migrations/template.txt'],

];