<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

// Charge automatiquement toute classe placée dans ces dossiers (nom du fichier = nom de la classe)
spl_autoload_register(function (string $classe): void {
    foreach (['core', 'repositories', 'services', 'controllers'] as $dossier) {
        $fichier = __DIR__ . '/' . $dossier . '/' . $classe . '.php';
        if (is_file($fichier)) {
            require_once $fichier;
            return;
        }
    }
});

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

Flight::register('db', 'PDO', [
    'sqlite:' . DB_PATH,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
], function ($pdo) {
    $pdo->exec('PRAGMA foreign_keys = ON;');
});

Flight::set('flight.views.path', __DIR__ . '/views');

Erreurs::enregistrer();

require_once __DIR__ . '/routes.php';