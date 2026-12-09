<?php

require_once 'User.php';

class UserModel
{
    protected PDO $pdo; // database thingy

    // Constructor
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Create Account
    public function createAccount(array $accountDetails)
    {
        // Create the user in da database
        $sql = "INSERT INTO utilisateur (uuid, pseudo, mot_de_passe) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        // Generate UUID & hash the password
        $UUID = $this->generateUUID();
        $passwordHash = password_hash($accountDetails["password"], PASSWORD_ARGON2ID);

        $stmt->execute([
            $UUID,
            $accountDetails["username"],
            $passwordHash
        ]);

        // Return da new User
        return new User(
            $UUID,
            $accountDetails["username"],
            $passwordHash
        );
    }

    // Get User by UUID
    public function getUserByUUID(string|null $UUID)
    {
        // if no UUID is provided, directly return null
        if ($UUID === null) return null;

        // Search for any user with selected UUID
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateur WHERE uuid = ?");
        $stmt->execute([$UUID]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            return new User(
                $row['uuid'],
                $row['pseudo'],
                $row['mot_de_passe']
            );
        }
        return null;
    }

    public function getUserByName(string $Name)
    {
        // Search for any user with selected Username
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateur WHERE pseudo = ?");
        $stmt->execute([$Name]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // If any, then return it
        if ($row) {
            return new User(
                $row['uuid'],
                $row['pseudo'],
                $row['mot_de_passe']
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
