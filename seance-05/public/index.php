<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';
Flight::map('notFound', function () {
  erreur(404, 'La page est introuvable');
});
ini_set('display_errors', '1');
error_reporting(E_ALL);
Flight::set('flight.handle_errors', false);
Flight::start();
