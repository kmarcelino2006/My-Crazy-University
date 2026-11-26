-- =====================================================
-- Academia Vila Belmiro de Formação
-- Projeto fictício (My Crazy University) - sem vínculo oficial com o clube
-- Banco de dados: MySQL / MariaDB
-- =====================================================

CREATE DATABASE IF NOT EXISTS academia_vila_belmiro
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE academia_vila_belmiro;

DROP TABLE IF EXISTS vestibulares;
DROP TABLE IF EXISTS atletas;
DROP TABLE IF EXISTS cursos;

-- -----------------------------------------------------
-- Tabela de cursos
-- -----------------------------------------------------
CREATE TABLE cursos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    area VARCHAR(60) NOT NULL,
    carga_horaria INT UNSIGNED NOT NULL,
    descricao TEXT NULL,
    UNIQUE KEY uk_cursos_nome (nome)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Tabela de atletas (alunos)
-- -----------------------------------------------------
CREATE TABLE atletas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    data_nascimento DATE NOT NULL,
    categoria ENUM('Sub-15','Sub-17','Sub-20','Profissional') NOT NULL,
    posicao VARCHAR(40) NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    status ENUM('Ativo','Trancado','Formado') NOT NULL DEFAULT 'Ativo',
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_atletas_email (email),
    CONSTRAINT fk_atletas_curso FOREIGN KEY (curso_id)
        REFERENCES cursos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Tabela de resultados do vestibular (jogo do pênalti)
-- -----------------------------------------------------
CREATE TABLE vestibulares (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    fases_concluidas TINYINT UNSIGNED NOT NULL,
    erros TINYINT UNSIGNED NOT NULL,
    nota DECIMAL(3,1) NOT NULL,
    resultado ENUM('Aprovado','Reprovado') NOT NULL,
    data_realizacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Dados de exemplo (todos fictícios)
-- -----------------------------------------------------
INSERT INTO cursos (nome, area, carga_horaria, descricao) VALUES
('Gestão Esportiva', 'Administração', 2400, 'Administração de clubes, finanças e planejamento no esporte.'),
('Educação Física', 'Saúde', 3200, 'Formação em treinamento, fisiologia e desenvolvimento motor.'),
('Fisioterapia Esportiva', 'Saúde', 4000, 'Prevenção e recuperação de lesões em atletas.'),
('Análise de Desempenho e Scout', 'Tecnologia', 2000, 'Dados, vídeo e estatística aplicados ao futebol.'),
('Marketing Esportivo', 'Comunicação', 2200, 'Marca, patrocínio e relacionamento com torcedores.'),
('Nutrição Esportiva', 'Saúde', 3000, 'Alimentação voltada ao rendimento e à recuperação.'),
('Psicologia do Esporte', 'Saúde', 3600, 'Preparo mental, pressão e carreira do atleta.');

INSERT INTO atletas (nome, email, data_nascimento, categoria, posicao, curso_id, status) VALUES
('Rafael Mendes', 'rafael.mendes@vilabelmiro.edu', '2010-03-14', 'Sub-15', 'Goleiro', 2, 'Ativo'),
('Lucas Andrade', 'lucas.andrade@vilabelmiro.edu', '2009-07-22', 'Sub-17', 'Zagueiro', 1, 'Ativo'),
('Mateus Carvalho', 'mateus.carvalho@vilabelmiro.edu', '2008-11-05', 'Sub-17', 'Lateral', 4, 'Ativo'),
('Pedro Henrique Lima', 'pedro.lima@vilabelmiro.edu', '2007-01-30', 'Sub-20', 'Meia', 5, 'Ativo'),
('Gabriel Torres', 'gabriel.torres@vilabelmiro.edu', '2006-09-18', 'Sub-20', 'Atacante', 1, 'Trancado'),
('Thiago Nascimento', 'thiago.nascimento@vilabelmiro.edu', '2010-05-09', 'Sub-15', 'Volante', 6, 'Ativo'),
('Enzo Barbosa', 'enzo.barbosa@vilabelmiro.edu', '2009-12-02', 'Sub-17', 'Atacante', 2, 'Ativo'),
('Davi Souza', 'davi.souza@vilabelmiro.edu', '2007-04-27', 'Sub-20', 'Zagueiro', 3, 'Ativo'),
('Bruno Figueiredo', 'bruno.figueiredo@vilabelmiro.edu', '2001-08-11', 'Profissional', 'Meia', 7, 'Ativo'),
('Caio Ribeiro', 'caio.ribeiro@vilabelmiro.edu', '1999-02-16', 'Profissional', 'Lateral', 1, 'Ativo'),
('Vinícius Rocha', 'vinicius.rocha@vilabelmiro.edu', '1998-10-03', 'Profissional', 'Goleiro', 4, 'Formado'),
('Samuel Pereira', 'samuel.pereira@vilabelmiro.edu', '2010-06-21', 'Sub-15', 'Atacante', 2, 'Ativo'),
('Leonardo Martins', 'leonardo.martins@vilabelmiro.edu', '2009-03-08', 'Sub-17', 'Volante', 6, 'Ativo'),
('Henrique Duarte', 'henrique.duarte@vilabelmiro.edu', '2008-08-25', 'Sub-17', 'Meia', 5, 'Ativo'),
('Igor Teixeira', 'igor.teixeira@vilabelmiro.edu', '2006-12-12', 'Sub-20', 'Lateral', 3, 'Ativo'),
('Felipe Araújo', 'felipe.araujo@vilabelmiro.edu', '2007-07-07', 'Sub-20', 'Atacante', 4, 'Trancado'),
('Otávio Campos', 'otavio.campos@vilabelmiro.edu', '2010-10-19', 'Sub-15', 'Zagueiro', 7, 'Ativo'),
('Renan Cardoso', 'renan.cardoso@vilabelmiro.edu', '2000-01-24', 'Profissional', 'Volante', 1, 'Ativo'),
('Yuri Moreira', 'yuri.moreira@vilabelmiro.edu', '2009-09-30', 'Sub-17', 'Goleiro', 2, 'Ativo'),
('Diego Farias', 'diego.farias@vilabelmiro.edu', '2007-05-15', 'Sub-20', 'Meia', 6, 'Ativo'),
('Murilo Batista', 'murilo.batista@vilabelmiro.edu', '2010-02-28', 'Sub-15', 'Lateral', 5, 'Ativo'),
('André Luiz Gomes', 'andre.gomes@vilabelmiro.edu', '2002-11-13', 'Profissional', 'Zagueiro', 3, 'Ativo'),
('Joaquim Pinto', 'joaquim.pinto@vilabelmiro.edu', '2008-06-06', 'Sub-17', 'Atacante', 4, 'Ativo'),
('Wesley Costa', 'wesley.costa@vilabelmiro.edu', '2006-03-20', 'Sub-20', 'Goleiro', 1, 'Formado');

INSERT INTO vestibulares (nome, email, fases_concluidas, erros, nota, resultado) VALUES
('Carlos Eduardo Lima', 'carlos.lima@exemplo.com', 5, 0, 10.0, 'Aprovado'),
('Marina Costa', 'marina.costa@exemplo.com', 5, 1, 8.0, 'Aprovado'),
('Rodrigo Alves', 'rodrigo.alves@exemplo.com', 5, 3, 4.0, 'Reprovado'),
('Beatriz Moura', 'beatriz.moura@exemplo.com', 3, 5, 0.0, 'Reprovado');
