<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use LanguageModel;

require_once __DIR__ . '/../Models/LanguageModel.php';

final class APIController
{
    private LanguageModel $model;

    public function __construct()
    {
        $this->model = new LanguageModel(Database::getConnection());
    }

    public function getActiveLanguages(): void
    {
        $languages = [];
        foreach ($this->model->getActiveLanguages() as $language) {
            $languages[] = $language->getLanguageData();
        }

        header('Content-Type: application/json');
        echo json_encode($languages);
    }
}
