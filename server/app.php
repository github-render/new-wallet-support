<?php

use Slim\Factory\AppFactory;

$app = AppFactory::create();

$app->addBodyParsingMiddleware();

use Slim\Psr7\Response;

$container = $app->getContainer();

$user_logged_in = new Server\Routes\Middlewares\UserLoggedIn();

$admin_logged_in = new Server\Routes\Middlewares\AdminLoggedIn();

$user_or_admin_logged_in = new Server\Routes\Middlewares\UserOrAdminLoggedIn();

$customErrorHandler = function ($request, $e, $d, $logErrors, $logErrorDetails, $logger = null) use ($app) {
    $errorDetails = [$e->getFile(), $e->getLine(), $e->getCode(), $e->getMessage(), $e->getTraceAsString()];

    $payload = ["errors" => $errorDetails, "data" => [], "message" => ""];

    $response = new Response();

    $response->getBody()->write(json_encode($payload));

    return $response->withHeader("Content-Type", "application/json");
};

$errorMiddleware = $app->addErrorMiddleware(true, true, true);

$errorMiddleware->setDefaultErrorHandler($customErrorHandler);

$app->add(new Server\Routes\Middlewares\Blocked());

$app->add(function ($request, $handler) {
    $path = $request->getUri()->getPath();

    if (db_available() || !str_starts_with($path, "/api/")) {
        return $handler->handle($request);
    }

    $response = new Response();

    $response->getBody()->write(json_encode([
        "status" => "503",
        "message" => "The database is not connected",
        "errors" => ["The database is not connected"],
        "data" => [],
    ]));

    return $response->withHeader("Content-Type", "application/json")->withStatus(503);
});

if (db_available()) {
    require_once "block.php";
}

require_once "Routes/blocks_routes.php";
require_once "Routes/settings_routes.php";
require_once "Routes/admins_auth_routes.php";

require_once "Routes/cms_routes.php";
