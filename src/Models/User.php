<?php

// Genuinely, ts is almost empty, It's only use is mostly to later be extended by the admins or sum

class User
{
    protected string $UUID; // User ID
    protected string $password; // password hash
    protected string $username; // Username

    // Contructor
    public function __construct(string $UUID, string $username, string $password)
    {
        $this->UUID = $UUID;
        $this->password = $password;
        $this->username = $username;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getUUID(): string
    {
        return $this->UUID;
    }

    public function getPasswordHash(): string
    {
        return $this->password;
    }
}
