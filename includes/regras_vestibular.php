<?php
/**
 * Regras do vestibular (jogo do pênalti).
 *
 *  - O candidato começa com nota 10.
 *  - Cada pênalti convertido faz o candidato passar de fase (são 5 fases).
 *  - Cada pênalti perdido tira 2 pontos da nota. Nota 0 = eliminado.
 *  - Aprovado: concluiu as 5 fases com nota igual ou maior que 5.
 *
 * O PHP recalcula a nota a partir de fases e erros: nunca confia na nota enviada pelo navegador.
 */

const VEST_FASES        = 5;
const VEST_NOTA_INICIAL = 10;
const VEST_PENALIDADE   = 2;
const VEST_NOTA_MINIMA  = 5;

function coletar_vestibular(array $origem): array
{
    return [
        'nome'  => limpar_texto($origem['nome'] ?? ''),
        'email' => limpar_texto($origem['email'] ?? ''),
        'fases' => limpar_texto($origem['fases'] ?? ''),
        'erros' => limpar_texto($origem['erros'] ?? ''),
    ];
}

/** Retorna um array de mensagens de erro (vazio quando os dados são válidos). */
function validar_vestibular(array $d): array
{
    $erros = [];

    validar_obrigatorio($d['nome'], 'Nome', $erros);
    validar_tamanho($d['nome'], 'Nome', 120, $erros);

    validar_obrigatorio($d['email'], 'E-mail', $erros);
    validar_tamanho($d['email'], 'E-mail', 120, $erros);
    validar_email($d['email'], $erros);

    $maxErros = intdiv(VEST_NOTA_INICIAL, VEST_PENALIDADE);
    $fases    = filter_var($d['fases'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => VEST_FASES]]);
    $qtdErros = filter_var($d['erros'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => $maxErros]]);

    if ($fases === false || $qtdErros === false) {
        $erros[] = 'Resultado do vestibular inválido.';
    } else {
        // A prova só termina ao concluir as 5 fases OU ao zerar a nota (nunca os dois)
        $terminou = ($fases === VEST_FASES) xor ($qtdErros === $maxErros);
        if (!$terminou) {
            $erros[] = 'Resultado inválido: a prova não foi concluída.';
        }
    }

    return $erros;
}

/** Calcula nota e resultado a partir de fases concluídas e chutes errados. */
function calcular_resultado(int $fases, int $qtdErros): array
{
    $nota     = max(0, VEST_NOTA_INICIAL - VEST_PENALIDADE * $qtdErros);
    $aprovado = $fases === VEST_FASES && $nota >= VEST_NOTA_MINIMA;

    return [
        'nota'      => (float) $nota,
        'resultado' => $aprovado ? 'Aprovado' : 'Reprovado',
    ];
}
