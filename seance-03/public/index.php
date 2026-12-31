<?php

require '../src/router.php';
require '../src/actions.php';
$routes = require '../src/routes.php';

header('Content-Type: text/plain; charset=UTF-8');

repartir($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $routes);

