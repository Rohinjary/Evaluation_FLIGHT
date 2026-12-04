<?php
// Ordre important : commun.php en premier (le garde doit s'exécuter avant toutes les autres routes)
require_once __DIR__ . '/routes/commun.php';
require_once __DIR__ . '/routes/a.php';
require_once __DIR__ . '/routes/b.php';