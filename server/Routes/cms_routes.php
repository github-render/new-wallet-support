<?php

use Server\Controllers\CmsController;

$app->get('/api/graph', CmsController::class . ':graph');

$app->get('/robots.txt', CmsController::class . ':robots');

$app->get('/404/{route}', CmsController::class . ':notFound');

$app->post('/api/contact', CmsController::class . ':sendEmail')->add($user_or_admin_logged_in);

$app->get('/cp[{path:.*}]', CmsController::class . ':renderAdmin');

$app->get('/user[{path:.*}]', CmsController::class . ':renderUser');

$app->post('/api/general-email', CmsController::class . ':generalEmail')->add($admin_logged_in);

$app->get('/[{path:.*}]', CmsController::class . ':renderGuest'); 
