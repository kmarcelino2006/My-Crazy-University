<?php
/**
 * Cabeçalho comum a todas as páginas.
 * Antes de incluir, defina $titulo e (opcionalmente) $pagina_atual.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funcoes.php';

$titulo       = $titulo ?? 'Academia Vila Belmiro de Formação';
$pagina_atual = $pagina_atual ?? '';

function link_menu(string $chave, string $atual, string $href, string $texto): string
{
    $classe = $chave === $atual ? ' class="ativo"' : '';
    return '<a' . $classe . ' href="' . BASE_URL . '/' . $href . '">' . $texto . '</a>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Academia Vila Belmiro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/escudo-santos.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-conteudo">
        <a class="marca" href="<?= BASE_URL ?>/index.php">
            <img class="marca-escudo" src="<?= BASE_URL ?>/assets/img/escudo-santos.png" alt="Escudo">
            <span class="marca-texto">
                <strong>Academia Vila Belmiro</strong>
                <small>de Formação</small>
            </span>
        </a>
        <nav class="menu">
            <?= link_menu('inicio', $pagina_atual, 'index.php', 'Início') ?>
            <?= link_menu('dashboard', $pagina_atual, 'dashboard.php', 'Dashboard') ?>
            <?= link_menu('institucional', $pagina_atual, 'institucional.php', 'Instituição') ?>
            <?= link_menu('atletas', $pagina_atual, 'atletas/listar.php', 'Atletas') ?>
            <?= link_menu('cursos', $pagina_atual, 'cursos/listar.php', 'Cursos') ?>
            <?= link_menu('vestibular', $pagina_atual, 'vestibular/index.php', 'Vestibular') ?>
        </nav>
    </div>
</header>
<main class="container conteudo">
<?php exibir_flash(); ?>
