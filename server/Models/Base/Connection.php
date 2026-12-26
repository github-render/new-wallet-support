<?php

namespace Server\Models\Base;

use Illuminate\Events\Dispatcher;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Capsule\Manager;

class Connection
{
    public $capsule;

    public function __construct()
    {
        $warm_database = [
            "strict" => false,
            "driver" => "mysql",
            "host" => $_ENV["DB_HOST"] ?? "127.0.0.1",
            "password" => $_ENV["DB_PASS"] ?? "",
            "charset" => "utf8mb4",
            "collation" => "utf8mb4_unicode_ci",
            "options" => [\PDO::ATTR_TIMEOUT => 2],
        ];

        $warm_database["username"] = $_ENV["DB_USER"] ?? "";
        $warm_database["database"] = $_ENV["DB_NAME"] ?? "";

        $capsule = new Manager();

        $capsule->addConnection($warm_database);

        $capsule->setEventDispatcher(new Dispatcher());

        $capsule->setAsGlobal();

        $capsule->bootEloquent();

        Paginator::currentPathResolver(function () {
            return strtok($_SERVER["REQUEST_URI"] ?? "", "?") ?? "/";
        });

        Paginator::currentPageResolver(function () {
            return $_GET["page"] ?? 1;
        });

        $this->capsule = $capsule;
    }
}
