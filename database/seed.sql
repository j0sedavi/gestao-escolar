INSERT INTO usuarios (nome, usuario, senha_hash, nivel_acesso)
VALUES ('Administrador do Sistema', 'admin', '$2b$12$fOVFMMydv83zus.I62Q6.uGspTiEipVJvHt8CGme9XPb1GUCaKYqm', 'administrador')
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  senha_hash = VALUES(senha_hash),
  nivel_acesso = VALUES(nivel_acesso);

INSERT IGNORE INTO alunos (nome, data_nascimento, cpf, telefone, endereco, nome_responsavel, telefone_responsavel, status)
VALUES
  ('Ana Paula Souza', '2010-03-18', '123.456.789-00', '(11) 91234-1111', 'Rua das Flores, 120', 'Maria Souza', '(11) 99888-1111', 'ativo'),
  ('Bruno Henrique Lima', '2011-07-22', '123.456.789-01', '(11) 91234-2222', 'Avenida Central, 89', 'Carlos Lima', '(11) 99888-2222', 'ativo'),
  ('Camila Ferreira Rocha', '2009-11-05', '123.456.789-02', '(11) 91234-3333', 'Travessa da Paz, 45', 'Juliana Rocha', '(11) 99888-3333', 'ativo');

INSERT IGNORE INTO professores (nome, cpf, telefone, email, disciplina, status)
VALUES
  ('Marcos Oliveira', '987.654.321-00', '(11) 92222-1111', 'marcos.oliveira@escola.local', 'Matematica', 'ativo'),
  ('Patricia Gomes', '987.654.321-01', '(11) 92222-2222', 'patricia.gomes@escola.local', 'Portugues', 'ativo'),
  ('Rita Silva', '987.654.321-02', '(11) 92222-3333', 'rita.silva@escola.local', 'Historia', 'ativo');

INSERT IGNORE INTO turmas (nome, ano_letivo, turno, sala, status)
VALUES
  ('6 Ano A', 2026, 'manha', 'Sala 01', 'ativa'),
  ('7 Ano B', 2026, 'tarde', 'Sala 04', 'ativa'),
  ('8 Ano A', 2026, 'manha', 'Sala 07', 'ativa');

INSERT IGNORE INTO matriculas (aluno_id, turma_id, data_matricula, status)
VALUES
  (1, 1, '2026-01-15', 'ativa'),
  (2, 1, '2026-01-15', 'ativa'),
  (3, 2, '2026-01-16', 'ativa');

INSERT IGNORE INTO notas (aluno_id, turma_id, disciplina, nota_1, nota_2, nota_3, nota_4, media, situacao)
VALUES
  (1, 1, 'Matematica', 7.5, 8.0, 6.5, 7.0, 7.25, 'Aprovado'),
  (2, 1, 'Portugues', 6.0, 5.5, 6.5, 5.0, 5.75, 'Recuperacao'),
  (3, 2, 'Historia', 4.0, 5.0, 4.5, 5.0, 4.63, 'Reprovado');

INSERT IGNORE INTO frequencias (aluno_id, turma_id, data_aula, presente)
VALUES
  (1, 1, '2026-02-10', 1),
  (2, 1, '2026-02-10', 0),
  (3, 2, '2026-02-10', 1);
