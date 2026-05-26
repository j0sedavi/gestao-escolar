<?php

declare(strict_types=1);

namespace App\Models;

final class EnrollmentModel extends BaseModel
{
    public function getAll(?int $studentId = null, ?int $classId = null, ?string $status = null): array
    {
        $sql = 'SELECT
                    matriculas.*,
                    alunos.nome AS aluno_nome,
                    alunos.cpf AS aluno_cpf,
                    turmas.nome AS turma_nome,
                    turmas.ano_letivo,
                    turmas.turno
                FROM matriculas
                INNER JOIN alunos ON alunos.id = matriculas.aluno_id
                INNER JOIN turmas ON turmas.id = matriculas.turma_id
                WHERE 1 = 1';

        $params = [];

        if ($studentId !== null) {
            $sql .= ' AND matriculas.aluno_id = :aluno_id';
            $params['aluno_id'] = $studentId;
        }

        if ($classId !== null) {
            $sql .= ' AND matriculas.turma_id = :turma_id';
            $params['turma_id'] = $classId;
        }

        if ($status !== null && $status !== '') {
            $sql .= ' AND matriculas.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY matriculas.data_matricula DESC, alunos.nome ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function getActiveByClass(int $classId): array
    {
        $sql = 'SELECT
                    matriculas.*,
                    alunos.nome AS aluno_nome,
                    alunos.cpf AS aluno_cpf
                FROM matriculas
                INNER JOIN alunos ON alunos.id = matriculas.aluno_id
                WHERE matriculas.turma_id = :turma_id
                  AND matriculas.status = :status
                ORDER BY alunos.nome ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            'turma_id' => $classId,
            'status' => 'ativa',
        ]);

        return $statement->fetchAll();
    }

    public function getActiveByStudent(int $studentId): array
    {
        $sql = 'SELECT
                    matriculas.*,
                    turmas.nome AS turma_nome,
                    turmas.ano_letivo,
                    turmas.turno
                FROM matriculas
                INNER JOIN turmas ON turmas.id = matriculas.turma_id
                WHERE matriculas.aluno_id = :aluno_id
                  AND matriculas.status = :status
                ORDER BY matriculas.data_matricula DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            'aluno_id' => $studentId,
            'status' => 'ativa',
        ]);

        return $statement->fetchAll();
    }

    public function getActiveOnly(): array
    {
        return $this->getAll(null, null, 'ativa');
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM matriculas WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function findByStudentAndClass(int $studentId, int $classId): ?array
    {
        $sql = 'SELECT * FROM matriculas WHERE aluno_id = :aluno_id AND turma_id = :turma_id LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'aluno_id' => $studentId,
            'turma_id' => $classId,
        ]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function createOrReactivate(array $data): void
    {
        $existing = $this->findByStudentAndClass((int) $data['aluno_id'], (int) $data['turma_id']);

        if ($existing !== null) {
            $sql = 'UPDATE matriculas
                    SET data_matricula = :data_matricula, status = :status
                    WHERE id = :id';
            $statement = $this->db->prepare($sql);
            $statement->execute([
                'data_matricula' => $data['data_matricula'],
                'status' => $data['status'],
                'id' => $existing['id'],
            ]);
            return;
        }

        $sql = 'INSERT INTO matriculas (aluno_id, turma_id, data_matricula, status)
                VALUES (:aluno_id, :turma_id, :data_matricula, :status)';
        $statement = $this->db->prepare($sql);
        $statement->execute($data);
    }

    public function cancel(int $id): void
    {
        $statement = $this->db->prepare("UPDATE matriculas SET status = 'cancelada' WHERE id = :id");
        $statement->execute(['id' => $id]);
    }
}
