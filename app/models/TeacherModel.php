<?php

declare(strict_types=1);

namespace App\Models;

final class TeacherModel extends BaseModel
{
    public function getAll(?string $search = null): array
    {
        $sql = 'SELECT * FROM professores';
        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE nome LIKE :search OR cpf LIKE :search OR disciplina LIKE :search';
            $params['search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY nome ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function getActive(): array
    {
        $statement = $this->db->query("SELECT id, nome, disciplina FROM professores WHERE status = 'ativo' ORDER BY nome ASC");
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM professores WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function cpfExists(string $cpf, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM professores WHERE cpf = :cpf';
        $params = ['cpf' => $cpf];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO professores (nome, cpf, telefone, email, disciplina, status)
                VALUES (:nome, :cpf, :telefone, :email, :disciplina, :status)';

        $statement = $this->db->prepare($sql);
        $statement->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE professores
                SET nome = :nome,
                    cpf = :cpf,
                    telefone = :telefone,
                    email = :email,
                    disciplina = :disciplina,
                    status = :status
                WHERE id = :id';

        $statement = $this->db->prepare($sql);
        $statement->execute($data + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM professores WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
