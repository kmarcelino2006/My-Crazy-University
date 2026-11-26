<?php
/**
 * Vestibular da Academia: cobrança de pênalti.
 * O jogo roda no navegador (assets/js/vestibular.js); ao final, o resultado é enviado
 * para salvar.php, que valida os dados e grava no MySQL.
 */
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_vestibular.php';

$titulo       = 'Vestibular';
$pagina_atual = 'vestibular';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina">
    <h1>Vestibular</h1>
    <a class="btn btn-claro" href="<?= BASE_URL ?>/vestibular/ranking.php">Ver ranking</a>
</div>

<section class="painel vest-regras">
    <h3>Como funciona a prova</h3>
    <p class="texto-suave">O Santos é o time que mais balançou as redes na história do futebol. Agora é a sua vez de mostrar que a pontaria vem de berço.</p>
    <ul class="lista-regras">
        <li><strong><?= VEST_FASES ?> fases</strong>, cada uma com uma matéria. Cada pênalti convertido leva você para a próxima fase.</li>
        <li>Você começa com <strong>nota <?= VEST_NOTA_INICIAL ?></strong>. Cada chute perdido (defesa, trave ou para fora) tira <strong><?= VEST_PENALIDADE ?> pontos</strong> e você tenta de novo na mesma fase.</li>
        <li>Nota zerada = <strong>eliminado</strong>. Para ser <strong>aprovado</strong>, conclua as <?= VEST_FASES ?> fases com nota <strong>igual ou maior que <?= VEST_NOTA_MINIMA ?></strong>.</li>
        <li>A mira se move sozinha: <strong>clique no campo ou aperte ESPAÇO</strong> quando ela estiver dentro do gol. A cada fase, a mira fica mais rápida e o goleiro mais difícil.</li>
    </ul>
</section>

<form class="formulario vest-inscricao" id="form-inscricao" novalidate>
    <h3>Inscrição</h3>
    <div class="campo">
        <label for="nome">Nome completo *</label>
        <input type="text" id="nome" maxlength="120" autocomplete="name">
    </div>
    <div class="campo">
        <label for="email">E-mail *</label>
        <input type="email" id="email" maxlength="120" autocomplete="email">
    </div>
    <p class="alerta alerta-erro" id="erro-inscricao" hidden></p>
    <button type="submit" class="btn">⚽ Iniciar vestibular</button>
</form>

<section id="area-jogo" hidden>
    <div class="vest-hud">
        <div class="hud-item" id="hud-nota-box"><small>Nota</small><strong id="hud-nota">10,0</strong></div>
        <div class="hud-item"><small>Fase</small><strong id="hud-fase">1/<?= VEST_FASES ?></strong></div>
        <div class="hud-item"><small>Matéria</small><strong id="hud-materia" class="hud-texto">-</strong></div>
        <div class="hud-item"><small>Chutes errados</small><strong id="hud-erros">0</strong></div>
    </div>
    <div class="trilha" id="trilha" aria-label="Progresso nas fases"></div>
    <canvas id="campo" aria-label="Campo de pênalti"></canvas>
    <p class="dica">Clique no campo ou aperte <kbd>ESPAÇO</kbd> para chutar quando a mira estiver dentro do gol.</p>
</section>

<section id="painel-fim" class="painel resultado-fim" hidden>
    <h2 id="fim-titulo">-</h2>
    <p id="fim-detalhe" class="texto-suave"></p>

    <form method="post" action="<?= BASE_URL ?>/vestibular/salvar.php" class="acoes-form centralizado">
        <input type="hidden" name="nome" id="f-nome">
        <input type="hidden" name="email" id="f-email">
        <input type="hidden" name="fases" id="f-fases">
        <input type="hidden" name="erros" id="f-erros">
        <button type="submit" class="btn">Salvar no ranking</button>
        <button type="button" class="btn btn-claro" id="btn-de-novo">Tentar de novo</button>
    </form>
</section>

<script src="<?= BASE_URL ?>/assets/js/vestibular.js"></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
