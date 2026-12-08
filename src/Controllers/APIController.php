<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use LanguageModel;
use UserModel;
use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Models/LanguageModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

final class APIController
{
    private LanguageModel $languageModel;
    private UserModel $userModel;

    // Constructor
    public function __construct()
    {
        $this->languageModel = new LanguageModel(Database::getConnection());
        $this->userModel = new UserModel(Database::getConnection());
    }

    // -- Languages --

    // Get Active Languages
    public function getActiveLanguages(): void
    {
        $languages = [];
        foreach ($this->languageModel->getActiveLanguages() as $language) {
            $languages[] = $language->getLanguageData();
        }

        echo json_encode($languages);
    }

    // Get Language By Info
    public function getLanguageByInfo(string $info): void
    {
        if (!$info) {
            http_response_code(400);
            echo json_encode(['error' => 'A valid ID is required']);
            return;
        }

        if (ctype_digit($info)) {
            $firstFound = $this->languageModel->getLanguageById((int) $info);
        } else {
            $firstFound = $this->languageModel->getLanguageByName($info);
        }

        if (!$firstFound) {
            http_response_code(404);
            echo json_encode(['error' => 'Language not found']);
            return;
        }

        echo json_encode($firstFound->getLanguageData());
    }

    // Create Language
    public function createLanguage(): void
    {
        $provided = $_SERVER['HTTP_UUID'] ?? '';
        $expected = "0"; // to update once an actual admin system exists.

        if ($expected === '' || !($expected === $provided)) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized Access']);
            return;
        }

        $info = $_POST;

        if (!is_array($info)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON body']);
            return;
        }

        $filename = bin2hex(random_bytes(32)) . '.png';

        $path = __DIR__ . '/../../storage/images/';

        if (!is_dir($path)) {
            throw new RuntimeException("you forgot to make the directory boiii (must be popcode/storage/images)");
        }

        if (!move_uploaded_file($_FILES['logo']['tmp_name'], $path . $filename)) {
            http_response_code(500);
            echo json_encode(['error' => 'Could not save logo']);
            return;
        }

        $info['logo'] = $filename;

        try {
            $this->languageModel->createLanguage($info);
        } catch (PDOException $err) {
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        http_response_code(201);
        echo json_encode($info);
    }

    // -- Users --

    public function createUser(): void
    {
        $info = json_decode(file_get_contents('php://input'), true);

        if (!is_array($info)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON body']);
            return;
        }

        $username = trim($info['username']);
        $password = trim($info["password"]);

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
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%#*?&])[A-Za-z\d@$!%#*?&]{8,}$/', $password)) {
            http_response_code(422);
            echo json_encode([
                'error' => 'Invalid password',
                'message' => 'Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character.'
            ]);
            return;
        }

        $info['username'] = $username;
        $info['password'] = $password;

        try {
            $this->userModel->createAccount($info);
        } catch (PDOException $err) {
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        http_response_code(201);
        echo json_encode([
            "message" => "Account with username \"" . $info["username"] . "\" was created successfully"
        ]);
    }

    // Authentificate user
    public function authUser(): void
    {
        $credentials = json_decode(file_get_contents('php://input'), true);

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

        $username = trim($credentials['username']);
        $password = $credentials['password'];

        $account = $this->userModel->getUserByName($username);

        if (!$account || !password_verify($password, $account->getPasswordHash())) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $account->getUUID();

        echo json_encode([
            'id' => $account->getUUID(),
            'username' => $account->getUsername(),
        ]);
    }

    // Log out, gen the smallest code
    public function logout(): void
    {
        session_destroy();
        http_response_code(204);
    }
}
