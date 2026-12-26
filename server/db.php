<?php

require_once __DIR__ . "/env.php";

use Illuminate\Database\Capsule\Manager;
use Server\Models\Base\Connection;
use Server\Models\Base\DevConnection;

$available = false;

try {
    $local = str_starts_with($_SERVER["HTTP_HOST"] ?? "", "localhost");

    $dev_configured = ($_ENV["DEV_DB_NAME"] ?? "") !== "";

    if (db_env() == "development" || ($local && $dev_configured)) {
        new DevConnection();
    } else {
        new Connection();
    }

    Manager::connection()->getPdo();

    $available = true;
} catch (Throwable $e) {
    error_log("database unavailable: " . $e->getMessage());
}

db_set_available($available);
