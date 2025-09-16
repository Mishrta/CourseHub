<?php

declare(strict_types=1);

use Slim\Factory\AppFactory;
use DI\Container;
use Slim\Interfaces\RouteParserInterface;

require __DIR__ . '/../vendor/autoload.php';

define('VIEW_PATH', dirname(__DIR__) . '/src/templates/');



$container = require __DIR__ . '/../config/dependencies.php';
AppFactory::setContainer($container);



$app = AppFactory::create();


$app->setBasePath('/CourseHub/public');


$container->set(RouteParserInterface::class, function () use ($app) {
    return $app->getRouteCollector()->getRouteParser();
});


(require __DIR__ . '/../src/Middleware/admin.php')($app);


$registerRoutes = require __DIR__ . '/../src/routes.php';
if (is_callable($registerRoutes)) {
    $registerRoutes($app);
} else {
    throw new \RuntimeException("Expected a callable from routes.php, got " . gettype($registerRoutes));
}


$app->run();



















