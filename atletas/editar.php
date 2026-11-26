<?php
/**
 * Edição de atleta (SELECT por ID -> preenche formulário -> valida -> UPDATE).
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_atleta.php';

// 1) Identifica o registro pelo ID
$id = obter_id_url();
if ($id === null) {
    definir_flash('erro', 'Atleta inválido.');
    redirecionar('atletas/listar.php');
}

// 2) Busca os dados no banco
$stmt = $pdo->prepare('SELECT * FROM atletas WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$atleta = $stmt->fetch();

if (!$atleta) {
    definir_flash('erro', 'Atleta não encontrado.');
    redirecionar('atletas/listar.php');
}

// 3) Preenche o formulário com os dados atuais
$erros = [];
$dados = [
    'nome'            => $atleta['nome'],
    'email'           => $atleta['email'],
    'data_nascimento' => $atleta['data_nascimento'],
    'categoria'       => $atleta['categoria'],
    'posicao'         => $atleta['posicao'],
    'curso_id'        => (string) $atleta['curso_id'],
    'status'          => $atleta['status'],
];

// 4) Ao enviar: valida e executa o UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = coletar_atleta($_POST);
    $erros = validar_atleta($pdo, $dados, $id);

    if (!$erros) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE atletas
                 SET nome = :nome, email = :email, data_nascimento = :data_nascimento,
                     categoria = :categoria, posicao = :posicao, curso_id = :curso_id, status = :status
                 WHERE id = :id'
            );
            $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $dados['email'], PDO::PARAM_STR);
            $stmt->bindValue(':data_nascimento', $dados['data_nascimento'], PDO::PARAM_STR);
            $stmt->bindValue(':categoria', $dados['categoria'], PDO::PARAM_STR);
            $stmt->bindValue(':posicao', $dados['posicao'], PDO::PARAM_STR);
            $stmt->bindValue(':curso_id', (int) $dados['curso_id'], PDO::PARAM_INT);
            $stmt->bindValue(':status', $dados['status'], PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            definir_flash('sucesso', 'Atleta atualizado com sucesso!');
            redirecionar('atletas/listar.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = 'Não foi possível atualizar o atleta. Tente novamente.';
        }
    }
}

$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();

$titulo       = 'Editar atleta';
$pagina_atual = 'atletas';
$action       = BASE_URL . '/atletas/editar.php?id=' . $id;
$textoBotao   = 'Salvar alterações';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina"><h1>Editar atleta</h1></div>
<?php require __DIR__ . '/../includes/form_atleta.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
