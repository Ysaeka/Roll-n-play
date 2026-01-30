<?php

require __DIR__ . '/src/core/Router.php';
require __DIR__ . '/src/core/Controller.php';
require __DIR__ . '/src/core/Database.php';

// Autoload très simple
spl_autoload_register(function($class) {
    $class = str_replace('\\', '/', $class);
    require __DIR__ . '/src/' . $class . '.php';
});

use core\Router;

$router = new Router();
$router->handleRequest();
