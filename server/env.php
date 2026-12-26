<?php

const FEATURE_DEFAULTS = [
    "NODE_TRADING" => "yes",
    "NODE_MINING" => "yes",
    "NODE_HOLDING" => "yes",
    "NODE_STAKING" => "yes",
];

function node_env(string $key, string $default = "no"): string
{
    if (isset($_ENV[$key]) && $_ENV[$key] !== "") {
        return (string) $_ENV[$key];
    }

    if (isset($_SERVER[$key]) && $_SERVER[$key] !== "") {
        return (string) $_SERVER[$key];
    }

    $value = getenv($key);

    if ($value !== false && $value !== "") {
        return (string) $value;
    }

    if (array_key_exists($key, FEATURE_DEFAULTS)) {
        return FEATURE_DEFAULTS[$key];
    }

    return $default;
}

function db_env(): string
{
    $value = node_env("DB_ENV", "");

    return $value !== "" ? $value : node_env("NODE_ENV", "production");
}

function db_set_available(bool $available): void
{
    $GLOBALS["db_available"] = $available;
}

function db_available(): bool
{
    return (bool) ($GLOBALS["db_available"] ?? false);
}
