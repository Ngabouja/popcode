<?php

require_once 'User.php';

final class Admin extends User
{
    private string $email;
    private array $logs;

    // Contructor
    public function __construct(string $UUID, string $username, string $password, string $email, array $logs)
    {
        $this->UUID = $UUID;
        $this->password = $password;
        $this->username = $username;
        $this->email = $email;
        $this->logs = $logs;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getLogs(): array
    {
        return $this->logs;
    }
}
