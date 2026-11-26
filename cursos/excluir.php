<?php
/**
 * Exclusão de curso com confirmação.
 * GET  -> mostra a tela de confirmação
 * POST -> executa o DELETE
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$id = obter_id_url();
if ($id === null) {
    definir_flash('erro', 'Curso inválido.');
    redirecionar('cursos/listar.php');
}

$stmt = $pdo->prepare(
    'SELECT c.*, (SELECT COUNT(*) FROM atletas a WHERE a.curso_id = c.id) AS total_atletas
     FROM cursos c WHERE c.id = :id'
);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$curso = $stmt->fetch();

if (!$curso) {
    definir_flash('erro', 'Curso não encontrado.');
    redirecionar('cursos/listar.php');
}

$bloqueado = (int) $curso['total_atletas'] > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($bloqueado) {
        definir_flash('erro', 'Não é possível excluir: existem atletas matriculados neste curso.');
        redirecionar('cursos/listar.php');
    }
    try {
        $stmt = $pdo->prepare('DELETE FROM cursos WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        definir_flash('sucesso', 'Curso excluído com sucesso!');
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        definir_flash('erro', 'Não foi possível excluir o curso.');
    }
    redirecionar('cursos/listar.php');
}

$titulo       = 'Excluir curso';
$pagina_atual = 'cursos';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina"><h1>Excluir curso</h1></div>

<div class="formulario">
    <?php if ($bloqueado): ?>
        <div class="alerta alerta-aviso">
            O curso <strong><?= e($curso['nome']) ?></strong> possui <?= e($curso['total_atletas']) ?> atleta(s) matriculado(s)
            e não pode ser excluído. Mude o curso desses atletas antes.
        </div>
        <a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Voltar</a>
    <?php else: ?>
        <p>Tem certeza de que deseja excluir o curso <strong><?= e($curso['nome']) ?></strong> (<?= e($curso['area']) ?>)?</p>
        <p class="resumo-lista">Esta ação não pode ser desfeita.</p>
        <form method="post" action="<?= BASE_URL ?>/cursos/excluir.php?id=<?= e($id) ?>" class="acoes-form">
            <button type="submit" class="btn btn-perigo">Sim, excluir</button>
            <a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Cancelar</a>
        </form>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
