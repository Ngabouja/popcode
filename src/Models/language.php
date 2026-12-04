<?php

final class Language
{
    private int $id; // Language ID
    private string $name; // Internal Name
    private string $displayName; // Name shown when found
    private string $description; // Self-explanatory
    private string $logo; // Self-explanatory
    private int $points; // no clue why Languages have points by themselves
    private array $alternatives; // other valid names
    private bool $isActive; // whether the language is findable in-game or not

    // Contructor
    public function __construct(int $id, string $name, string $displayName, string $description, string $logo, int $points, array $alternatives, bool $isActive)
    {
        $this->id = $id;
        $this->name = $name;
        $this->displayName = $displayName;
        $this->description = $description;
        $this->logo = $logo;
        $this->points = $points;
        $this->alternatives = $alternatives;
        $this->isActive = $isActive;
    }

    // Update Language (self-explanatory)
    public function updateLanguage(array $params): void
    {
        $this->name = $params["name"] ?? $this->name;
        $this->displayName = $params["displayName"] ?? $this->displayName;
        $this->description = $params["description"] ?? $this->description;
        $this->logo = $params["logo"] ?? $this->logo;
        $this->alternatives = $params["alternatives"] ?? $this->alternatives;
    }

    // Update Points - allows to add, remove & set points
    public function updatePoints(string $operation, int $amount): void
    {
        if ($operation == "add") $this->points += $amount;
        elseif ($operation == "remove") $this->points -= $amount;
        elseif ($operation == "set") $this->points = $amount;
        else throw new RuntimeException("Invalid Operation " . $operation);

        if ($this->points < 0) $this->points = 0; // limit so it doesn't go in the negatives
        if ($this->points > 255) $this->points = 255; // limit so it doesn't go above the limit
    }

    // Toggle Active (self-explanatory)
    public function toggleActive(): void
    {
        $this->isActive = !$this->isActive; // if true, gets set to false & vice-versa
    }

    // Get Language Data - Returns the language's data
    public function getLanguageData(): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "displayName" => $this->displayName,
            "description" => $this->description,
            "logo" => $this->logo,
            "points" => $this->points,
            "alternatives" => $this->alternatives,
            "isActive" => $this->isActive
        ];
    }
}
