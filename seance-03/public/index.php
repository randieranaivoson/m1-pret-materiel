<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/actions.php';
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/router.php';

$routes = require_once __DIR__ . '/../src/routes.php';
$methode = $_SERVER['REQUEST_METHOD'];
$chemin = chemin_courant();

repartir($methode, $chemin, $routes);
?>
