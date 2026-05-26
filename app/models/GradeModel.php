<?php

declare(strict_types=1);

namespace App\Models;

final class GradeModel extends BaseModel
{
    public function getAll(?int $studentId = null, ?int $classId = null): array
    {
        $sql = 'SELECT
                    notas.*,
                    alunos.nome AS aluno_nome,
                    turmas.nome AS turma_nome,
                    turmas.ano_letivo
                FROM notas
                INNER JOIN alunos ON alunos.id = notas.aluno_id
                INNER JOIN turmas ON turmas.id = notas.turma_id
                WHERE 1 = 1';

        $params = [];

        if ($studentId !== null) {
            $sql .= ' AND notas.aluno_id = :aluno_id';
            $params['aluno_id'] = $studentId;
        }

        if ($classId !== null) {
            $sql .= ' AND notas.turma_id = :turma_id';
            $params['turma_id'] = $classId;
        }

        $sql .= ' ORDER BY alunos.nome ASC, notas.disciplina ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function getByStudent(int $studentId): array
    {
        $sql = 'SELECT
                    notas.*,
                    turmas.nome AS turma_nome,
                    turmas.ano_letivo
                FROM notas
                INNER JOIN turmas ON turmas.id = notas.turma_id
                WHERE notas.aluno_id = :aluno_id
                ORDER BY turmas.ano_letivo DESC, notas.disciplina ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute(['aluno_id' => $studentId]);

        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM notas WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function findByUniqueKeys(int $studentId, int $classId, string $discipline, ?int $ignoreId = null): ?array
    {
        $sql = 'SELECT * FROM notas WHERE aluno_id = :aluno_id AND turma_id = :turma_id AND disciplina = :disciplina';
        $params = [
            'aluno_id' => $studentId,
            'turma_id' => $classId,
            'disciplina' => $discipline,
        ];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $sql .= ' LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO notas (aluno_id, turma_id, disciplina, nota_1, nota_2, nota_3, nota_4, media, situacao)
                VALUES (:aluno_id, :turma_id, :disciplina, :nota_1, :nota_2, :nota_3, :nota_4, :media, :situacao)';
        $statement = $this->db->prepare($sql);
        $statement->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE notas
                SET aluno_id = :aluno_id,
                    turma_id = :turma_id,
                    disciplina = :disciplina,
                    nota_1 = :nota_1,
                    nota_2 = :nota_2,
                    nota_3 = :nota_3,
                    nota_4 = :nota_4,
                    media = :media,
                    situacao = :situacao
                WHERE id = :id';
        $statement = $this->db->prepare($sql);
        $statement->execute($data + ['id' => $id]);
    }
}
