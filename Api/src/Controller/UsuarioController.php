<?php

namespace App\Controller; // Isso tem que bater com o composer.json
use App\Http\Response; // Importa sua classe nova
use App\Config\Database;

class UsuarioController
{
    public function index()
    {
        echo json_encode(['mensagem' => 'Listagem de usuários via Controller!']);
    }


    public function show($id)
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            return Response::json(404, 'Usuário não encontrado');
        }

        return Response::json(200, $usuario);
    }
}
