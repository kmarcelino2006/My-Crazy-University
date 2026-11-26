<?php
/**
 * Dashboard: indicadores e gráficos sobre atletas e cursos.
 * Todos os dados vêm de consultas agregadas (COUNT, SUM, AVG, GROUP BY).
 * As consultas abaixo não recebem dados do usuário, por isso usam query() direto.
 */
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

/** Executa um SELECT de duas colunas (rótulo, total) e devolve [rótulo => total]. */
function mapa_contagem(PDO $pdo, string $sql): array
{
    return $pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
}

/** Transforma uma lista fixa de opções em itens de gráfico (preenchendo zeros). */
function itens_da_lista(array $opcoes, array $mapa): array
{
    return array_map(fn($op) => ['rotulo' => $op, 'valor' => (int) ($mapa[$op] ?? 0)], $opcoes);
}

// ---------- Indicadores gerais ----------
$ind = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'Ativo'), 0)    AS ativos,
            COALESCE(SUM(status = 'Trancado'), 0) AS trancados,
            COALESCE(SUM(status = 'Formado'), 0)  AS formados,
            AVG(TIMESTAMPDIFF(YEAR, data_nascimento, CURDATE())) AS idade_media
     FROM atletas"
)->fetch();

$cur = $pdo->query(
    'SELECT COUNT(*) AS total, COALESCE(AVG(carga_horaria), 0) AS carga_media FROM cursos'
)->fetch();

$totalAtletas = (int) $ind['total'];
$idadeMedia   = $ind['idade_media'] !== null ? number_format((float) $ind['idade_media'], 1, ',', '.') : '-';

// ---------- Dados dos gráficos ----------
$porStatus    = mapa_contagem($pdo, 'SELECT status, COUNT(*) FROM atletas GROUP BY status');
$porCategoria = mapa_contagem($pdo, 'SELECT categoria, COUNT(*) FROM atletas GROUP BY categoria');
$porPosicao   = mapa_contagem($pdo, 'SELECT posicao, COUNT(*) FROM atletas GROUP BY posicao');
$cursosPorArea = mapa_contagem($pdo, 'SELECT area, COUNT(*) FROM cursos GROUP BY area ORDER BY COUNT(*) DESC, area ASC');

$coresStatus = ['Ativo' => '#4ade80', 'Trancado' => '#fbbf24', 'Formado' => '#ffffff'];
$itensStatus = [];
foreach (status_lista() as $s) {
    $itensStatus[] = ['rotulo' => $s, 'valor' => (int) ($porStatus[$s] ?? 0), 'cor' => $coresStatus[$s]];
}

$itensCategoria = itens_da_lista(categorias(), $porCategoria);
$itensPosicao   = itens_da_lista(posicoes(), $porPosicao);

$itensArea = [];
foreach ($cursosPorArea as $area => $qtd) {
    $itensArea[] = ['rotulo' => $area, 'valor' => (int) $qtd];
}

// Atletas por curso (inclui cursos sem atletas) e carga horária de cada curso
$cursos = $pdo->query(
    'SELECT c.nome, c.carga_horaria, COUNT(a.id) AS total_atletas
     FROM cursos c
     LEFT JOIN atletas a ON a.curso_id = c.id
     GROUP BY c.id, c.nome, c.carga_horaria
     ORDER BY total_atletas DESC, c.nome ASC'
)->fetchAll();

$itensAtletasCurso = array_map(fn($c) => ['rotulo' => $c['nome'], 'valor' => (int) $c['total_atletas']], $cursos);

$porCarga = $cursos;
usort($porCarga, fn($a, $b) => (int) $b['carga_horaria'] <=> (int) $a['carga_horaria']);
$itensCarga = array_map(fn($c) => ['rotulo' => $c['nome'], 'valor' => (int) $c['carga_horaria']], $porCarga);

// Últimos cadastros
$recentes = $pdo->query(
    'SELECT a.nome, a.categoria, a.status, a.data_cadastro, c.nome AS curso_nome
     FROM atletas a
     INNER JOIN cursos c ON c.id = a.curso_id
     ORDER BY a.data_cadastro DESC, a.id DESC
     LIMIT 5'
)->fetchAll();

$titulo       = 'Dashboard';
$pagina_atual = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="cabecalho-pagina">
    <h1>Dashboard</h1>
    <div class="acoes-form">
        <a class="btn btn-claro" href="<?= BASE_URL ?>/atletas/listar.php">Ver atletas</a>
        <a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Ver cursos</a>
    </div>
</div>

<section class="estatisticas">
    <div class="estatistica"><span class="numero"><?= e($totalAtletas) ?></span><small>Atletas-alunos</small></div>
    <div class="estatistica"><span class="numero"><?= e($ind['ativos']) ?></span><small>Ativos</small></div>
    <div class="estatistica"><span class="numero"><?= e($ind['formados']) ?></span><small>Formados</small></div>
    <div class="estatistica"><span class="numero"><?= e($cur['total']) ?></span><small>Cursos</small></div>
    <div class="estatistica"><span class="numero"><?= e($idadeMedia) ?></span><small>Idade média (anos)</small></div>
    <div class="estatistica"><span class="numero"><?= e(number_format((float) $cur['carga_media'], 0, ',', '.')) ?> h</span><small>Carga horária média</small></div>
</section>

<div class="dashboard-grade">
    <section class="painel">
        <h3>Atletas por status</h3>
        <?php renderizar_donut($itensStatus, (string) $totalAtletas, 'atletas'); ?>
    </section>

    <section class="painel">
        <h3>Atletas por categoria</h3>
        <?php renderizar_barras($itensCategoria); ?>
    </section>

    <section class="painel painel-largo">
        <h3>Atletas por curso</h3>
        <?php renderizar_barras($itensAtletasCurso); ?>
    </section>

    <section class="painel">
        <h3>Atletas por posição</h3>
        <?php renderizar_barras($itensPosicao); ?>
    </section>

    <section class="painel">
        <h3>Cursos por área</h3>
        <?php renderizar_barras($itensArea); ?>
    </section>

    <section class="painel painel-largo">
        <h3>Carga horária por curso</h3>
        <?php renderizar_barras($itensCarga, ' h'); ?>
    </section>

    <section class="painel painel-largo">
        <h3>Últimos atletas cadastrados</h3>
        <div class="tabela-wrap">
            <table>
                <thead>
                    <tr><th>Nome</th><th>Categoria</th><th>Curso</th><th>Status</th><th>Cadastro</th></tr>
                </thead>
                <tbody>
                <?php if (!$recentes): ?>
                    <tr><td colspan="5" class="vazio">Nenhum atleta cadastrado.</td></tr>
                <?php endif; ?>
                <?php foreach ($recentes as $r): ?>
                    <tr>
                        <td><strong><?= e($r['nome']) ?></strong></td>
                        <td><?= e($r['categoria']) ?></td>
                        <td><?= e($r['curso_nome']) ?></td>
                        <td><span class="selo <?= e(classe_status($r['status'])) ?>"><?= e($r['status']) ?></span></td>
                        <td><?= e(formatar_data($r['data_cadastro'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
