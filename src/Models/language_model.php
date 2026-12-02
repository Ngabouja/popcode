<?php

require_once '../Config/database.php';
require_once 'Language.php';

class LanguageModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getActiveLanguages() {
        $stmt = $this->pdo->prepare("SELECT * FROM languages WHERE is_active = ?");
        $stmt->execute([1]);
        $rows = $stmt->fetchAll();

        $languages = [];
        foreach ($rows as $row) {
            $languages[] = new Language(
                $row['id'],
                $row['name'],
                $row['display_name'],
                $row['description'],
                $row['logo'],
                $row['points'],
                $row['alternatives'],
                $row['is_active']
            );
        }
        return $languages;
    }

    public function getLanguageByName($name) {
        $stmt = $this->pdo->prepare("SELECT * FROM languages WHERE name = ?");
        $stmt->execute([$name]);
        $row = $stmt->fetch();

        if ($row) {
            return new Language(
                $row['id'],
                $row['name'],
                $row['display_name'],
                $row['description'],
                $row['logo'],
                $row['points'],
                $row['alternatives'],
                $row['is_active']
            );
        }
        return null;
    }

    public function createLanguage($languageData) {
        $sql = "INSERT INTO languages (name, display_name, description, logo, points, alternatives, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $languageData['name'],
            $languageData['displayName'],
            $languageData['description'],
            $languageData['logo'],
            $languageData['points'],
            $languageData['alternatives'] ?? null,
            1
        ]);
        return $this->pdo->lastInsertId();
    }

    public function updateLanguage($id, $languageData) {
        $sql = "UPDATE languages SET name = ?, display_name = ?, description = ?, logo = ?, points = ?, alternatives = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $languageData['name'],
            $languageData['displayName'],
            $languageData['description'],
            $languageData['logo'],
            $languageData['points'],
            $languageData['alternatives'] ?? null,
            $id
        ]);
        return $stmt->rowCount() > 0;
    }

    public function deleteLanguage($id) {
        $stmt = $this->pdo->prepare("DELETE FROM languages WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function toggleLanguageActive($id, $isActive) {
        $stmt = $this->pdo->prepare("UPDATE languages SET is_active = ? WHERE id = ?");
        $stmt->execute([$isActive, $id]);
        return $stmt->rowCount() > 0;
    }
}
?>