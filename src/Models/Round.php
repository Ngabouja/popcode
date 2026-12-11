<?php

require_once __DIR__ . "/User.php";

final class Round
{
    private string $UUID;
    private User $user;
    private int $points;
    private int $errors;
    private int $maxErrors;
    private bool|null $won;
    private int $activeLanguagesCount;

    // Contructor
    public function __construct(string $UUID, User $user, int $points, int $errors, int $maxErrors, bool|null $won, int $activeLanguagesCount)
    {
        $this->UUID = $UUID;
        $this->user = $user;
        $this->points = $points;
        $this->errors = $errors;
        $this->maxErrors = $maxErrors;
        $this->won = $won ?? null;
        $this->activeLanguagesCount = $activeLanguagesCount;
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

    // Update Points - allows to add, remove & set points
    public function updatePoints(string $operation, int $amount): array
    {
        // if round already ended, don't change anything
        if ($this->won !== null) return $this->getRoundData();

        if ($operation == "add") $this->points += $amount;
        elseif ($operation == "remove") $this->points -= $amount;
        elseif ($operation == "set") $this->points = $amount;
        else throw new RuntimeException("Invalid Operation " . $operation);

        if ($this->points < 0) $this->points = 0; // limit so it doesn't go in the negatives
        if ($this->points > $this->activeLanguagesCount ?? 255) $this->points = $this->activeLanguagesCount ?? 255; // limit so it doesn't go above the limit

        return $this->getRoundData();
    }

    // Update Errors - allows to add, remove & set errors
    public function updateErrors(string $operation, int $amount): array
    {
        // if round already ended, don't change anything
        if ($this->won !== null) return $this->getRoundData();

        if ($operation == "add") $this->errors += $amount;
        elseif ($operation == "remove") $this->errors -= $amount;
        elseif ($operation == "set") $this->errors = $amount;
        else throw new RuntimeException("Invalid Operation " . $operation);

        if ($this->errors < 0) $this->errors = 0; // limit so it doesn't go in the negatives
        if ($this->errors > $this->maxErrors) $this->errors = $this->maxErrors; // limit so it doesn't go above the limit

        return $this->getRoundData();
    }

    // Check victory
    public function checkVictory(): array
    {
        if ($this->errors >= $this->maxErrors) {
            $this->won = false;
        } else if ($this->points >= $this->activeLanguagesCount) {
            $this->won = true;
        }
        return $this->getRoundData();
    }
}
