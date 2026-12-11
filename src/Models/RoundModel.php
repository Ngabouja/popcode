<?php

require_once 'Round.php';

final class RoundModel
{
    private PDO $pdo; // database thingy
    private UserModel $userModel; // user model thingy
    private LanguageModel $langModel; // user model thingy

    // Constructor
    public function __construct(PDO $pdo, UserModel $userModel, LanguageModel $langModel)
    {
        $this->pdo = $pdo;
        $this->userModel = $userModel;
        $this->langModel = $langModel;
    }


    // Register Round
    public function registerRound(array $roundData): array
    {
        // get the account (if no account was given or if it doesn't exist, start a new round as a guest)
        $userAccount = $this->userModel->getUserByUUID($roundData["userUUID"]) ?? $this->userModel->getUserByUUID("00000000-0000-0000-0000-000000000000");

        // check if the user isn't a guest (since guest gameplay can't get loaded again)
        if ($userAccount->getUUID() !== "00000000-0000-0000-0000-000000000000") {

            // check if an active round already exists
            $activeRound = $this->getLastActiveRound($userAccount->getUUID());

            if ($activeRound !== null) {
                return
                    [
                        "round" => $activeRound,
                        "new" => false
                    ];
            }
        }

        // get max errors config
        $maxErrors = $this->getConfig()["vies_max"] ?? 3;

        // Register the round in da database
        $sql = "INSERT INTO partie (uuid, id_utilisateur, points, nb_erreurs, nb_erreurs_max)
            VALUES (?, ?, 0, 0, ?)";
        $stmt = $this->pdo->prepare($sql);

        // Generate UUID (like the users)
        $UUID = $this->generateUUID();

        $stmt->execute([
            $UUID,
            $userAccount->getUUID(),
            $maxErrors
        ]);

        // Return da new Round
        return
            [
                "round" => new Round(
                    $UUID,
                    $userAccount,
                    0,
                    0,
                    $maxErrors,
                    null,
                    sizeof($this->langModel->getActiveLanguages())
                ),
                "new" => true
            ];
    }


    // Get Last Active Round
    private function getLastActiveRound(string $UserUUID): ?Round
    {
        // fetch the user's latest active round (if any, and limits to 1 in case there are somehow more)
        $stmt = $this->pdo->prepare(
            "SELECT * FROM partie WHERE id_utilisateur = ? AND won IS NULL ORDER BY date_debut DESC LIMIT 1"
        );
        $stmt->execute([$UserUUID]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // if no active round exists, return null so a new round can be created
        if (!$result) {
            return null;
        }

        // get the account
        $userAccount = $this->userModel->getUserByUUID($UserUUID);

        // return da existing Round
        return new Round(
            $result['uuid'],
            $userAccount,
            (int) $result['points'],
            (int) $result['nb_erreurs'],
            (int) $result['nb_erreurs_max'],
            $result['won'] === null ? null : (bool) $result['won'], // if it's null, it returns null, else, it returns true or false
            sizeof($this->langModel->getActiveLanguages())
        );
    }

    // Get Round by UUID
    public function getRoundByUUID(string|null $UUID)
    {
        // if no UUID is provided, directly return null
        if ($UUID === null) return null;

        // Search for any round with selected UUID
        $stmt = $this->pdo->prepare("SELECT * FROM partie WHERE uuid = ?");
        $stmt->execute([$UUID]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            // get the round's user
            $userAccount = $this->userModel->getUserByUUID($row["id_utilisateur"]);

            // return da fetched Round
            return new Round(
                $row['uuid'],
                $userAccount,
                (int) $row['points'],
                (int) $row['nb_erreurs'],
                (int) $row['nb_erreurs_max'],
                $row['won'] === null ? null : (bool) $row['won'], // if it's null, it returns null, else, it returns true or false
                sizeof($this->langModel->getActiveLanguages())
            );
        }
        return null;
    }

    // Update Round
    public function updateRound(Round $round): void
    {
        // Get all of the Round Data as an array
        $data = $round->getRoundData();

        // Update the round in da database
        $sql = "UPDATE partie SET points = ?, nb_erreurs = ?, won = ? WHERE uuid = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['points'],
            $data['errors'],
            $data['won'],
            $data['uuid']
        ]);

        return;
    }

    // Check Found Language
    public function checkFoundLanguage(Round $round, Language $lang): bool
    {
        if ($lang === null || $round === null) return false;

        // Get all of the Round & Language Data as an array
        $roundData = $round->getRoundData();
        $langData = $lang->getLanguageData();

        // Get their IDs
        $roundID = $roundData["uuid"];
        $langID = $langData["id"];

        // check found languages
        $stmt = $this->pdo->prepare("SELECT * FROM date_trouves WHERE id_langage = ? AND id_partie = ?");
        $stmt->execute([
            $langID,
            $roundID
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    // Update Found Language
    public function updateFoundLanguage(Round $round, Language $lang): void
    {
        if ($this->checkFoundLanguage($round, $lang)) return;

        // Get all of the Round & Language Data as an array
        $roundData = $round->getRoundData();
        $langData = $lang->getLanguageData();

        $roundID = $roundData["uuid"];
        $langID = $langData["id"];

        // Add it to found languages
        $sql = "INSERT INTO date_trouves (id_langage, id_partie) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $langID,
            $roundID
        ]);

        return;
    }

    // Get Config
    private function getConfig(): array
    {
        $stmt = $this->pdo->prepare("SELECT nom, valeur FROM config");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $config = [];

        foreach ($result as $row) {
            $config[$row['nom']] = json_decode($row['valeur'], true);
        }

        // return config list
        return $config;
    }

    // UUID Generator (took it somewhere, I lowk can't write my own UUID generator)
    private function generateUUID(): string
    {
        $data = random_bytes(16);

        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
