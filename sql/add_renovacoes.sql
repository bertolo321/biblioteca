-- Adiciona a coluna 'renovacoes' se ainda não existir
ALTER TABLE emprestimos ADD COLUMN renovacoes INT NOT NULL DEFAULT 0;