<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ItemModel;

final class HomeController
{
    public function index(): void
    {
        $items = (new ItemModel())->findAll();

        require __DIR__ . '/../Views/home.php';
    }

    public function getItemsApi(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            (new ItemModel())->findAll(),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
        );
    }
}
