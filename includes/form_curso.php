<?php
/**
 * Formulário de curso (usado em cadastrar.php e editar.php).
 * Variáveis esperadas: $dados, $erros, $action, $textoBotao
 */
exibir_erros($erros);
?>
<form class="formulario" method="post" action="<?= e($action) ?>" novalidate>
    <div class="campo">
        <label for="nome">Nome do curso *</label>
        <input type="text" id="nome" name="nome" maxlength="100" value="<?= e($dados['nome']) ?>">
    </div>
    <div class="campo">
        <label for="area">Área *</label>
        <input type="text" id="area" name="area" maxlength="60" value="<?= e($dados['area']) ?>" placeholder="Ex.: Saúde, Administração, Tecnologia">
    </div>
    <div class="campo">
        <label for="carga_horaria">Carga horária (horas) *</label>
        <input type="number" id="carga_horaria" name="carga_horaria" min="1" max="10000" value="<?= e($dados['carga_horaria']) ?>">
    </div>
    <div class="campo">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" maxlength="1000"><?= e($dados['descricao']) ?></textarea>
    </div>
    <div class="acoes-form">
        <button type="submit" class="btn"><?= e($textoBotao) ?></button>
        <a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Cancelar</a>
    </div>
</form>
