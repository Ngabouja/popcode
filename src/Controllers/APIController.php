<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use BcMath\Number;
use LanguageModel;
use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Models/LanguageModel.php';

final class APIController
{
    private LanguageModel $model;

    // Constructor
    public function __construct()
    {
        $this->model = new LanguageModel(Database::getConnection());
    }

    // Get Active Languages
    public function getActiveLanguages(): void
    {
        $languages = [];
        foreach ($this->model->getActiveLanguages() as $language) {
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
            $firstFound = $this->model->getLanguageById((int) $info);
        } else {
            $firstFound = $this->model->getLanguageByName($info);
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
            $this->model->createLanguage($info);
        } catch (PDOException $err) {
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        http_response_code(201);
        echo json_encode($info);
    }
}
