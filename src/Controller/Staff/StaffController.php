<?php

namespace App\Controller;

use Slim\Psr7\Request;
use Slim\Psr7\Response;
use App\Model\StaffModel;

class StaffController
{
    private $view;

    public function __construct($view)
    {
        $this->view = $view;
    }

    // Show the form to add a new staff member
    public function showAddForm(Request $request, Response $response, $args)
    {
        // Only allow administrators to access the form
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrator') {
            return $response->withRedirect('/login');
        }

        // Render the add staff form
        return $this->view->render($response, 'add_staff_form.php');
    }

    // Process the form to add a new staff member
    public function processAddStaff(Request $request, Response $response, $args)
    {
        // Get POST data from the form
        $name = htmlspecialchars($request->getParsedBody()['name']);
        $email = htmlspecialchars($request->getParsedBody()['email']);
        $password = $request->getParsedBody()['password'];
        $confirmPassword = $request->getParsedBody()['confirm_password'];

        // Validate passwords match
        if ($password !== $confirmPassword) {
            $_SESSION['error_message'] = 'Passwords do not match!';
            return $response->withRedirect('/add-staff');
        }

        // Hash the password for storage
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Use the StaffModel to add the staff member
        $staffModel = new StaffModel();
        $addSuccess = $staffModel->addNewStaff($name, $email, $hashedPassword);

        // Redirect based on success or failure
        if ($addSuccess) {
            $_SESSION['success_message'] = 'Staff member added successfully!';
            return $response->withRedirect('/staff-list');
        } else {
            $_SESSION['error_message'] = 'There was an error adding the staff member.';
            return $response->withRedirect('/add-staff');
        }
    }
}
