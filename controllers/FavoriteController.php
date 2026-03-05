<?php

class FavoriteController {

    private static function loadFavorites(): array {
        if (!file_exists(FAVORITES_FILE)) {
            return [];
        }
        $content = file_get_contents(FAVORITES_FILE);
        return json_decode($content, true) ?? [];
    }

    private static function saveFavorites(array $favorites): void {
        $dir = dirname(FAVORITES_FILE);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents(FAVORITES_FILE, json_encode($favorites, JSON_PRETTY_PRINT));
    }

    public static function index(): void {
        $favorites = self::loadFavorites();
        http_response_code(200);
        echo json_encode([
            "total" => count($favorites),
            "favorites" => $favorites
        ]);
    }

    public static function store(): void {
        $body = file_get_contents('php://input');
        $data = json_decode($body, true);

        if (!$data || !isset($data['id'], $data['title'])) {
            http_response_code(400);
            echo json_encode(["error" => "Données invalides. 'id' et 'title' sont requis."]);
            return;
        }

        $favorites = self::loadFavorites();

        foreach ($favorites as $fav) {
            if ($fav['id'] === $data['id']) {
                http_response_code(409);
                echo json_encode(["error" => "Ce film est déjà dans les favoris."]);
                return;
            }
        }

        $favorite = [
            "id"          => $data['id'],
            "title"       => $data['title'],
            "poster_path" => $data['poster_path'] ?? null,
            "vote_average"=> $data['vote_average'] ?? null,
            "added_at"    => date('Y-m-d H:i:s')
        ];

        $favorites[] = $favorite;
        self::saveFavorites($favorites);

        http_response_code(201);
        echo json_encode([
            "message"  => "Film ajouté aux favoris",
            "favorite" => $favorite
        ]);
    }

    public static function destroy(int $id): void {
        $favorites = self::loadFavorites();
        $filtered = array_filter($favorites, fn($f) => $f['id'] !== $id);

        if (count($filtered) === count($favorites)) {
            http_response_code(404);
            echo json_encode(["error" => "Film non trouvé dans les favoris."]);
            return;
        }

        self::saveFavorites(array_values($filtered));

        http_response_code(200);
        echo json_encode(["message" => "Film supprimé des favoris."]);
    }
}
