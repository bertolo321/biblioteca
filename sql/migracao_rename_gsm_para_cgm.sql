-- Renomear coluna GSM para CGM na tabela alunos
-- Ajuste o tipo se o seu for diferente de VARCHAR(50)
ALTER TABLE alunos CHANGE COLUMN gsm cgm VARCHAR(50) NOT NULL;

-- Se existia UNIQUE(gsm), o índice será mantido após o CHANGE.
-- Caso queira garantir unicidade explicitamente:
ALTER TABLE alunos ADD UNIQUE KEY uniq_alunos_cgm (cgm);
