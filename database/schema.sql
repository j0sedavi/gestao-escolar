CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  nivel_acesso VARCHAR(30) NOT NULL DEFAULT 'administrador',
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alunos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  data_nascimento DATE NOT NULL,
  cpf VARCHAR(14) NOT NULL UNIQUE,
  telefone VARCHAR(20) NULL,
  endereco VARCHAR(255) NULL,
  nome_responsavel VARCHAR(150) NOT NULL,
  telefone_responsavel VARCHAR(20) NULL,
  status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS professores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  cpf VARCHAR(14) NOT NULL UNIQUE,
  telefone VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  disciplina VARCHAR(100) NOT NULL,
  status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS turmas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  ano_letivo YEAR NOT NULL,
  turno ENUM('manha', 'tarde', 'noite', 'integral') NOT NULL,
  sala VARCHAR(50) NOT NULL,
  status ENUM('ativa', 'inativa') NOT NULL DEFAULT 'ativa',
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matriculas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  aluno_id INT UNSIGNED NOT NULL,
  turma_id INT UNSIGNED NOT NULL,
  data_matricula DATE NOT NULL,
  status ENUM('ativa', 'cancelada') NOT NULL DEFAULT 'ativa',
  CONSTRAINT fk_matriculas_aluno FOREIGN KEY (aluno_id) REFERENCES alunos (id) ON DELETE CASCADE,
  CONSTRAINT fk_matriculas_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE,
  UNIQUE KEY uq_matricula_ativa (aluno_id, turma_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  aluno_id INT UNSIGNED NOT NULL,
  turma_id INT UNSIGNED NOT NULL,
  disciplina VARCHAR(100) NOT NULL,
  nota_1 DECIMAL(4,2) NOT NULL DEFAULT 0,
  nota_2 DECIMAL(4,2) NOT NULL DEFAULT 0,
  nota_3 DECIMAL(4,2) NOT NULL DEFAULT 0,
  nota_4 DECIMAL(4,2) NOT NULL DEFAULT 0,
  media DECIMAL(4,2) NOT NULL DEFAULT 0,
  situacao ENUM('Aprovado', 'Recuperacao', 'Reprovado') NOT NULL DEFAULT 'Reprovado',
  CONSTRAINT fk_notas_aluno FOREIGN KEY (aluno_id) REFERENCES alunos (id) ON DELETE CASCADE,
  CONSTRAINT fk_notas_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE,
  UNIQUE KEY uq_nota_aluno_turma_disciplina (aluno_id, turma_id, disciplina)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS frequencias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  aluno_id INT UNSIGNED NOT NULL,
  turma_id INT UNSIGNED NOT NULL,
  data_aula DATE NOT NULL,
  presente TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_frequencias_aluno FOREIGN KEY (aluno_id) REFERENCES alunos (id) ON DELETE CASCADE,
  CONSTRAINT fk_frequencias_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE,
  UNIQUE KEY uq_frequencia_aluno_turma_data (aluno_id, turma_id, data_aula)
) ENGINE=InnoDB;

CREATE INDEX idx_alunos_nome ON alunos (nome);
CREATE INDEX idx_alunos_cpf ON alunos (cpf);
CREATE INDEX idx_professores_nome ON professores (nome);
CREATE INDEX idx_professores_disciplina ON professores (disciplina);
CREATE INDEX idx_turmas_nome ON turmas (nome);
CREATE INDEX idx_matriculas_status ON matriculas (status);
CREATE INDEX idx_notas_disciplina ON notas (disciplina);
CREATE INDEX idx_frequencias_data ON frequencias (data_aula);
