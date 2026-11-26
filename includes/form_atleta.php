<?php
/**
 * Formulário de atleta (usado em cadastrar.php e editar.php).
 * Variáveis esperadas: $dados, $erros, $cursos, $action, $textoBotao
 */
exibir_erros($erros);
?>
<form class="formulario" method="post" action="<?= e($action) ?>" novalidate>
    <div class="campo">
        <label for="nome">Nome completo *</label>
        <input type="text" id="nome" name="nome" maxlength="120" value="<?= e($dados['nome']) ?>">
    </div>
    <div class="campo">
        <label for="email">E-mail *</label>
        <input type="email" id="email" name="email" maxlength="120" value="<?= e($dados['email']) ?>">
    </div>
    <div class="campo">
        <label for="data_nascimento">Data de nascimento *</label>
        <input type="date" id="data_nascimento" name="data_nascimento" max="<?= date('Y-m-d') ?>" value="<?= e($dados['data_nascimento']) ?>">
    </div>
    <div class="campo">
        <label for="categoria">Categoria *</label>
        <select id="categoria" name="categoria">
            <option value="">Selecione...</option>
            <?php foreach (categorias() as $op): ?>
                <option value="<?= e($op) ?>" <?= $dados['categoria'] === $op ? 'selected' : '' ?>><?= e($op) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="posicao">Posição *</label>
        <select id="posicao" name="posicao">
            <option value="">Selecione...</option>
            <?php foreach (posicoes() as $op): ?>
                <option value="<?= e($op) ?>" <?= $dados['posicao'] === $op ? 'selected' : '' ?>><?= e($op) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="curso_id">Curso *</label>
        <select id="curso_id" name="curso_id">
            <option value="">Selecione...</option>
            <?php foreach ($cursos as $c): ?>
                <option value="<?= e($c['id']) ?>" <?= (string) $dados['curso_id'] === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="">Selecione...</option>
            <?php foreach (status_lista() as $op): ?>
                <option value="<?= e($op) ?>" <?= $dados['status'] === $op ? 'selected' : '' ?>><?= e($op) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="acoes-form">
        <button type="submit" class="btn"><?= e($textoBotao) ?></button>
        <a class="btn btn-claro" href="<?= BASE_URL ?>/atletas/listar.php">Cancelar</a>
    </div>
</form>
