<?php
namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class LogoutController {
    public function logout(Request $request, Response $response): Response {
        session_start();
        session_unset();
        session_destroy();

        // Redirect to login
        return $response->withHeader('Location', '/login')->withStatus(302);
    }
}
