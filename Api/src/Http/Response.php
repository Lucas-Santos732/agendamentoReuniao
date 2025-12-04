<?php
namespace App\Http;

class Response {
    /**
     * Retorna uma resposta JSON padronizada
     * @param int $status Código HTTP (200, 201, 400, 404, 500)
     * @param array|string $data Dados do corpo da resposta
     */
    public static function json(int $status, $data = []) {
        // Limpa qualquer output anterior (previne erros de header)
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        
        // Formato padrão da resposta (envelope)
        $payload = [
            'status' => $status,
            'data'   => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit; // Mata a execução aqui para garantir que nada mais seja impresso
    }
}