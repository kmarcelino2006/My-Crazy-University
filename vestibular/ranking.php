<?php
/**
 * Ranking do vestibular: pesquisa (LIKE), filtro por resultado, ordenação e paginação.
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_vestibular.php';

// Se a tabela ainda não existe, avisa em vez de dar erro
$tabelaOk = true;
try {
    $pdo->query('SELECT 1 FROM vestibulares LIMIT 1');
} catch (PDOException $ex) {
    $tabelaOk = false;
}

$titulo       = 'Ranking do vestibular';
$pagina_atual = 'vestibular';

if (!$tabelaOk) {
    require __DIR__ . '/../includes/header.php';
    echo '<div class="cabecalho-pagina"><h1>Ranking</h1></div>';
    echo '<div class="alerta alerta-aviso">A tabela do vestibular ainda não existe. Importe o arquivo <strong>sql/atualizacao_vestibular.sql</strong> no phpMyAdmin.</div>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

// 1) Parâmetros da URL
$busca     = limpar_texto($_GET['busca'] ?? '');
$resultado = limpar_texto($_GET['resultado'] ?? '');
$ordem     = limpar_texto($_GET['ordem'] ?? 'nota');
$pagina    = obter_pagina_url();

$ordens = [
    'nota'    => ['rotulo' => 'Maior nota',   'sql' => 'v.nota DESC, v.fases_concluidas DESC, v.data_realizacao ASC'],
    'recente' => ['rotulo' => 'Mais recente', 'sql' => 'v.data_realizacao DESC'],
    'nome'    => ['rotulo' => 'Nome (A-Z)',   'sql' => 'v.nome ASC'],
];
if (!isset($ordens[$ordem])) {
    $ordem = 'nota';
}
if (!in_array($resultado, ['Aprovado', 'Reprovado'], true)) {
    $resultado = '';
}

// 2) WHERE com placeholders
$condicoes = [];
$binds     = [];
if ($busca !== '') {
    $condicoes[]     = 'v.nome LIKE :busca';
    $binds[':busca'] = '%' . addcslashes($busca, '%_\\') . '%';
}
if ($resultado !== '') {
    $condicoes[]         = 'v.resultado = :resultado';
    $binds[':resultado'] = $resultado;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// 3) Total e páginas
$stmt = $pdo->prepare("SELECT COUNT(*) FROM vestibulares v $where");
foreach ($binds as $chave => $valor) {
    $stmt->bindValue($chave, $valor, PDO::PARAM_STR);
}
$stmt->execute();
$total        = (int) $stmt->fetchColumn();
$totalPaginas = max(1, (int) ceil($total / ITENS_POR_PAGINA));
$pagina       = min($pagina, $totalPaginas);
$offset       = ($pagina - 1) * ITENS_POR_PAGINA;

// 4) Página atual (LIMIT / OFFSET)
$sql = "SELECT v.* FROM vestibulares v
        $where
        ORDER BY {$ordens[$ordem]['sql']}, v.id ASC
        LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($binds as $chave => $valor) {
    $stmt->bindValue($chave, $valor, PDO::PARAM_STR);
}
$stmt->bindValue(':limite', ITENS_POR_PAGINA, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$linhas = $stmt->fetchAll();

// Resumo geral (sem dados do usuário)
$resumo = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(resultado = 'Aprovado'), 0) AS aprovados,
            COALESCE(MAX(nota), 0) AS melhor_nota
     FROM vestibulares"
)->fetch();

$params = ['busca' => $busca, 'resultado' => $resultado, 'ordem' => $ordem];

require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina">
    <h1>Ranking do vestibular</h1>
    <a class="btn" href="<?= BASE_URL ?>/vestibular/index.php">⚽ Fazer a prova</a>
</div>

<section class="estatisticas">
    <div class="estatistica"><span class="numero"><?= e($resumo['total']) ?></span><small>Candidatos</small></div>
    <div class="estatistica"><span class="numero"><?= e($resumo['aprovados']) ?></span><small>Aprovados</small></div>
    <div class="estatistica"><span class="numero"><?= e(number_format((float) $resumo['melhor_nota'], 1, ',', '.')) ?></span><small>Melhor nota</small></div>
</section>

<form class="filtros" method="get" action="">
    <div class="campo">
        <label for="busca">Pesquisar pelo nome</label>
        <input type="text" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="Ex.: marina">
    </div>
    <div class="campo">
        <label for="resultado">Resultado</label>
        <select id="resultado" name="resultado">
            <option value="">Todos</option>
            <option value="Aprovado" <?= $resultado === 'Aprovado' ? 'selected' : '' ?>>Aprovado</option>
            <option value="Reprovado" <?= $resultado === 'Reprovado' ? 'selected' : '' ?>>Reprovado</option>
        </select>
    </div>
    <div class="campo">
        <label for="ordem">Ordenar por</label>
        <select id="ordem" name="ordem">
            <?php foreach ($ordens as $chave => $o): ?>
                <option value="<?= e($chave) ?>" <?= $ordem === $chave ? 'selected' : '' ?>><?= e($o['rotulo']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="acoes-form">
        <button type="submit" class="btn">Filtrar</button>
        <a class="btn btn-claro" href="<?= BASE_URL ?>/vestibular/ranking.php">Limpar</a>
    </div>
</form>

<p class="resumo-lista"><?= $total ?> resultado(s) · página <?= $pagina ?> de <?= $totalPaginas ?></p>

<div class="tabela-wrap">
    <table>
        <thead>
            <tr><th>Nº</th><th>Candidato</th><th>Nota</th><th>Fases</th><th>Erros</th><th>Resultado</th><th>Data</th></tr>
        </thead>
        <tbody>
        <?php if (!$linhas): ?>
            <tr><td colspan="7" class="vazio">Nenhum resultado encontrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($linhas as $i => $l): ?>
            <tr>
                <td><?= $offset + $i + 1 ?></td>
                <td><strong><?= e($l['nome']) ?></strong></td>
                <td><strong><?= e(number_format((float) $l['nota'], 1, ',', '.')) ?></strong></td>
                <td><?= e($l['fases_concluidas']) ?>/<?= VEST_FASES ?></td>
                <td><?= e($l['erros']) ?></td>
                <td><span class="selo <?= e('selo-' . strtolower($l['resultado'])) ?>"><?= e($l['resultado']) ?></span></td>
                <td><?= e(formatar_data($l['data_realizacao'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php renderizar_paginacao($pagina, $totalPaginas, $params); ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
