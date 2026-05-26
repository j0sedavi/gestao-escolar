<?php

declare(strict_types=1);

namespace App\Models;

final class ClassroomModel extends BaseModel
{
    public function getAll(): array
    {
        $statement = $this->db->query('SELECT * FROM turmas ORDER BY ano_letivo DESC, nome ASC');
        return $statement->fetchAll();
    }

    public function getActive(): array
    {
        $statement = $this->db->query("SELECT id, nome, ano_letivo, turno FROM turmas WHERE status = 'ativa' ORDER BY ano_letivo DESC, nome ASC");
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM turmas WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO turmas (nome, ano_letivo, turno, sala, status)
                VALUES (:nome, :ano_letivo, :turno, :sala, :status)';

        $statement = $this->db->prepare($sql);
        $statement->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE turmas
                SET nome = :nome,
                    ano_letivo = :ano_letivo,
                    turno = :turno,
                    sala = :sala,
                    status = :status
                WHERE id = :id';

        $statement = $this->db->prepare($sql);
        $statement->execute($data + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM turmas WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
