<?php
/**
 * Conexão com o MySQL usando PDO.
 * Para usar: require_once __DIR__ . '/conexao.php'; e depois utilize $pdo.
 */
require_once __DIR__ . '/config.php';

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // erros viram exceções
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // resultados como array associativo
    PDO::ATTR_EMULATE_PREPARES   => false,                    // prepared statements reais
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
} catch (PDOException $erro) {
    // Não exibimos detalhes técnicos ao usuário (segurança).
    error_log('Erro de conexão: ' . $erro->getMessage());
    http_response_code(500);
    die('Não foi possível conectar ao banco de dados. Verifique includes/config.php e se o MySQL está ligado.');
}
