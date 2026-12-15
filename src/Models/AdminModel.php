<?php

require_once 'Admin.php';
require_once 'UserModel.php';

final class AdminModel extends UserModel
{
    // Create Account
    public function createAccount(array $accountDetails)
    {
        // Create the user in da database
        $sql = "INSERT INTO administrateur (uuid, pseudo, mot_de_passe, email) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        // Generate UUID & hash the password
        $UUID = $this->generateUUID();
        $passwordHash = password_hash($accountDetails["password"], PASSWORD_ARGON2ID);

        $stmt->execute([
            $UUID,
            $accountDetails["username"],
            $passwordHash,
            $accountDetails["email"]
        ]);

        // Return da new User
        return new Admin(
            $UUID,
            $accountDetails["username"],
            $passwordHash,
            $accountDetails["email"],
            $this->getAdminLogs($UUID)
        );
    }

    // Get Admin Log
    private function getAdminLogs(string $UUID): array
    {
        // Get user's logs
        $stmt = $this->pdo->prepare("SELECT * FROM log WHERE id_utilisateur = ?");
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $logs;
    }

    // Create Log
    public function createLog(string $UUID, string $action): void
    {
        // Create the log in da database
        $sql = "INSERT INTO log (id_administrateur, action) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            $UUID,
            $action
        ]);

        return;
    }

    // Get User by UUID
    public function getUserByUUID(string|null $UUID)
    {
        // if no UUID is provided, directly return null
        if ($UUID === null) return null;

        // Search for any user with selected UUID
        $stmt = $this->pdo->prepare("SELECT * FROM administrateur WHERE uuid = ?");
        $stmt->execute([$UUID]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            return new Admin(
                $row['uuid'],
                $row['pseudo'],
                $row['mot_de_passe'],
                $row["email"],
                $this->getAdminLogs($row['uuid'])
            );
        }
        return null;
    }

    public function getUserByName(string $Name)
    {
        // Search for any user with selected Username
        $stmt = $this->pdo->prepare("SELECT * FROM administrateur WHERE pseudo = ?");
        $stmt->execute([$Name]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            return new Admin(
                $row['uuid'],
                $row['pseudo'],
                $row['mot_de_passe'],
                $row["email"],
                $this->getAdminLogs($row['uuid'])
            );
        }
        return null;
    }

    public function getUserByEmail(string $Email)
    {
        // Search for any user with selected Email
        $stmt = $this->pdo->prepare("SELECT * FROM administrateur WHERE email = ?");
        $stmt->execute([$Email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            return new Admin(
                $row['uuid'],
                $row['pseudo'],
                $row['mot_de_passe'],
                $row["email"],
                $this->getAdminLogs($row['uuid'])
            );
        }
        return null;
    }

    // UUID Generator (took it somewhere, I lowk can't write my own UUID generator)
    protected function generateUUID(): string
    {
        $data = random_bytes(16);

        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
