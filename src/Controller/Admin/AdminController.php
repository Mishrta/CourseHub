<?php

namespace App\Controller\Admin;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Interfaces\RouteParserInterface;
use App\Model\AdminModel;


class AdminController
{
    protected RouteParserInterface $routeParser;
    protected AdminModel $adminModel;

    public function __construct(RouteParserInterface $routeParser, AdminModel $adminModel)
    {
        $this->routeParser = $routeParser;
        $this->adminModel = $adminModel;
    }


    public function loginPage(
        \Psr\Http\Message\ServerRequestInterface $request,
        \Psr\Http\Message\ResponseInterface $response
    ): \Psr\Http\Message\ResponseInterface {
        $html = file_get_contents(VIEW_PATH . '/../templates/admin/admin-login.html.twig');

        $response->getBody()->write($html);
        return $response;
    }

    public function handleLogin(Request $request, Response $response): Response
    {
        session_start();

        $data = $request->getParsedBody();
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        $admin = $this->adminModel->getAdminByUsername($username);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin'] = $admin['username'];
            $_SESSION['role'] = $admin['role'] ?? 'Admin';

            return $response
                ->withHeader('Location', $this->routeParser->urlFor('admin-dashboard'))
                ->withStatus(302);
        } else {
            $_SESSION['error_message'] = "Invalid username or password.";

            return $response
                ->withHeader('Location', $this->routeParser->urlFor('admin-login'))
                ->withStatus(302);
        }
    }




    public function dashboard(Request $request, Response $response): Response
    {
        $html = file_get_contents(__DIR__ . '/../templates/admin/admin-dashboard.php');

        $response->getBody()->write($html);
        return $response;
    }
}
