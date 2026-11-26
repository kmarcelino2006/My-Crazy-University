<?php
/**
 * Configurações gerais do projeto.
 * Ajuste estes valores conforme o seu ambiente (XAMPP, por exemplo).
 */

// Dados de conexão com o MySQL
const DB_HOST    = 'localhost';
const DB_NAME    = 'academia_vila_belmiro';
const DB_USER    = 'root';
const DB_PASS    = '';          // no XAMPP padrão a senha do root é vazia
const DB_CHARSET = 'utf8mb4';

// Caminho do projeto no navegador (nome da pasta dentro de htdocs).
// Exemplo: http://localhost/academia-vila-belmiro/  ->  '/academia-vila-belmiro'
const BASE_URL = '/academia-vila-belmiro';

// Quantidade de registros por página nas listagens
const ITENS_POR_PAGINA = 8;

// Quantidade de cursos por página na listagem de cursos
const ITENS_POR_PAGINA_CURSOS = 5;
