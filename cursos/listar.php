<?php
/**
 * Listagem de cursos: pesquisa (LIKE), filtro por área, ordenação e paginação.
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

// 1) Parâmetros recebidos pela URL
$busca  = limpar_texto($_GET['busca'] ?? '');
$area   = limpar_texto($_GET['area'] ?? '');
$ordem  = limpar_texto($_GET['ordem'] ?? 'nome_asc');
$pagina = obter_pagina_url();

// Ordenações permitidas (lista fechada: nunca usamos o texto da URL direto no SQL)
$ordens = [
    'nome_asc'   => ['rotulo' => 'Nome (A-Z)',         'sql' => 'c.nome ASC'],
    'nome_desc'  => ['rotulo' => 'Nome (Z-A)',         'sql' => 'c.nome DESC'],
    'carga_desc' => ['rotulo' => 'Maior carga horária', 'sql' => 'c.carga_horaria DESC'],
    'carga_asc'  => ['rotulo' => 'Menor carga horária', 'sql' => 'c.carga_horaria ASC'],
];
if (!isset($ordens[$ordem])) {
    $ordem = 'nome_asc';
}

// 2) Monta o WHERE com placeholders (valores entram só via bindValue)
$condicoes = [];
$binds     = [];
if ($busca !== '') {
    $condicoes[]       = 'c.nome LIKE :busca';
    $binds[':busca']   = '%' . addcslashes($busca, '%_\\') . '%';
}
if ($area !== '') {
    $condicoes[]       = 'c.area = :area';
    $binds[':area']    = $area;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// 3) Total de registros e de páginas
$stmt = $pdo->prepare("SELECT COUNT(*) FROM cursos c $where");
foreach ($binds as $chave => $valor) {
    $stmt->bindValue($chave, $valor, PDO::PARAM_STR);
}
$stmt->execute();
$total        = (int) $stmt->fetchColumn();
$totalPaginas = max(1, (int) ceil($total / ITENS_POR_PAGINA_CURSOS));
$pagina       = min($pagina, $totalPaginas);
$offset       = ($pagina - 1) * ITENS_POR_PAGINA_CURSOS;

// 4) Busca a página atual (LIMIT / OFFSET)
$sql = "SELECT c.*, COUNT(a.id) AS total_atletas
        FROM cursos c
        LEFT JOIN atletas a ON a.curso_id = c.id
        $where
        GROUP BY c.id
        ORDER BY {$ordens[$ordem]['sql']}, c.id ASC
        LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($binds as $chave => $valor) {
    $stmt->bindValue($chave, $valor, PDO::PARAM_STR);
}
$stmt->bindValue(':limite', ITENS_POR_PAGINA_CURSOS, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$cursos = $stmt->fetchAll();

// Áreas disponíveis para o filtro
$areas = $pdo->query('SELECT DISTINCT area FROM cursos ORDER BY area')->fetchAll(PDO::FETCH_COLUMN);

// Parâmetros que precisam ser preservados na paginação
$params = ['busca' => $busca, 'area' => $area, 'ordem' => $ordem];

$titulo       = 'Cursos';
$pagina_atual = 'cursos';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina">
    <h1>Cursos</h1>
    <a class="btn" href="<?= BASE_URL ?>/cursos/cadastrar.php">+ Novo curso</a>
</div>

<form class="filtros" method="get" action="">
    <div class="campo">
        <label for="busca">Pesquisar pelo nome</label>
        <input type="text" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="Ex.: gestão">
    </div>
    <div class="campo">
        <label for="area">Área</label>
        <select id="area" name="area">
            <option value="">Todas</option>
            <?php foreach ($areas as $a): ?>
                <option value="<?= e($a) ?>" <?= $area === $a ? 'selected' : '' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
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
        <a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Limpar</a>
    </div>
</form>

<p class="resumo-lista"><?= $total ?> curso(s) encontrado(s) · página <?= $pagina ?> de <?= $totalPaginas ?></p>

<div class="tabela-wrap">
    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Área</th>
                <th>Carga horária</th>
                <th>Atletas</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$cursos): ?>
            <tr><td colspan="5" class="vazio">Nenhum curso encontrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($cursos as $c): ?>
            <tr>
                <td><strong><?= e($c['nome']) ?></strong></td>
                <td><?= e($c['area']) ?></td>
                <td><?= e($c['carga_horaria']) ?> h</td>
                <td><?= e($c['total_atletas']) ?></td>
                <td class="acoes">
                    <a class="btn btn-claro btn-pequeno" href="<?= BASE_URL ?>/cursos/editar.php?id=<?= e($c['id']) ?>">Editar</a>
                    <a class="btn btn-perigo btn-pequeno" href="<?= BASE_URL ?>/cursos/excluir.php?id=<?= e($c['id']) ?>">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php renderizar_paginacao($pagina, $totalPaginas, $params); ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
