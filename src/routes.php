<?php

use App\Controller\Admin\AdminController;
use App\Controller\StaffController;
use App\Controller\Student\ProgrammeController;
use App\Controller\Student\RegisterController;
use App\Controller\Student\CourseController;
use App\Controller\Student\LogoutController;
use App\Controller\Student\LoginController;
use App\Controller\Student\StudentController;
use App\Controller\Student\programdetailsController;
use App\Controller\Student\ContactController;
use App\Middleware\AdminAuth;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

return function (App $app) {

    $app->get('/', function (Request $request, Response $response) {
        $html = file_get_contents(__DIR__ . '/templates/Student/homepage.php');
        $response->getBody()->write($html);
        return $response;
    });


    $app->get('/contact', [ContactController::class, 'showForm'])->setName('contact-form');
    $app->post('/contact', [ContactController::class, 'submit'])->setName('submit-contact');


    $app->map(['GET', 'POST'], '/login', [LoginController::class, 'login'])->setName('login');


    $app->group('/programmes', function (RouteCollectorProxy $group) {
        $group->get('', [ProgrammeController::class, 'showAllProgrammes'])->setName('programmes-list');
        $group->post('/search', [ProgrammeController::class, 'searchProgrammes']);
    });


    $app->group('/student', function (RouteCollectorProxy $group) {
        $group->get('/dashboard', [StudentController::class, 'student-dashboard'])->setName('student-dashboard');
    });


    $app->group('/program-details', function (RouteCollectorProxy $group) {
        $group->get('/{id}', [programdetailsController::class, 'show'])->setName('program-details');
    });

    $app->get('/registerinterest', [RegisterController::class, 'showForm'])->setName('register-form');
    $app->post('/registerinterest', [RegisterController::class, 'register'])->setName('register');

    $app->get('/logout', [LogoutController::class, 'logout'])->setName('logout');


    $app->post('/search-courses', [CourseController::class, 'searchCourses'])->setName('search-courses');

    $app->get('/admin/admin-login', [AdminController::class, 'loginPage'])->setName('admin-login');
    $app->post('/admin/admin-login', [AdminController::class, 'handleLogin']);


    $app->group('', function (RouteCollectorProxy $group) {
        $group->get('/dashboard', [AdminController::class, 'dashboard'])->setName('admin-dashboard');
    })->add(AdminAuth::class);

    $app->group('/staff', function (RouteCollectorProxy $group) {
        $group->get('/add', [StaffController::class, 'showAddForm'])->setName('add-staff');
        $group->post('/process-add', [StaffController::class, 'processAddStaff']);
        $group->get('/list', [StaffController::class, 'showStaffList'])->setName('staff-list');
    });

    $app->map(['GET', 'POST'], '/{routes:.+}', function (Request $request, Response $response) {
        $response->getBody()->write('Page not found');
        return $response->withStatus(404);
    });
};




