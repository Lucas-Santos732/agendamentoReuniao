<?php

namespace App\Http;

use Throwable;
use App\Http\Response;

class ExceptionHandler
{

    /**
     * Método que recebe qualquer erro do PHP
     */
    public static function handle(Throwable $e)
    {
        // 1. Pega o status code (se não tiver, assume 500 - Erro Interno)
        // O método getCode() do PHP retorna int, mas as vezes retorna 0 ou string
        $code = $e->getCode();
        $status = ($code >= 100 && $code < 600) ? $code : 500;

        // 2. LOG DO ERRO (Fundamental para o programador)
        // Cria uma pasta /logs na raiz do projeto se não existir
        self::logError($e);

        // 3. Define a mensagem para o usuário
        $message = $e->getMessage();

        // Em produção, você esconderia erros 500 genéricos por segurança
        if ($status == 500 && ($_ENV['APP_ENV'] ?? '') === 'production') {
            $message = 'Ocorreu um erro interno no servidor. Tente novamente mais tarde.';
        }

        // 4. Retorna JSON padronizado e mata o processo
        Response::json($status, [
            'error' => true,
            'message' => $message,
            // 'trace' => $e->getTrace() // Descomente apenas para debug local
        ]);
    }

    private static function logError(Throwable $e)
    {
        $logDir = __DIR__ . '/../../logs';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $logFile = $logDir . '/error.log';
        $date = date('Y-m-d H:i:s');
        $logMessage = "[$date] Error: {$e->getMessage()} in {$e->getFile()}:{$e->getLine()}" . PHP_EOL;

        // Escreve no final do arquivo (APPEND)
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
