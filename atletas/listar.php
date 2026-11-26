<?php
/**
 * Listagem de atletas: pesquisa (LIKE), filtros, ordenação e paginação (LIMIT/OFFSET).
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

// 1) Parâmetros recebidos pela URL
$busca     = limpar_texto($_GET['busca'] ?? '');
$categoria = limpar_texto($_GET['categoria'] ?? '');
$status    = limpar_texto($_GET['status'] ?? '');
$cursoId   = filter_input(INPUT_GET, 'curso', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$ordem     = limpar_texto($_GET['ordem'] ?? 'nome_asc');
$pagina    = obter_pagina_url();

// Ordenações permitidas (lista fechada: nunca usamos o texto da URL direto no SQL)
$ordens = [
    'nome_asc'  => ['rotulo' => 'Nome (A-Z)',    'sql' => 'a.nome ASC'],
    'nome_desc' => ['rotulo' => 'Nome (Z-A)',    'sql' => 'a.nome DESC'],
    'recente'   => ['rotulo' => 'Mais recente',  'sql' => 'a.data_cadastro DESC'],
    'antigo'    => ['rotulo' => 'Mais antigo',   'sql' => 'a.data_cadastro ASC'],
];
if (!isset($ordens[$ordem])) {
    $ordem = 'nome_asc';
}
// Filtros com lista fechada: valores inválidos são ignorados
if (!in_array($categoria, categorias(), true)) {
    $categoria = '';
}
if (!in_array($status, status_lista(), true)) {
    $status = '';
}

// 2) Monta o WHERE com placeholders (valores entram só via bindValue)
$condicoes = [];
$binds     = [];
if ($busca !== '') {
    $termo = '%' . addcslashes($busca, '%_\\') . '%';
    $condicoes[]          = '(a.nome LIKE :busca_nome OR a.email LIKE :busca_email)';
    $binds[':busca_nome']  = $termo;
    $binds[':busca_email'] = $termo;
}
if ($categoria !== '') {
    $condicoes[]          = 'a.categoria = :categoria';
    $binds[':categoria']  = $categoria;
}
if ($status !== '') {
    $condicoes[]          = 'a.status = :status';
    $binds[':status']     = $status;
}
if ($cursoId > 0) {
    $condicoes[]          = 'a.curso_id = :curso_id';
    $binds[':curso_id']   = $cursoId;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// Função local para ligar os valores (inteiros como INT, o resto como STR)
$ligarValores = function (PDOStatement $stmt) use ($binds): void {
    foreach ($binds as $chave => $valor) {
        $stmt->bindValue($chave, $valor, is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
};

// 3) Total de registros e de páginas
$stmt = $pdo->prepare("SELECT COUNT(*) FROM atletas a $where");
$ligarValores($stmt);
$stmt->execute();
$total        = (int) $stmt->fetchColumn();
$totalPaginas = max(1, (int) ceil($total / ITENS_POR_PAGINA));
$pagina       = min($pagina, $totalPaginas);
$offset       = ($pagina - 1) * ITENS_POR_PAGINA;

// 4) Busca a página atual (LIMIT / OFFSET)
$sql = "SELECT a.*, c.nome AS curso_nome
        FROM atletas a
        INNER JOIN cursos c ON c.id = a.curso_id
        $where
        ORDER BY {$ordens[$ordem]['sql']}, a.id ASC
        LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
$ligarValores($stmt);
$stmt->bindValue(':limite', ITENS_POR_PAGINA, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$atletas = $stmt->fetchAll();

// Cursos para o filtro
$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();

// Parâmetros que precisam ser preservados na paginação
$params = [
    'busca'     => $busca,
    'categoria' => $categoria,
    'status'    => $status,
    'curso'     => $cursoId ?: '',
    'ordem'     => $ordem,
];

$titulo       = 'Atletas';
$pagina_atual = 'atletas';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina">
    <h1>Atletas</h1>
    <a class="btn" href="<?= BASE_URL ?>/atletas/cadastrar.php">+ Novo atleta</a>
</div>

<form class="filtros" method="get" action="">
    <div class="campo">
        <label for="busca">Pesquisar (nome ou e-mail)</label>
        <input type="text" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="Ex.: lucas">
    </div>
    <div class="campo">
        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria">
            <option value="">Todas</option>
            <?php foreach (categorias() as $op): ?>
                <option value="<?= e($op) ?>" <?= $categoria === $op ? 'selected' : '' ?>><?= e($op) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="curso">Curso</label>
        <select id="curso" name="curso">
            <option value="">Todos</option>
            <?php foreach ($cursos as $c): ?>
                <option value="<?= e($c['id']) ?>" <?= $cursoId === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            <?php foreach (status_lista() as $op): ?>
                <option value="<?= e($op) ?>" <?= $status === $op ? 'selected' : '' ?>><?= e($op) ?></option>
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
        <a class="btn btn-claro" href="<?= BASE_URL ?>/atletas/listar.php">Limpar</a>
    </div>
</form>

<p class="resumo-lista"><?= $total ?> atleta(s) encontrado(s) · página <?= $pagina ?> de <?= $totalPaginas ?></p>

<div class="tabela-wrap">
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Posição</th>
                <th>Curso</th>
                <th>Nascimento</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$atletas): ?>
            <tr><td colspan="7" class="vazio">Nenhum atleta encontrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($atletas as $a): ?>
            <tr>
                <td><strong><?= e($a['nome']) ?></strong><br><small><?= e($a['email']) ?></small></td>
                <td><?= e($a['categoria']) ?></td>
                <td><?= e($a['posicao']) ?></td>
                <td><?= e($a['curso_nome']) ?></td>
                <td><?= e(formatar_data($a['data_nascimento'])) ?></td>
                <td><span class="selo <?= e(classe_status($a['status'])) ?>"><?= e($a['status']) ?></span></td>
                <td class="acoes">
                    <a class="btn btn-claro btn-pequeno" href="<?= BASE_URL ?>/atletas/editar.php?id=<?= e($a['id']) ?>">Editar</a>
                    <a class="btn btn-perigo btn-pequeno" href="<?= BASE_URL ?>/atletas/excluir.php?id=<?= e($a['id']) ?>">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php renderizar_paginacao($pagina, $totalPaginas, $params); ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
