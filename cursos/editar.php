<?php
/**
 * Edição de curso (SELECT por ID -> preenche formulário -> valida -> UPDATE).
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_curso.php';

// 1) Identifica o registro pelo ID
$id = obter_id_url();
if ($id === null) {
    definir_flash('erro', 'Curso inválido.');
    redirecionar('cursos/listar.php');
}

// 2) Busca os dados no banco
$stmt = $pdo->prepare('SELECT * FROM cursos WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$curso = $stmt->fetch();

if (!$curso) {
    definir_flash('erro', 'Curso não encontrado.');
    redirecionar('cursos/listar.php');
}

// 3) Preenche o formulário com os dados atuais
$erros = [];
$dados = [
    'nome'          => $curso['nome'],
    'area'          => $curso['area'],
    'carga_horaria' => (string) $curso['carga_horaria'],
    'descricao'     => (string) $curso['descricao'],
];

// 4) Ao enviar: valida e executa o UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = coletar_curso($_POST);
    $erros = validar_curso($pdo, $dados, $id);

    if (!$erros) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE cursos
                 SET nome = :nome, area = :area, carga_horaria = :carga_horaria, descricao = :descricao
                 WHERE id = :id'
            );
            $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->bindValue(':area', $dados['area'], PDO::PARAM_STR);
            $stmt->bindValue(':carga_horaria', (int) $dados['carga_horaria'], PDO::PARAM_INT);
            $stmt->bindValue(':descricao', $dados['descricao'] !== '' ? $dados['descricao'] : null,
                $dados['descricao'] !== '' ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            definir_flash('sucesso', 'Curso atualizado com sucesso!');
            redirecionar('cursos/listar.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = 'Não foi possível atualizar o curso. Tente novamente.';
        }
    }
}

$titulo       = 'Editar curso';
$pagina_atual = 'cursos';
$action       = BASE_URL . '/cursos/editar.php?id=' . $id;
$textoBotao   = 'Salvar alterações';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina"><h1>Editar curso</h1></div>
<?php require __DIR__ . '/../includes/form_curso.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
