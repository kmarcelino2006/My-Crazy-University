<?php
/**
 * Cadastro de curso (INSERT).
 * Fluxo: formulário -> POST -> coletar -> validar -> INSERT com prepared statement.
 */
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/regras_curso.php';

$erros = [];
$dados = ['nome' => '', 'area' => '', 'carga_horaria' => '', 'descricao' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = coletar_curso($_POST);
    $erros = validar_curso($pdo, $dados);

    if (!$erros) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO cursos (nome, area, carga_horaria, descricao)
                 VALUES (:nome, :area, :carga_horaria, :descricao)'
            );
            $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->bindValue(':area', $dados['area'], PDO::PARAM_STR);
            $stmt->bindValue(':carga_horaria', (int) $dados['carga_horaria'], PDO::PARAM_INT);
            $stmt->bindValue(':descricao', $dados['descricao'] !== '' ? $dados['descricao'] : null,
                $dados['descricao'] !== '' ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->execute();

            definir_flash('sucesso', 'Curso cadastrado com sucesso!');
            redirecionar('cursos/listar.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = 'Não foi possível salvar o curso. Tente novamente.';
        }
    }
}

$titulo       = 'Novo curso';
$pagina_atual = 'cursos';
$action       = BASE_URL . '/cursos/cadastrar.php';
$textoBotao   = 'Cadastrar curso';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecalho-pagina"><h1>Novo curso</h1></div>
<?php require __DIR__ . '/../includes/form_curso.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
