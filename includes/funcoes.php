<?php
/**
 * Funções auxiliares: escape de saída, mensagens, validações e paginação.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- Segurança ---------- */

/** Escapa um valor para exibir com segurança no HTML (evita XSS). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/* ---------- Navegação e mensagens ---------- */

function redirecionar(string $caminho): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($caminho, '/'));
    exit;
}

/** Guarda uma mensagem para ser exibida na próxima página (tipo: sucesso, erro, aviso). */
function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

/** Exibe e apaga a mensagem guardada, se existir. */
function exibir_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alerta alerta-' . e($f['tipo']) . '">' . e($f['mensagem']) . '</div>';
    }
}

/** Exibe uma lista de erros de validação. */
function exibir_erros(array $erros): void
{
    if ($erros) {
        echo '<div class="alerta alerta-erro"><strong>Corrija os campos abaixo:</strong><ul>';
        foreach ($erros as $erro) {
            echo '<li>' . e($erro) . '</li>';
        }
        echo '</ul></div>';
    }
}

/* ---------- Validações ---------- */

/** Remove espaços extras do texto recebido do formulário. */
function limpar_texto($valor): string
{
    return trim((string) $valor);
}

function validar_obrigatorio(string $valor, string $campo, array &$erros): void
{
    if ($valor === '') {
        $erros[] = "O campo $campo é obrigatório.";
    }
}

function validar_tamanho(string $valor, string $campo, int $max, array &$erros): void
{
    if (mb_strlen($valor) > $max) {
        $erros[] = "O campo $campo deve ter no máximo $max caracteres.";
    }
}

function validar_email(string $valor, array &$erros): void
{
    if ($valor !== '' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }
}

function validar_inteiro_positivo($valor, string $campo, array &$erros): void
{
    if (filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $erros[] = "O campo $campo deve ser um número inteiro maior que zero.";
    }
}

/** Valida data no formato AAAA-MM-DD e que não seja futura. */
function validar_data(string $valor, string $campo, array &$erros): void
{
    $data = DateTime::createFromFormat('Y-m-d', $valor);
    if (!$data || $data->format('Y-m-d') !== $valor) {
        $erros[] = "O campo $campo deve ser uma data válida.";
    } elseif ($data > new DateTime('today')) {
        $erros[] = "O campo $campo não pode ser uma data futura.";
    }
}

/** Confere se o valor está dentro de uma lista de opções permitidas. */
function validar_opcao(string $valor, array $permitidas, string $campo, array &$erros): void
{
    if (!in_array($valor, $permitidas, true)) {
        $erros[] = "Selecione uma opção válida em $campo.";
    }
}

/* ---------- Paginação e URLs ---------- */

/** Monta uma query string preservando pesquisa, filtros e ordenação. */
function url_com_params(array $params): string
{
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return $params ? '?' . http_build_query($params) : '';
}

/** Renderiza os links de paginação preservando pesquisa, filtros e ordenação ($params). */
function renderizar_paginacao(int $pagina, int $totalPaginas, array $params): void
{
    if ($totalPaginas <= 1) {
        return;
    }
    $link = fn(int $p) => url_com_params(array_merge($params, ['pagina' => $p]));

    echo '<nav class="paginacao" aria-label="Paginação">';

    if ($pagina > 1) {
        echo '<a href="' . e($link($pagina - 1)) . '">&laquo; Anterior</a>';
    } else {
        echo '<span class="desabilitado">&laquo; Anterior</span>';
    }

    $inicio = max(1, $pagina - 2);
    $fim    = min($totalPaginas, $pagina + 2);

    if ($inicio > 1) {
        echo '<a href="' . e($link(1)) . '">1</a>';
        if ($inicio > 2) {
            echo '<span class="desabilitado">…</span>';
        }
    }
    for ($p = $inicio; $p <= $fim; $p++) {
        if ($p === $pagina) {
            echo '<span class="atual">' . $p . '</span>';
        } else {
            echo '<a href="' . e($link($p)) . '">' . $p . '</a>';
        }
    }
    if ($fim < $totalPaginas) {
        if ($fim < $totalPaginas - 1) {
            echo '<span class="desabilitado">…</span>';
        }
        echo '<a href="' . e($link($totalPaginas)) . '">' . $totalPaginas . '</a>';
    }

    if ($pagina < $totalPaginas) {
        echo '<a href="' . e($link($pagina + 1)) . '">Próxima &raquo;</a>';
    } else {
        echo '<span class="desabilitado">Próxima &raquo;</span>';
    }

    echo '</nav>';
}

/* ---------- Listas de opções e utilidades ---------- */

function categorias(): array   { return ['Sub-15', 'Sub-17', 'Sub-20', 'Profissional']; }
function posicoes(): array     { return ['Goleiro', 'Zagueiro', 'Lateral', 'Volante', 'Meia', 'Atacante']; }
function status_lista(): array { return ['Ativo', 'Trancado', 'Formado']; }

/** Converte AAAA-MM-DD (ou datetime) para DD/MM/AAAA. */
function formatar_data(?string $data): string
{
    if (!$data) {
        return '';
    }
    $d = DateTime::createFromFormat('Y-m-d', substr($data, 0, 10));
    return $d ? $d->format('d/m/Y') : '';
}

/** Lê o parâmetro ?id= da URL e devolve um inteiro válido ou null. */
function obter_id_url(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return ($id === false || $id === null) ? null : $id;
}

/** Lê o parâmetro ?pagina= da URL (mínimo 1). */
function obter_pagina_url(): int
{
    $p = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $p ?: 1;
}

/** Classe CSS do selo de status (Ativo, Trancado, Formado). */
function classe_status(string $status): string
{
    return 'selo-' . strtolower($status);
}

/* ---------- Gráficos do dashboard (HTML/CSS, sem bibliotecas) ---------- */

/**
 * Barras horizontais. $itens = [['rotulo' => 'Sub-15', 'valor' => 5], ...]
 * $sufixo é uma unidade opcional exibida depois do valor (ex.: ' h').
 */
function renderizar_barras(array $itens, string $sufixo = ''): void
{
    if (!$itens) {
        echo '<p class="vazio">Sem dados para exibir.</p>';
        return;
    }
    $valores = array_map(fn($i) => (int) $i['valor'], $itens);
    $max     = max($valores);
    $soma    = array_sum($valores);

    echo '<div class="barras">';
    foreach ($itens as $item) {
        $valor   = (int) $item['valor'];
        $largura = $max > 0 ? round($valor / $max * 100, 1) : 0;
        $pct     = $soma > 0 ? round($valor / $soma * 100) : 0;
        $destaque = ($max > 0 && $valor === $max) ? ' destaque' : '';

        echo '<div class="barra-linha">'
           . '<span class="barra-rotulo">' . e($item['rotulo']) . '</span>'
           . '<span class="barra-trilho"><span class="barra-preenchimento' . $destaque . '" style="width:' . $largura . '%"></span></span>'
           . '<span class="barra-valor">' . $valor . e($sufixo) . ' <small>(' . $pct . '%)</small></span>'
           . '</div>';
    }
    echo '</div>';
}

/**
 * Gráfico de rosca. $itens = [['rotulo' => 'Ativo', 'valor' => 10, 'cor' => '#4ade80'], ...]
 */
function renderizar_donut(array $itens, string $numeroCentro, string $textoCentro): void
{
    $total = array_sum(array_map(fn($i) => (int) $i['valor'], $itens));
    $partes = [];
    $acumulado = 0;
    foreach ($itens as $item) {
        $inicio = $acumulado;
        $acumulado += $total > 0 ? ((int) $item['valor']) / $total * 100 : 0;
        $partes[] = $item['cor'] . ' ' . round($inicio, 2) . '% ' . round($acumulado, 2) . '%';
    }
    $gradiente = $total > 0 ? implode(', ', $partes) : '#2c2c2c 0% 100%';

    echo '<div class="donut-wrap">';
    echo '<div class="donut" style="background: conic-gradient(' . e($gradiente) . ');">';
    echo '<span class="donut-centro"><strong>' . e($numeroCentro) . '</strong><small>' . e($textoCentro) . '</small></span>';
    echo '</div><ul class="legenda">';
    foreach ($itens as $item) {
        echo '<li><span class="legenda-cor" style="background:' . e($item['cor']) . '"></span>'
           . e($item['rotulo']) . ': <strong>' . (int) $item['valor'] . '</strong></li>';
    }
    echo '</ul></div>';
}
