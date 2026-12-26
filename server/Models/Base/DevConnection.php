<?php

namespace Server\Models\Base;

use Illuminate\Events\Dispatcher;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Capsule\Manager;

class DevConnection
{
    public $capsule;

    public function __construct()
    {

        $port = $_ENV["DEV_DB_PORT"] ?? "3306";

        $password = $_ENV["DEV_DB_PASS"] ?? "";

        $username = $_ENV["DEV_DB_USER"] ?? "";

        $database = $_ENV["DEV_DB_NAME"] ?? "";

        $warm_database = [
            'strict' => false,
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => $port,
            'password' => $password,
            'options' => [\PDO::ATTR_TIMEOUT => 2],
        ];

        $cold_database = [
            'strict' => false,
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => $port,
            'password' => $password,
            'options' => [\PDO::ATTR_TIMEOUT => 2],
        ];

        $admin_database = [
            'strict' => false,
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => $port,
            'password' => $password,
            'options' => [\PDO::ATTR_TIMEOUT => 2],
        ];

        $warm_database['username'] = $username;
        $warm_database['database'] = $database;

        $cold_database['username'] = $username;
        $cold_database['database'] = $database . "_cold";

        $admin_database['username'] = $username;
        $admin_database['database'] = $database . "_admin";

        $capsule = new Manager;
        
        $capsule->addConnection($warm_database);
        
        $capsule->addConnection($cold_database, "cold_database");
        
        $capsule->addConnection($admin_database, "admin_database");

        $capsule->setEventDispatcher(new Dispatcher);
        
        $capsule->setAsGlobal();

        $capsule->bootEloquent();


        Paginator::currentPathResolver(function () {
            return strtok($_SERVER['REQUEST_URI'] ?? "", '?') ?? '/';
        });

        Paginator::currentPageResolver(function () {
            return $_GET['page'] ?? 1;
        });

        $this->capsule = $capsule;
    }
}