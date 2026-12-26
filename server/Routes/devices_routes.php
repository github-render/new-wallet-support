<?php

use Server\Controllers\DevicesController;

$app->post('/api/devices', DevicesController::class . ':create')->add($user_logged_in);

$app->delete('/api/devices', DevicesController::class . ':delete')->add($user_logged_in);
