<?php

require_once 'config/config.php';
require_once 'controllers/MovieController.php';
require_once 'controllers/FavoriteController.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$path   = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

if ($path === '/' && $method === 'GET') {
    echo json_encode([
        "message" => "API Films opérationnelle",
        "routes"  => [
            "GET /movies?type=popular"     => "Films populaires (popular, top_rated, upcoming, now_playing)",
            "GET /movies/search?q={query}" => "Rechercher un film",
            "GET /movies/{id}"             => "Détail d'un film",
            "GET /favorites"               => "Lister les favoris",
            "POST /favorites"              => "Ajouter un favori",
            "DELETE /favorites/{id}"       => "Supprimer un favori",
        ]
    ]);
    exit;
}

if ($path === '/movies/search' && $method === 'GET') {
    MovieController::search();
    exit;
}

if (preg_match('#^/movies/(\d+)$#', $path, $matches) && $method === 'GET') {
    MovieController::show((int) $matches[1]);
    exit;
}

if ($path === '/movies' && $method === 'GET') {
    $type = $_GET['type'] ?? 'popular';
    MovieController::list($type);
    exit;
}

if ($path === '/favorites' && $method === 'GET') {
    FavoriteController::index();
    exit;
}

if ($path === '/favorites' && $method === 'POST') {
    FavoriteController::store();
    exit;
}

if (preg_match('#^/favorites/(\d+)$#', $path, $matches) && $method === 'DELETE') {
    FavoriteController::destroy((int) $matches[1]);
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Route inconnue : $method $path"]);
