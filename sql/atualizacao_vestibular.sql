-- =====================================================
-- Atualização: adiciona a tabela do vestibular
-- Use este arquivo se você JÁ importou o banco.sql antes.
-- (Quem importar o banco.sql novo não precisa deste arquivo.)
-- =====================================================

USE academia_vila_belmiro;

CREATE TABLE IF NOT EXISTS vestibulares (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    fases_concluidas TINYINT UNSIGNED NOT NULL,
    erros TINYINT UNSIGNED NOT NULL,
    nota DECIMAL(3,1) NOT NULL,
    resultado ENUM('Aprovado','Reprovado') NOT NULL,
    data_realizacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO vestibulares (nome, email, fases_concluidas, erros, nota, resultado) VALUES
('Carlos Eduardo Lima', 'carlos.lima@exemplo.com', 5, 0, 10.0, 'Aprovado'),
('Marina Costa', 'marina.costa@exemplo.com', 5, 1, 8.0, 'Aprovado'),
('Rodrigo Alves', 'rodrigo.alves@exemplo.com', 5, 3, 4.0, 'Reprovado'),
('Beatriz Moura', 'beatriz.moura@exemplo.com', 3, 5, 0.0, 'Reprovado');
