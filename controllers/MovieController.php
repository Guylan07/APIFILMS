<?php

require_once __DIR__ . '/../services/TMDBService.php';

class MovieController {

    public static function list(string $type): void {
        $movies = TMDBService::getMovies($type);
        http_response_code(200);
        echo json_encode($movies);
    }

    public static function search(): void {
        $query = $_GET['q'] ?? null;

        if (!$query) {
            http_response_code(400);
            echo json_encode(["error" => "Paramètre 'q' manquant"]);
            return;
        }

        $results = TMDBService::searchMovies($query);
        http_response_code(200);
        echo json_encode($results);
    }

    public static function show(int $id): void {
        $movie = TMDBService::getMovieById($id);
        http_response_code(200);
        echo json_encode($movie);
    }
}
