<?php

// ERRADO: $router->setNamespace('/api');
// CERTO (Tem que bater com o que está escrito no topo do UsuarioController.php):
$router->setNamespace('\App\Controller');

// --- Grupo de Rotas de Usuários ---
// O prefixo da URL (/api) você define aqui no mount, não no namespace
$router->mount('/api/usuarios', function() use ($router) {
    
    $router->get('/', 'UsuarioController@index');
    $router->get('/(\d+)', 'UsuarioController@show');
    $router->post('/', 'UsuarioController@store');
    
});

$router->mount('/api/produtos', function() use ($router) {
    $router->get('/', 'ProdutoController@index');
});