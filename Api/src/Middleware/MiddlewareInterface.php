<?php
namespace App\Middleware;

interface MiddlewareInterface {
    /**
     * Executa a validação.
     * Se falhar, deve parar a execução (Response::json e exit).
     */
    public function handle(): void;
}