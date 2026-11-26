<?php
/**
 * Exclusão de atleta com confirmação.
 * GET  -> mostra a tela de confirmação
 * POST -> executa o DELETE
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$id = obter_id_url();
if ($id === null) {
    definir_flash('erro', 'Atleta inválido.');
    redirecionar('atletas/listar.php');
}

$stmt = $pdo->prepare(
    'SELECT a.*, c.nome AS curso_nome
     FROM atletas a
     INNER JOIN cursos c ON c.id = a.curso_id
     WHERE a.id = :id'
);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$atleta = $stmt->fetch();

if (!$atleta) {
    definir_flash('erro', 'Atleta não encontrado.');
    redirecionar('atletas/listar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM atletas WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        definir_flash('sucesso', 'Atleta excluído com sucesso!');
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        definir_flash('erro', 'Não foi possível excluir o atleta.');
    }
    redirecionar('atletas/listar.php');
}

$titulo       = 'Excluir atleta';
$pagina_atual = 'atletas';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina"><h1>Excluir atleta</h1></div>

<div class="formulario">
    <p>Tem certeza de que deseja excluir o atleta <strong><?= e($atleta['nome']) ?></strong>?</p>
    <p class="resumo-lista">
        <?= e($atleta['categoria']) ?> · <?= e($atleta['posicao']) ?> · <?= e($atleta['curso_nome']) ?><br>
        Esta ação não pode ser desfeita.
    </p>
    <form method="post" action="<?= BASE_URL ?>/atletas/excluir.php?id=<?= e($id) ?>" class="acoes-form">
        <button type="submit" class="btn btn-perigo">Sim, excluir</button>
        <a class="btn btn-claro" href="<?= BASE_URL ?>/atletas/listar.php">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
