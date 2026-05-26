<?php

declare(strict_types=1);

namespace App\Models;

final class AttendanceModel extends BaseModel
{
    public function getAll(?int $studentId = null, ?int $classId = null): array
    {
        $sql = 'SELECT
                    frequencias.*,
                    alunos.nome AS aluno_nome,
                    turmas.nome AS turma_nome,
                    turmas.ano_letivo
                FROM frequencias
                INNER JOIN alunos ON alunos.id = frequencias.aluno_id
                INNER JOIN turmas ON turmas.id = frequencias.turma_id
                WHERE 1 = 1';

        $params = [];

        if ($studentId !== null) {
            $sql .= ' AND frequencias.aluno_id = :aluno_id';
            $params['aluno_id'] = $studentId;
        }

        if ($classId !== null) {
            $sql .= ' AND frequencias.turma_id = :turma_id';
            $params['turma_id'] = $classId;
        }

        $sql .= ' ORDER BY frequencias.data_aula DESC, alunos.nome ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function getByStudent(int $studentId): array
    {
        $sql = 'SELECT
                    frequencias.*,
                    turmas.nome AS turma_nome,
                    turmas.ano_letivo
                FROM frequencias
                INNER JOIN turmas ON turmas.id = frequencias.turma_id
                WHERE frequencias.aluno_id = :aluno_id
                ORDER BY frequencias.data_aula DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute(['aluno_id' => $studentId]);

        return $statement->fetchAll();
    }

    public function upsert(array $data): void
    {
        $sql = 'INSERT INTO frequencias (aluno_id, turma_id, data_aula, presente)
                VALUES (:aluno_id, :turma_id, :data_aula, :presente)
                ON DUPLICATE KEY UPDATE presente = VALUES(presente)';

        $statement = $this->db->prepare($sql);
        $statement->execute($data);
    }
}
