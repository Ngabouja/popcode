<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use BcMath\Number;
use LanguageModel;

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

        header('Content-Type: application/json');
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

        header('Content-Type: application/json');
        echo json_encode($firstFound->getLanguageData());
    }
}
