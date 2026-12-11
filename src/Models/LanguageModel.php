<?php

require_once 'Language.php';

final class LanguageModel
{
    private PDO $pdo; // database thingy

    // Constructor
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Get Active Languages (self-explanatory)
    public function getActiveLanguages(): array
    {
        // Get da active languages from the PHPMyAdmin
        $stmt = $this->pdo->prepare("SELECT * FROM langage WHERE actif = TRUE");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return an array of all the Languages
        $languages = [];
        foreach ($rows as $row) {
            $languages[] = new Language(
                $row['id'],
                $row['nom'],
                $row['libelle'],
                $row['description'],
                $row['logo'],
                $row['points'],
                $this->getAlternatives($row['id']),
                $row['actif']
            );
        }
        return $languages;
    }

    // Get Language By ID - Allows you to find a language using its ID
    public function getLanguageById(int $id): ?Language
    {
        // Search for any language with selected ID
        $stmt = $this->pdo->prepare("SELECT * FROM langage WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            return new Language(
                $row['id'],
                $row['nom'],
                $row['libelle'],
                $row['description'],
                $row['logo'],
                $row['points'],
                $this->getAlternatives($row['id']),
                $row['actif']
            );
        }
        return null;
    }

    // Get Language By Name - Allows you to find a language using its name (will return the first result)
    public function getLanguageByName(string $name): ?Language
    {
        // if no name is provided, directly return null
        if ($name === null) return null;

        // Search for any language with selected Name
        $stmt = $this->pdo->prepare("SELECT * FROM langage WHERE nom = ?");
        $stmt->execute([$name]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, return the first one (atleast there won't be a duplicate issue lol)
        if ($row) {
            return new Language(
                $row['id'],
                $row['nom'],
                $row['libelle'],
                $row['description'],
                $row['logo'],
                $row['points'],
                $this->getAlternatives($row['id']),
                $row['actif']
            );
        } else {
            // Search for altenatives for the name
            $stmt = $this->pdo->prepare("SELECT * FROM alternative WHERE valeur = ?");
            $stmt->execute([$name]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                return $this->getLanguageById($row["id_langage"]);
            }
        }
        return null;
    }

    // Create Language (self-explanatory)
    public function createLanguage(array $languageData): Language
    {
        // Create the language in da database
        $sql = "INSERT INTO langage (nom, libelle, description, logo, actif) VALUES (?, ?, ?, ?, TRUE)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $languageData['name'],
            $languageData['displayName'],
            $languageData['description'],
            $languageData['logo']
        ]);

        // Get the ID of da new created language
        $id = $this->pdo->lastInsertId();

        // Save its alternatives (if any)
        $alternatives = $languageData['alternatives'] ?? [];
        $this->updateAlternatives($id, $alternatives);

        // Return da new Language
        return new Language(
            $id,
            $languageData['name'],
            $languageData['displayName'],
            $languageData['description'],
            $languageData['logo'],
            0,
            $alternatives,
            true
        );
    }

    // Update Language (self-explanatory)
    public function updateLanguage(Language $language): void
    {
        // Get all the data of the language as an array
        $data = $language->getLanguageData();

        // Update the language in da database (actif needs the (int) thingy because false can't be sent as is apparently)
        $sql = "UPDATE langage SET nom = ?, libelle = ?, description = ?, logo = ?, points = ?, actif = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['displayName'],
            $data['description'],
            $data['logo'],
            $data['points'],
            (int) $data['isActive'],
            $data['id']
        ]);

        // Update its alternatives too
        $this->updateAlternatives($data['id'], $data['alternatives']);
    }

    // Delete Language (self-explanatory)
    public function deleteLanguage(int $id): bool
    {
        // Delete the language in da database (self-explanatory)
        $stmt = $this->pdo->prepare("DELETE FROM langage WHERE id = ?");
        $stmt->execute([$id]);

        // Returns true if something was deleted, else it'll return false
        return $stmt->rowCount() > 0;
    }

    // Get Alternatives - Returns a language alternate valid responses
    private function getAlternatives(int $languageId): array
    {
        // Get every alternative of da language
        $stmt = $this->pdo->prepare("SELECT valeur FROM alternative WHERE id_langage = ?");
        $stmt->execute([$languageId]);

        // Put them all in an array
        $alternatives = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $alternatives[] = $row['valeur'];
        }
        return $alternatives;
    }

    // Update Alternatives - Allows you to update those alternate valid responses
    private function updateAlternatives(int $languageId, array $alternatives): void
    {
        // Remove all da old alternatives of this language
        $stmt = $this->pdo->prepare("DELETE FROM alternative WHERE id_langage = ?");
        $stmt->execute([$languageId]);

        // Add da current ones back
        foreach ($alternatives as $alternative) {
            $stmt = $this->pdo->prepare("INSERT INTO alternative (valeur, id_langage) VALUES (?, ?)");
            $stmt->execute([$alternative, $languageId]);
        }
    }
}
