<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;

use AdminModel;

use PDOException;

require_once __DIR__ . '/../Models/AdminModel.php';

final class AdminController extends UserController
{
    private AdminModel $model;

    // Constructor
    public function __construct()
    {
        $this->model = new AdminModel(Database::getConnection());
    }

    // Create User
    public function createUser(): void
    {
        // get ingo
        $info = json_decode(file_get_contents('php://input'), true);

        // if stuff is missing, return with status 400
        if (
            !is_array($info)
            || !isset($info['username'], $info['password'], $info['email'])
            || !is_string($info['username'])
            || !is_string($info['password'])
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Username and Password are required']);
            return;
        }

        // trim username & email, & store password in a var for convenience
        $username = trim($info['username']);
        $email = trim($info['email']);
        $password = $info["password"];

        // Validate username
        if (!preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $username)) {
            http_response_code(422);
            echo json_encode([
                'error' => 'Invalid username',
                'message' => 'Username must be 3-20 characters long and contain only letters, numbers, underscores and hyphens.'
            ]);
            return;
        }

        // Validate email
        if (!preg_match('/^((?!\.)[\w\-_.]*[^.])(@\w+)(\.\w+(\.\w+)?[^.\W])$/gm', $email)) {
            http_response_code(422);
            echo json_encode([
                'error' => 'Invalid e-mail',
                'message' => '...'
            ]);
            return;
        }

        // secure password or die
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%#*?&])[A-Za-z\d@$!%#*?&]{8,128}$/', $password)) {
            http_response_code(422);
            echo json_encode([
                'error' => 'Invalid password',
                'message' => 'Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character.'
            ]);
            return;
        }

        // put back the trimmed username & email in info
        $info['username'] = $username;
        $info['email'] = $email;

        // if it manages to create a user, good, else, it dies like createLanguage
        try {
            $this->model->createAccount($info);
        } catch (PDOException $err) {
            // apparently, getting 23000 means it's already taken
            if ($err->getCode() === '23000') {
                http_response_code(409);
                echo json_encode(['error' => 'Username already taken or E-Mail already in use']);
                return;
            }

            error_log($err->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        // return message cuz I can't really return much non-sensible info
        http_response_code(201);
        echo json_encode([
            "message" => "Admin with username \"" . $info["username"] . "\" was created successfully"
        ]);
    }

    // Authentificate user
    public function authUser(): void
    {
        // get info
        $credentials = json_decode(file_get_contents('php://input'), true);

        // if stuff is missing, return with status 400
        if (
            !is_array($credentials)
            || !isset($credentials['email'], $credentials['password'])
            || !is_string($credentials['email'])
            || !is_string($credentials['password'])
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'E-Mail and Password are required']);
            return;
        }

        // trim email & store password in a var for convenience
        $email = trim($credentials['email']);
        $password = $credentials['password'];

        // fetch the account
        $account = $this->model->getUserByEmail($email);

        // if the account isn't found, the password is wrong, or the requested accound UUID is the one of the Guest Account, send status 401
        if (!$account || !password_verify($password, $account->getPasswordHash())) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        // generate a new session ID to replace the old one (prevents session hijacking or whatever)
        // and store the user's UUID in the session so the server remembers who's logged in for the session's lifetime
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $account->getUUID();

        // return the user's username & UUID
        echo json_encode([
            'id' => $account->getUUID(),
            'username' => $account->getUsername(),
        ]);
    }
}
