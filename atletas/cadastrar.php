<?php
/**
 * Cadastro de atleta (INSERT).
 * Fluxo: formulário -> POST -> coletar -> validar -> INSERT com prepared statement.
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_atleta.php';

$erros = [];
$dados = [
    'nome' => '', 'email' => '', 'data_nascimento' => '',
    'categoria' => '', 'posicao' => '', 'curso_id' => '', 'status' => 'Ativo',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = coletar_atleta($_POST);
    $erros = validar_atleta($pdo, $dados);

    if (!$erros) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO atletas (nome, email, data_nascimento, categoria, posicao, curso_id, status)
                 VALUES (:nome, :email, :data_nascimento, :categoria, :posicao, :curso_id, :status)'
            );
            $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $dados['email'], PDO::PARAM_STR);
            $stmt->bindValue(':data_nascimento', $dados['data_nascimento'], PDO::PARAM_STR);
            $stmt->bindValue(':categoria', $dados['categoria'], PDO::PARAM_STR);
            $stmt->bindValue(':posicao', $dados['posicao'], PDO::PARAM_STR);
            $stmt->bindValue(':curso_id', (int) $dados['curso_id'], PDO::PARAM_INT);
            $stmt->bindValue(':status', $dados['status'], PDO::PARAM_STR);
            $stmt->execute();

            definir_flash('sucesso', 'Atleta cadastrado com sucesso!');
            redirecionar('atletas/listar.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = 'Não foi possível salvar o atleta. Tente novamente.';
        }
    }
}

$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();

$titulo       = 'Novo atleta';
$pagina_atual = 'atletas';
$action       = BASE_URL . '/atletas/cadastrar.php';
$textoBotao   = 'Cadastrar atleta';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina"><h1>Novo atleta</h1></div>
<?php require __DIR__ . '/../includes/form_atleta.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
