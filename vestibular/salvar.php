<?php
/**
 * Grava o resultado do vestibular (INSERT).
 * Fluxo: POST do jogo -> coletar -> validar -> recalcular nota -> INSERT com prepared statement.
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_vestibular.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('vestibular/index.php');
}

$dados = coletar_vestibular($_POST);
$erros = validar_vestibular($dados);

if ($erros) {
    definir_flash('erro', implode(' ', $erros));
    redirecionar('vestibular/index.php');
}

// A nota é sempre recalculada aqui, a partir de fases e erros
$calculo = calcular_resultado((int) $dados['fases'], (int) $dados['erros']);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO vestibulares (nome, email, fases_concluidas, erros, nota, resultado)
         VALUES (:nome, :email, :fases, :erros, :nota, :resultado)'
    );
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':email', $dados['email'], PDO::PARAM_STR);
    $stmt->bindValue(':fases', (int) $dados['fases'], PDO::PARAM_INT);
    $stmt->bindValue(':erros', (int) $dados['erros'], PDO::PARAM_INT);
    $stmt->bindValue(':nota', number_format($calculo['nota'], 1, '.', ''), PDO::PARAM_STR);
    $stmt->bindValue(':resultado', $calculo['resultado'], PDO::PARAM_STR);
    $stmt->execute();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    definir_flash('erro', 'Não foi possível salvar o resultado. Verifique se a tabela do vestibular foi criada (sql/atualizacao_vestibular.sql).');
    redirecionar('vestibular/index.php');
}

definir_flash(
    'sucesso',
    'Resultado salvo! ' . $dados['nome'] . ', sua nota final foi ' . number_format($calculo['nota'], 1, ',', '.') . ' (' . $calculo['resultado'] . ').'
);
redirecionar('vestibular/ranking.php');
