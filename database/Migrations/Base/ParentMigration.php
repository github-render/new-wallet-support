<?php

namespace Database\Migrations\Base;


use Phinx\Migration\AbstractMigration;

class ParentMigration extends AbstractMigration
{
    protected $schema;

    protected static $capsule;

    public function init()
    {
        if (self::$capsule === null) {
            self::$capsule = new \Illuminate\Database\Capsule\Manager();
            self::$capsule->addConnection([
                "strict" => false,
                "driver" => "mysql",
                "port" => $_ENV["DEV_DB_PORT"],
                "host" => $_ENV["DEV_DB_HOST"],
                "database" => $_ENV["DEV_DB_NAME"],
                "username" => $_ENV["DEV_DB_USER"],
                "password" => $_ENV["DEV_DB_PASS"],
                "charset" => "utf8mb4",
                "collation" => "utf8mb4_unicode_ci",
            ]);
            self::$capsule->setAsGlobal();
            self::$capsule->bootEloquent();
        }

        $this->schema = self::$capsule->schema();
    }
}
