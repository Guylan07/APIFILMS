# API Films

API REST en PHP pour récupérer des films depuis TMDB.

## Lancer le projet

1. Mettre sa clé TMDB dans `config/config.php`
2. Lancer le serveur :
```
C:\Users\thegu\php\php.exe -S localhost:8000
```
3. Ouvrir `http://localhost:8000`

## Routes

http://localhost:8000/movies?type=popular
http://localhost:8000/movies/search?q=batman
http://localhost:8000/favorites
