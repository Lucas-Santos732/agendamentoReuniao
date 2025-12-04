<?php

// 1. Carrega o autoloader (sobe um nível para achar a pasta vendor)
require __DIR__ . '/../vendor/autoload.php';

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$router = new \Bramus\Router\Router();

set_exception_handler([\App\Http\ExceptionHandler::class, 'handle']);

// 2. CORREÇÃO AQUI:
// Adicione o "/../" para subir um nível e achar o routes.php na raiz
require __DIR__ . '/../src/Http/Router.php';

$router->run();