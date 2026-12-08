<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;

use LanguageModel;
use UserModel;
use RoundModel;

use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Models/LanguageModel.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/RoundModel.php';

final class APIController
{
    private LanguageModel $languageModel;
    private UserModel $userModel;
    private RoundModel $roundModel;

    // Constructor
    public function __construct()
    {
        $this->languageModel = new LanguageModel(Database::getConnection());
        $this->userModel = new UserModel(Database::getConnection());
        $this->roundModel = new RoundModel(Database::getConnection(), $this->userModel);
    }

    // -- Languages --

    // Get Active Languages
    public function getActiveLanguages(): void
    {
        $languages = [];
        foreach ($this->languageModel->getActiveLanguages() as $language) {
            $languages[] = $language->getLanguageData();
        }

        // return language list
        echo json_encode($languages);
    }

    // Get Language By Info
    public function getLanguageByInfo(string $info): void
    {
        // if there's no id or name, return status 400 (idk how you would even manage to do that)
        if (!$info) {
            http_response_code(400);
            echo json_encode(['error' => 'A valid ID is required']);
            return;
        }

        // is info is an int, fetch by id, else, fetch by name
        if (ctype_digit($info)) {
            $firstFound = $this->languageModel->getLanguageById((int) $info);
        } else {
            $firstFound = $this->languageModel->getLanguageByName($info);
        }

        // if nothing is found, send 404 status
        if (!$firstFound) {
            http_response_code(404);
            echo json_encode(['error' => 'Language not found']);
            return;
        }

        // return first found
        echo json_encode($firstFound->getLanguageData());
    }

    // Create Language
    public function createLanguage(): void
    {
        // max file size in MB (turns out you have to use define to declare constants inside a function)
        define('MAX_FILE_SIZE', 2);

        $provided = $_SERVER['HTTP_UUID'] ?? '';
        $expected = "0"; // to update once an actual admin system exists.

        // if it doesn't match or if the placeholder UUID doesn't exist, send status 401
        if ($expected === '' || !($expected === $provided)) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized Access']);
            return;
        }

        // the data has to be obtained from a FormData so the image can be sent and stored
        $info = $_POST;

        // get the uploaded logo, and if there's none (or the upload failed), send status 400
        $file = $_FILES['logo'] ?? null;

        if ($file === null || $file['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['error' => 'A logo image is required']);
            return;
        }

        // if the image is bigger than the max file size, send status 413
        if ($file['size'] > 1_048_576 * MAX_FILE_SIZE) {
            http_response_code(413);
            echo json_encode(['error' => 'Logo must be under 2 MB']);
            return;
        }

        // check what the file really is by reading its content, not the name the client gave it
        // (to check if it really is a picture and not a random file renamed with .png or anything at the end)

        // then get the file extension (stays null if it's not one of the 3 allowed types)
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extension = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$mime] ?? null;

        // if it's not a png, jpg or webp, send status 422
        if ($extension === null) {
            http_response_code(422);
            echo json_encode(['error' => 'Logo must be a PNG, JPEG or WebP image']);
            return;
        }

        // make it so the file name is a random 32 bytes hex value so it doesn't override anything
        // and add the correct extension
        $filename = bin2hex(random_bytes(32)) . '.' . $extension;

        // storage path
        $path = __DIR__ . '/../../storage/images/';

        // if it doesn't exist, crash cuz I gen am too lazy to make it create the directories
        if (!is_dir($path)) {
            throw new RuntimeException("you forgot to make the directory boiii (must be popcode/storage/images)");
        }

        // move the image to the image storage folder, and if it fails, send status 500
        if (!move_uploaded_file($file['tmp_name'], $path . $filename)) {
            http_response_code(500);
            echo json_encode(['error' => 'Could not save logo']);
            return;
        }

        // apply randomised hex filename to the picture
        $info['logo'] = $filename;

        // if it manages to create a language, good, else, it dies and deletes the image (I'm so good at error handling /j)
        try {
            $this->languageModel->createLanguage($info);
        } catch (PDOException $err) {
            unlink($path . $filename);
            error_log($err->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        // return info
        http_response_code(201);
        echo json_encode($info);
    }

    // -- Users --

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
            $this->userModel->createAccount($info);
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
        $account = $this->userModel->getUserByName($username);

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

    // -- Rounds --

    // Create new round
    public function registerRound(): void
    {
        // get user UUID header (if any)
        $userUUID = $_SERVER['HTTP_UUID'] ?? null;

        // if a UUID was provided, check if the account actually exists
        if ($userUUID !== null && !$this->userModel->getUserByUUID($userUUID)) {
            http_response_code(404);
            echo json_encode(['error' => 'Invalid UUID']);
            return;
        }

        // register the round (automatically uses the global guest account if the UUID is null)
        try {
            $result = $this->roundModel->registerRound([
                'userUUID' => $userUUID
            ]);
        } catch (PDOException $err) {
            error_log($err->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        $roundData = $result["round"]->getRoundData();
        $userInfo = $roundData["user"]["uuid"] === "00000000-0000-0000-0000-000000000000" ? "a Guest." : "User \"" . $roundData["user"]["name"] . "\".";

        // return the new round
        http_response_code(201);
        echo json_encode([
            "message" => $result["new"] ? "Created round with UUID " . $roundData["uuid"] . " as " . $userInfo : "Continued round with UUID " . $roundData["uuid"] . " as " . $userInfo,
            "data" => $roundData
        ]);
    }
}
