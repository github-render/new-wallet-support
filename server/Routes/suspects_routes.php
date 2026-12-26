<?php

use Server\Controllers\SuspectsController;

$app->get("/api/suspects", SuspectsController::class . ":list");
