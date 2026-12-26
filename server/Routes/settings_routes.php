<?php

use Server\Controllers\SettingsController;

$app->get('/api/settings', SettingsController::class . ':list');

$app->patch('/api/settings/api', SettingsController::class . ':api');

$app->patch('/api/settings', SettingsController::class . ':update')->add($admin_logged_in);

$app->patch('/api/settings/menu', SettingsController::class . ':menu')->add($admin_logged_in);

$app->patch('/api/settings/homepage', SettingsController::class . ':homepage')->add($admin_logged_in);

$app->patch('/api/settings/tradeable', SettingsController::class . ':tradeable')->add($admin_logged_in);

$app->patch('/api/settings/currencies', SettingsController::class . ':currencies')->add($admin_logged_in);

$app->patch('/api/settings/registration', SettingsController::class . ':registration')->add($admin_logged_in);

$app->patch('/api/settings/withdrawal-methods', SettingsController::class . ':withdrawalMethods')->add($admin_logged_in);
