<?php

require_once __DIR__ . "/User.php";

class Round
{
    private string $UUID; // Game ID
    private User $user;
    private int $points;
    private int $errors;
    private int $maxErrors;
    private bool|null $won;

    // Contructor
    public function __construct(string $UUID, User $user, int $points, int $errors, int $maxErrors, bool|null $won)
    {
        $this->UUID = $UUID;
        $this->user = $user;
        $this->points = $points;
        $this->errors = $errors;
        $this->maxErrors = $maxErrors;
        $this->won = $won ?? null;
    }

    public function getRoundData(): array
    {
        return [
            "uuid" => $this->UUID,
            "user" => [
                "name" => $this->user->getUsername(),
                "uuid" => $this->user->getUUID()
            ],
            "points" => $this->points,
            "errors" => $this->errors,
            "maxErrors" => $this->maxErrors,
            "won" => $this->won,
        ];
    }
}
