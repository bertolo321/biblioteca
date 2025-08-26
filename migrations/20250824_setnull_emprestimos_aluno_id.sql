-- Ajuste de FK para permitir exclusão de aluno quando restarem apenas empréstimos devolvidos
-- 1) Permite NULL em emprestimos.aluno_id
-- 2) Altera a FK para ON DELETE SET NULL (e mantém ON UPDATE CASCADE)
-- Obs.: Continua proibido excluir aluno com empréstimos EM ABERTO (regra no controller).

ALTER TABLE emprestimos
  MODIFY aluno_id INT NULL;

ALTER TABLE emprestimos
  DROP FOREIGN KEY emprestimos_ibfk_1;

ALTER TABLE emprestimos
  ADD CONSTRAINT emprestimos_ibfk_1
    FOREIGN KEY (aluno_id) REFERENCES alunos(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE;
