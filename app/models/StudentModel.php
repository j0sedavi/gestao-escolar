<?php

declare(strict_types=1);

namespace App\Models;

final class StudentModel extends BaseModel
{
    public function getAll(?string $search = null): array
    {
        $sql = 'SELECT * FROM alunos';
        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE nome LIKE :search OR cpf LIKE :search';
            $params['search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY nome ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function getActive(): array
    {
        $statement = $this->db->query("SELECT id, nome, cpf FROM alunos WHERE status = 'ativo' ORDER BY nome ASC");
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM alunos WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    public function cpfExists(string $cpf, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM alunos WHERE cpf = :cpf';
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
        $sql = 'INSERT INTO alunos (nome, data_nascimento, cpf, telefone, endereco, nome_responsavel, telefone_responsavel, status)
                VALUES (:nome, :data_nascimento, :cpf, :telefone, :endereco, :nome_responsavel, :telefone_responsavel, :status)';

        $statement = $this->db->prepare($sql);
        $statement->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE alunos
                SET nome = :nome,
                    data_nascimento = :data_nascimento,
                    cpf = :cpf,
                    telefone = :telefone,
                    endereco = :endereco,
                    nome_responsavel = :nome_responsavel,
                    telefone_responsavel = :telefone_responsavel,
                    status = :status
                WHERE id = :id';

        $statement = $this->db->prepare($sql);
        $statement->execute($data + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM alunos WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
