<?php

class TMDBService {

    public static function getMovies(string $type): array {
        $allowedTypes = ['popular', 'top_rated', 'upcoming', 'now_playing'];

        if (!in_array($type, $allowedTypes)) {
            http_response_code(400);
            echo json_encode(["error" => "Type invalide. Types autorisés : " . implode(', ', $allowedTypes)]);
            exit;
        }

        $url = TMDB_BASE_URL . "/movie/$type?api_key=" . TMDB_API_KEY . "&language=fr-FR";

        $response = @file_get_contents($url);

        if ($response === false) {
            http_response_code(500);
            echo json_encode(["error" => "Impossible de contacter l'API TMDB. Vérifiez votre clé API."]);
            exit;
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur de décodage JSON"]);
            exit;
        }

        return $data;
    }

    public static function searchMovies(string $query): array {
        $url = TMDB_BASE_URL . "/search/movie?api_key=" . TMDB_API_KEY . "&language=fr-FR&query=" . urlencode($query);

        $response = @file_get_contents($url);

        if ($response === false) {
            http_response_code(500);
            echo json_encode(["error" => "Impossible de contacter l'API TMDB."]);
            exit;
        }

        return json_decode($response, true);
    }

    public static function getMovieById(int $id): array {
        $url = TMDB_BASE_URL . "/movie/$id?api_key=" . TMDB_API_KEY . "&language=fr-FR";

        $response = @file_get_contents($url);

        if ($response === false) {
            http_response_code(404);
            echo json_encode(["error" => "Film introuvable."]);
            exit;
        }

        return json_decode($response, true);
    }
}
