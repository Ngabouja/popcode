<?php

class Language {
    public $id;
    public $name;
    public $displayName;
    public $description;
    public $logo;
    public $points;
    public $alternatives;
    public $isActive;


    public function __construct($id, $name, $displayName, $description, $logo, $points, $alternatives, $isActive) {
        $this->id = $id;
        $this->name = $name;
        $this->displayName = $displayName;
        $this->description = $description;
        $this->logo = $logo;
        $this->points = $points;
        $this->alternatives = $alternatives;
        $this->isActive = $isActive;
    }
}
?>