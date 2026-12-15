<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;

use LanguageModel;
use AdminModel;

use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Models/LanguageModel.php';
require_once __DIR__ . '/../Models/AdminModel.php';

final class LanguageController
{
    private LanguageModel $model;
    private AdminModel $adminModel;

    // Constructor
    public function __construct()
    {
        $this->model = new LanguageModel(Database::getConnection());
        $this->adminModel = new AdminModel(Database::getConnection());
    }

    // Get Active Languages
    public function getActiveLanguages(): void
    {
        $languages = [];
        foreach ($this->model->getActiveLanguages() as $language) {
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
            $firstFound = $this->model->getLanguageById((int) $info);
        } else {
            $firstFound = $this->model->getLanguageByName($info);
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

        $account = $this->adminModel->getUserByUUID($_SERVER['HTTP_UUID']);

        // if it doesn't match or if the placeholder UUID doesn't exist, send status 401
        if ($_SERVER['HTTP_UUID'] === '' || $account === null) {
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
            $this->model->createLanguage($info);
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
}
