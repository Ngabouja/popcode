<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;

use UserModel;

use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Models/UserModel.php';

final class UserController
{
    private UserModel $model;

    // Constructor
    public function __construct()
    {
        $this->model = new UserModel(Database::getConnection());
    }

    // Create User
    public function createUser(): void
    {
        // get ingo
        $info = json_decode(file_get_contents('php://input'), true);

        // if stuff is missing, return with status 400
        if (
            !is_array($info)
            || !isset($info['username'], $info['password'])
            || !is_string($info['username'])
            || !is_string($info['password'])
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Username and Password are required']);
            return;
        }

        // trim username & store password in a var for convenience
        $username = trim($info['username']);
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

        // secure password or die
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%#*?&])[A-Za-z\d@$!%#*?&]{8,128}$/', $password)) {
            http_response_code(422);
            echo json_encode([
                'error' => 'Invalid password',
                'message' => 'Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character.'
            ]);
            return;
        }

        // put back the trimmed username in info
        $info['username'] = $username;

        // if it manages to create a user, good, else, it dies like createLanguage
        try {
            $this->model->createAccount($info);
        } catch (PDOException $err) {
            // apparently, getting 23000 means it's already taken
            if ($err->getCode() === '23000') {
                http_response_code(409);
                echo json_encode(['error' => 'Username already taken']);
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
            "message" => "Account with username \"" . $info["username"] . "\" was created successfully"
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
            || !isset($credentials['username'], $credentials['password'])
            || !is_string($credentials['username'])
            || !is_string($credentials['password'])
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Username and Password are required']);
            return;
        }

        // trim username & store password in a var for convenience
        $username = trim($credentials['username']);
        $password = $credentials['password'];

        // fetch the account
        $account = $this->model->getUserByName($username);

        // if the account isn't found, the password is wrong, or the requested accound UUID is the one of the Guest Account, send status 401
        if (!$account || $account->getUUID() === '00000000-0000-0000-0000-000000000000' || !password_verify($password, $account->getPasswordHash())) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        // generate a new session ID to replace the old one (prevents session hijacking or whatever)
        // and store the user's UUID in the session so the server remembers who's logged in for the session's lifetime
        session_regenerate_id(true);
        $_SESSION['user_id'] = $account->getUUID();

        // return the user's username & UUID
        echo json_encode([
            'id' => $account->getUUID(),
            'username' => $account->getUsername(),
        ]);
    }

    // Log out, gen the smallest code
    public function logout(): void
    {
        // destroy the current session, basically logging the user out, it's really not that complex
        session_destroy();
        http_response_code(204);
    }
}
