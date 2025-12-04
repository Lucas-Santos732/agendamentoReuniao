<?php
namespace App\Middleware;

use App\Http\Response;

class AuthMiddleware implements MiddlewareInterface {
    
    public function handle(): void {
        // Tenta pegar o Header 'Authorization'
        $headers = getallheaders(); // Pode precisar de polyfill no Nginx
        $token = $headers['Authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? null;

        // Lógica simples de validação (Aqui você validaria o JWT ou Banco)
        if (!$token || $token !== 'Bearer 123456') {
            Response::json(401, ['error' => 'Acesso negado. Token inválido ou ausente.']);
            // O Response::json já tem um 'exit', então o script para aqui.
        }
        
        // Se passou, não faz nada e deixa o código seguir.
    }
}