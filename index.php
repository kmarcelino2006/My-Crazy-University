<?php
/**
 * Página inicial - Academia Vila Belmiro de Formação.
 */
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

// Consultas sem dados do usuário (não precisam de prepared statements)
$totalAtletas   = (int) $pdo->query('SELECT COUNT(*) FROM atletas')->fetchColumn();
$totalCursos    = (int) $pdo->query('SELECT COUNT(*) FROM cursos')->fetchColumn();
$cursosDestaque = $pdo->query('SELECT nome, area, descricao FROM cursos ORDER BY nome LIMIT 4')->fetchAll();

$titulo       = 'Início';
$pagina_atual = 'inicio';
require __DIR__ . '/includes/header.php';
?>
<section class="banner" style="--banner-img: url('<?= BASE_URL ?>/assets/img/estadio-noite.jpg');">
    <div class="banner-texto">
        <img class="banner-escudo" src="<?= BASE_URL ?>/assets/img/escudo-santos.png" alt="Escudo">
        <span class="etiqueta">Tema: futebol de base e formação acadêmica</span>
        <h1>Academia Vila Belmiro de Formação</h1>
        <p class="slogan">Formando craques dentro e fora de campo</p>
        <div class="banner-botoes">
            <a class="btn" href="<?= BASE_URL ?>/atletas/listar.php">Ver atletas</a>
            <a class="btn btn-borda" href="<?= BASE_URL ?>/institucional.php">Conheça a instituição</a>
            <a class="btn btn-borda" href="<?= BASE_URL ?>/vestibular/index.php">⚽ Fazer vestibular</a>
        </div>
    </div>
</section>

<section class="estatisticas">
    <div class="estatistica"><span class="numero"><?= e($totalAtletas) ?></span><small>Atletas-alunos</small></div>
    <div class="estatistica"><span class="numero"><?= e($totalCursos) ?></span><small>Cursos</small></div>
    <div class="estatistica"><span class="numero">4</span><small>Categorias</small></div>
</section>

<section class="secao">
    <h2>Principais cursos</h2>
    <div class="grade">
        <?php foreach ($cursosDestaque as $c): ?>
            <article class="card">
                <h3><?= e($c['nome']) ?></h3>
                <p><?= e($c['descricao']) ?></p>
                <p class="detalhe">Área: <?= e($c['area']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
    <p style="margin-top:16px"><a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Ver todos os cursos</a></p>
</section>

<section class="secao">
    <h2>Nossos diferenciais</h2>
    <div class="grade">
        <article class="card"><span class="icone">🕒</span><h3>Horários flexíveis</h3><p>Aulas organizadas em torno da rotina de treinos, jogos e viagens.</p></article>
        <article class="card"><span class="icone">🎓</span><h3>Bolsa para a base</h3><p>Programa de apoio para atletas das categorias Sub-15, Sub-17 e Sub-20.</p></article>
        <article class="card"><span class="icone">🤝</span><h3>Tutoria na carreira</h3><p>Acompanhamento para jogadores profissionais que querem se formar.</p></article>
        <article class="card"><span class="icone">📊</span><h3>Dados e desempenho</h3><p>Disciplinas ligadas a análise, scout, saúde e gestão do esporte.</p></article>
    </div>
</section>

<section class="secao">
    <h2>Navegue pelo sistema</h2>
    <div class="grade">
        <a class="card" href="<?= BASE_URL ?>/institucional.php" style="text-decoration:none"><h3>Instituição</h3><p>História, missão, visão, valores e professores.</p></a>
        <a class="card" href="<?= BASE_URL ?>/atletas/listar.php" style="text-decoration:none"><h3>Atletas</h3><p>Cadastro, pesquisa, filtros e controle de matrículas.</p></a>
        <a class="card" href="<?= BASE_URL ?>/cursos/listar.php" style="text-decoration:none"><h3>Cursos</h3><p>Gerencie a grade de cursos da academia.</p></a>
        <a class="card" href="<?= BASE_URL ?>/dashboard.php" style="text-decoration:none"><h3>Dashboard</h3><p>Indicadores e gráficos de atletas e cursos.</p></a>
        <a class="card" href="<?= BASE_URL ?>/vestibular/index.php" style="text-decoration:none"><h3>Vestibular</h3><p>Bata o pênalti, passe de fase e entre para o ranking.</p></a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
