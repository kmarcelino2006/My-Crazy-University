<?php
/**
 * Coleta e validação dos dados do formulário de cursos.
 */

function coletar_curso(array $origem): array
{
    return [
        'nome'          => limpar_texto($origem['nome'] ?? ''),
        'area'          => limpar_texto($origem['area'] ?? ''),
        'carga_horaria' => limpar_texto($origem['carga_horaria'] ?? ''),
        'descricao'     => limpar_texto($origem['descricao'] ?? ''),
    ];
}

/** Retorna um array de mensagens de erro (vazio quando os dados são válidos). */
function validar_curso(PDO $pdo, array $d, ?int $id = null): array
{
    $erros = [];

    validar_obrigatorio($d['nome'], 'Nome', $erros);
    validar_tamanho($d['nome'], 'Nome', 100, $erros);

    validar_obrigatorio($d['area'], 'Área', $erros);
    validar_tamanho($d['area'], 'Área', 60, $erros);

    if ($d['carga_horaria'] === '') {
        $erros[] = 'O campo Carga horária é obrigatório.';
    } else {
        validar_inteiro_positivo($d['carga_horaria'], 'Carga horária', $erros);
        if (ctype_digit($d['carga_horaria']) && (int) $d['carga_horaria'] > 10000) {
            $erros[] = 'A carga horária deve ser no máximo 10000 horas.';
        }
    }

    validar_tamanho($d['descricao'], 'Descrição', 1000, $erros);

    // Nome de curso não pode se repetir
    if ($d['nome'] !== '' && mb_strlen($d['nome']) <= 100) {
        $sql = 'SELECT COUNT(*) FROM cursos WHERE nome = :nome';
        if ($id !== null) {
            $sql .= ' AND id <> :id';
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $d['nome'], PDO::PARAM_STR);
        if ($id !== null) {
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        }
        $stmt->execute();
        if ((int) $stmt->fetchColumn() > 0) {
            $erros[] = 'Já existe um curso com esse nome.';
        }
    }

    return $erros;
}
