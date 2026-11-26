<?php
/**
 * Coleta e validação dos dados do formulário de atletas.
 */

function coletar_atleta(array $origem): array
{
    return [
        'nome'            => limpar_texto($origem['nome'] ?? ''),
        'email'           => limpar_texto($origem['email'] ?? ''),
        'data_nascimento' => limpar_texto($origem['data_nascimento'] ?? ''),
        'categoria'       => limpar_texto($origem['categoria'] ?? ''),
        'posicao'         => limpar_texto($origem['posicao'] ?? ''),
        'curso_id'        => limpar_texto($origem['curso_id'] ?? ''),
        'status'          => limpar_texto($origem['status'] ?? ''),
    ];
}

/** Retorna um array de mensagens de erro (vazio quando os dados são válidos). */
function validar_atleta(PDO $pdo, array $d, ?int $id = null): array
{
    $erros = [];

    validar_obrigatorio($d['nome'], 'Nome', $erros);
    validar_tamanho($d['nome'], 'Nome', 120, $erros);

    validar_obrigatorio($d['email'], 'E-mail', $erros);
    validar_tamanho($d['email'], 'E-mail', 120, $erros);
    validar_email($d['email'], $erros);

    if ($d['data_nascimento'] === '') {
        $erros[] = 'O campo Data de nascimento é obrigatório.';
    } else {
        validar_data($d['data_nascimento'], 'Data de nascimento', $erros);
    }

    validar_opcao($d['categoria'], categorias(), 'Categoria', $erros);
    validar_opcao($d['posicao'], posicoes(), 'Posição', $erros);
    validar_opcao($d['status'], status_lista(), 'Status', $erros);

    // Curso: precisa ser um número válido e existir no banco
    $errosCurso = [];
    validar_inteiro_positivo($d['curso_id'], 'Curso', $errosCurso);
    if ($errosCurso) {
        $erros[] = 'Selecione um curso.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM cursos WHERE id = :id');
        $stmt->bindValue(':id', (int) $d['curso_id'], PDO::PARAM_INT);
        $stmt->execute();
        if ((int) $stmt->fetchColumn() === 0) {
            $erros[] = 'O curso selecionado não existe.';
        }
    }

    // E-mail não pode se repetir
    if ($d['email'] !== '' && filter_var($d['email'], FILTER_VALIDATE_EMAIL) && mb_strlen($d['email']) <= 120) {
        $sql = 'SELECT COUNT(*) FROM atletas WHERE email = :email';
        if ($id !== null) {
            $sql .= ' AND id <> :id';
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':email', $d['email'], PDO::PARAM_STR);
        if ($id !== null) {
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        }
        $stmt->execute();
        if ((int) $stmt->fetchColumn() > 0) {
            $erros[] = 'Já existe um atleta cadastrado com esse e-mail.';
        }
    }

    return $erros;
}
