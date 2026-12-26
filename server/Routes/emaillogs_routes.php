<?php

use Server\Controllers\EmaillogsController;

$app->get("/api/emaillogs", EmaillogsController::class . ":list");
