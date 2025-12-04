<?php
namespace App\Http;

class Request {
    public static function method() {
        return $_SERVER['REQUEST_METHOD'];
    }

    public static function body() {
        // Pega o JSON cru do corpo da requisição
        $json = json_decode(file_get_contents('php://input'), true) ?? [];
        
        // Junta com $_POST caso seja um form-data, para garantir
        $data = array_merge($_GET, $_POST, $json);
        
        return $data;
    }
}