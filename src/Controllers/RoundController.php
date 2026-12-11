<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;

use UserModel;
use RoundModel;
use LanguageModel;

use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/RoundModel.php';
require_once __DIR__ . '/../Models/LanguageModel.php';

final class RoundController
{
    private UserModel $userModel;
    private RoundModel $model;
    private LanguageModel $languageModel;

    // Constructor
    public function __construct()
    {
        $this->userModel = new UserModel(Database::getConnection());
        $this->languageModel = new LanguageModel(Database::getConnection());
        $this->model = new RoundModel(Database::getConnection(), $this->userModel, $this->languageModel);
    }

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
            $result = $this->model->registerRound([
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

    public function checkLanguageValidity(): void
    {
        // get info
        $info = json_decode(file_get_contents('php://input'), true);

        if (!isset($info["uuid"]) && !isset($info["input"])) {
            http_response_code(400);
            echo json_encode(['error' => 'Round UUID & User Input are Required']);
            return;
        }

        // get round UUID & user input
        $roundUUID = $_SERVER['HTTP_ROUND_UUID'] ?? null;;
        $userInput = $info["input"];

        try {
            $round = $this->model->getRoundByUUID($roundUUID);
        } catch (PDOException $err) {
            error_log($err->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error']);
            return;
        }

        if ($round === null) {
            http_response_code(404);
            echo json_encode(['error' => 'Round Not Found']);
            return;
        }

        $fetchedLang = $this->languageModel->getLanguageByName(strtolower($userInput));
        $isActive = false;

        $activeLanguages = $this->languageModel->getActiveLanguages();

        if ($fetchedLang) {
            for ($i = 0; $i < sizeof($activeLanguages); $i++) {
                if ($fetchedLang->getLanguageData()["name"] == $activeLanguages[$i]->getLanguageData()["name"]) {
                    $isActive = true;
                    break;
                }
                for ($j = 0; $j < sizeof($fetchedLang->getLanguageData()["alternatives"]); $j++) {
                    for ($k = 0; $k < sizeof($activeLanguages[$i]->getLanguageData()["alternatives"]); $k++) {
                        if ($fetchedLang->getLanguageData()["alternatives"][$j] == $activeLanguages[$i]->getLanguageData()["alternatives"][$k]) {
                            $isActive = true;
                            break;
                        }
                    }
                }
            }
        }

        $isFound = $this->model->checkFoundLanguage($round, $fetchedLang);

        if ($fetchedLang === null || !$isActive) {
            $round->updateErrors("add", 1);
        } else {
            if (!$isFound) {
                $round->updatePoints("add", 1);
                $this->model->updateFoundLanguage($round, $fetchedLang);
            }
        }

        $round->checkVictory();
        $this->model->updateRound($round);

        // return the round
        http_response_code(200);
        echo json_encode([
            "data" => [
                "round" => $round->getRoundData(),
                "language" => $isActive && !$isFound ? $fetchedLang->getLanguageData() ?? null : null
            ]
        ]);
    }
}
