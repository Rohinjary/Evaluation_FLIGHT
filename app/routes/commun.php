<?php
// FICHIER COMMUN : écrit à deux à l'étape 0, ensuite on n'y touche plus.

// Le garde s'exécute avant toute autre route (rempli par A en A4).
// Si verifier() renvoie true, Flight continue vers la route suivante.
Flight::route('*', function () {
    return Garde::verifier();
});

// TEMPORAIRE : connecte directement l'utilisateur @id (pour que B travaille avant la vraie connexion).
// À SUPPRIMER à l'étape finale.
Flight::route('GET /dev/connexion/@id', function ($id) {
    $st = Flight::db()->prepare('SELECT * FROM users WHERE id = ?');
    $st->execute([(int) $id]);
    $user = $st->fetch();

    if (!$user) {
        Flight::halt(404, 'Utilisateur introuvable');
    }

    Auth::login($user);
    echo 'Connecté en tant que ' . e($user['prenom'] . ' ' . $user['nom']) . ' (' . e($user['role']) . ')';
});