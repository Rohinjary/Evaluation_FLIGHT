<?php
// Routes du binôme A : comptes, sécurité, pilotage. B ne modifie pas ce fichier.

// Existant (squelette) : A1 les adaptera vers /inscription
Flight::route('GET /', function () {
    Flight::redirect('/register');
});

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);