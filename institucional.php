<?php
/**
 * Página institucional - Academia Vila Belmiro de Formação.
 * Todo o conteúdo é fictício, criado para o projeto My Crazy University.
 */
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$cursos = $pdo->query('SELECT nome FROM cursos ORDER BY nome')->fetchAll(PDO::FETCH_COLUMN);

$titulo       = 'Instituição';
$pagina_atual = 'institucional';
require __DIR__ . '/includes/header.php';
?>
<div class="faixa-imagem" style="--img: url('<?= BASE_URL ?>/assets/img/torcida-bandeirao.jpg');"><h1>Sobre a Academia</h1></div>

<section class="secao texto-largo">
    <h2>Nossa história</h2>
    <p>A Academia Vila Belmiro de Formação nasceu da ideia de que nenhum jovem precisa escolher entre o sonho do futebol e o diploma. Fundada por um grupo fictício de ex-atletas e professores da Baixada Santista, a academia começou com uma sala de aula improvisada ao lado do campo de treino.</p>
    <p>Com o tempo, a proposta cresceu: hoje atende atletas das categorias de base, jogadores profissionais e qualquer pessoa do universo do futebol que queira se profissionalizar fora das quatro linhas.</p>
</section>

<section class="secao">
    <h2>Missão, visão e valores</h2>
    <div class="grade">
        <article class="card"><h3>Missão</h3><p>Oferecer educação superior de qualidade, adaptada à rotina de atletas, formando profissionais completos para dentro e fora de campo.</p></article>
        <article class="card"><h3>Visão</h3><p>Ser referência em formação acadêmica esportiva, mostrando que estudo e alto rendimento caminham juntos.</p></article>
        <article class="card"><h3>Valores</h3><p>Disciplina, respeito, trabalho em equipe, superação, ética e compromisso com o futuro de cada aluno.</p></article>
    </div>
</section>

<section class="secao">
    <h2>Estrutura e unidades</h2>
    <div class="grade">
        <article class="card com-foto">
            <img src="<?= BASE_URL ?>/assets/img/estadio-noite.jpg" alt="Estádio à noite com a torcida">
            <div class="corpo"><h3>Unidade Vila Belmiro</h3><p>Sede com salas de aula, biblioteca esportiva, laboratório de análise de desempenho e sala de estudos para atletas.</p></div>
        </article>
        <article class="card com-foto">
            <img src="<?= BASE_URL ?>/assets/img/nucleo-meninos-da-vila.jpg" alt="Fachada do núcleo de treino">
            <div class="corpo"><h3>Núcleo de Treino</h3><p>Unidade de apoio com campos, academia e fisioterapia, onde também acontecem aulas práticas.</p></div>
        </article>
        <article class="card com-foto">
            <img src="<?= BASE_URL ?>/assets/img/campus-online.jpg" alt="Espaço de treino com o escudo na parede">
            <div class="corpo"><h3>Campus Online</h3><p>Plataforma para estudar durante concentrações e viagens para jogos.</p></div>
        </article>
    </div>
</section>

<section class="secao">
    <h2>Cursos oferecidos</h2>
    <div class="grade">
        <?php foreach ($cursos as $nome): ?>
            <article class="card"><h3><?= e($nome) ?></h3></article>
        <?php endforeach; ?>
    </div>
    <p style="margin-top:16px"><a class="btn btn-claro" href="<?= BASE_URL ?>/cursos/listar.php">Ver detalhes dos cursos</a></p>
</section>

<section class="secao">
    <h2>Professores (fictícios)</h2>
    <div class="grade">
        <article class="card"><h3>Prof. Dr. Antônio Marques</h3><p>Coordenador de Gestão Esportiva. Ex-diretor de um clube imaginário da Baixada.</p></article>
        <article class="card"><h3>Profa. Dra. Helena Sampaio</h3><p>Psicologia do Esporte. Pesquisa pressão, foco e carreira de jovens atletas.</p></article>
        <article class="card"><h3>Prof. Ricardo Alvarenga</h3><p>Análise de Desempenho e Scout. Apaixonado por dados e vídeo de jogo.</p></article>
        <article class="card"><h3>Profa. Camila Duarte</h3><p>Nutrição Esportiva. Foca em alimentação para rendimento e recuperação.</p></article>
    </div>
</section>

<section class="secao">
    <h2>Curiosidades</h2>
    <ul class="lista-curiosidades">
        <li>Todo formando recebe o "Diploma Alvinegro", entregue em um campo de futebol.</li>
        <li>Na semana de provas, os treinos são ajustados para que ninguém perca avaliação.</li>
        <li>O "Dia do Passe Certo" reúne alunos e professores em um torneio de futebol de salão.</li>
        <li>A biblioteca tem uma estante só de livros sobre tática e história do futebol.</li>
    </ul>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
