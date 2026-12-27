<?php
include_once __DIR__ . '/../src/actions.php';
include_once __DIR__ . '/../src/config.php';
include_once __DIR__ . '/../src/db.php';
include_once __DIR__ . '/../src/helpers.php';
include_once __DIR__ . '/../src/router.php';

$routes = include_once __DIR__ . '/../src/routes.php';
$methode = $_SERVER['REQUEST_METHOD'];
$chemin = chemin_courant();

repartir($methode, $chemin, $routes);
?>
