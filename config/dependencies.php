<?php

use App\Controller\Student\ProgrammeController;
use App\Controller\Student\RegisterController;
use App\Middleware\AdminAuth;
use Slim\Views\Twig;
use DI\Container;

$container = new Container();

// Admin middleware
$container->set(AdminAuth::class, function () {
    return new AdminAuth();
});

// PDO via separate db file
$container->set(PDO::class, function () {
    return require __DIR__ . '/db_connection.php';
});

// View renderer (Twig)
$container->set('view', function () {
    return Twig::create(VIEW_PATH, ['cache' => false]); // set 'cache' => true in prod
});

// Register the ProgrammeController with dependencies
$container->set(ProgrammeController::class, function ($c) {
    return new ProgrammeController(
        $c->get('view'),
        $c->get(PDO::class)
    );
});

$container->set(RegisterController::class, function ($c) {
    return new RegisterController(
        $c->get(PDO::class)
    );
});

return $container;
