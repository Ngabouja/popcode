<?php

require_once 'Round.php';

class RoundModel
{
    private PDO $pdo; // database thingy
    private UserModel $userModel; // user model thingy

    // Constructor
    public function __construct(PDO $pdo, UserModel $userModel)
    {
        $this->pdo = $pdo;
        $this->userModel = $userModel;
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
                    null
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
            $result['won'] === null ? null : (bool) $result['won'] // if it's null, it returns null, else, it returns true or false
        );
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
