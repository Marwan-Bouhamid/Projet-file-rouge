# Plateforme Cinéma — Application Laravel

Socle technique du Sprint 0 pour la **Plateforme Cinéma** (Laravel 13, PHP 8.5, MySQL 8.0, PHPUnit 12).

## Démarrage

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
php artisan serve
```

Configurer `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` et `DB_PORT` dans `.env` (développement) et `.env.testing` (tests). La base de test est `cinema_plateforme_test`.

## Route de démonstration

- `GET /hello` — `HelloWorldController@index`, vue `resources/views/hello.blade.php`, nom de route `hello`.
- Test associé : `tests/Feature/HelloWorldTest.php`.

## Documentation du projet

Voir le [README principal](../README.md) et l'[index de la documentation](../docs/README.md).
