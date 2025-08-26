CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca;
CREATE TABLE IF NOT EXISTS alunos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150),
  gsm VARCHAR(20) UNIQUE,
  turma_ano ENUM('6º','7º','8º','9º','1º','2º','3º') NOT NULL DEFAULT '6º',
  turma_letra ENUM('A','B','C','D','E') NOT NULL DEFAULT 'A',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_alunos_nome (nome)
);
CREATE TABLE IF NOT EXISTS livros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200) NOT NULL,
  autor VARCHAR(150) NOT NULL,
  editora VARCHAR(120),
  ano_publicacao INT,
  isbn VARCHAR(20),
  exemplares_totais INT NOT NULL DEFAULT 1,
  exemplares_disponiveis INT NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_livros_titulo (titulo)
);
CREATE TABLE IF NOT EXISTS emprestimos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  aluno_id INT NOT NULL,
  livro_id INT NOT NULL,
  data_emprestimo DATE NOT NULL,
  data_prevista_devolucao DATE NOT NULL,
  data_devolucao DATE DEFAULT NULL,
  status ENUM('aberto','devolvido') DEFAULT 'aberto',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_status (status),
  INDEX idx_prevista (data_prevista_devolucao)
);