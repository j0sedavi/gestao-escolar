<?php

declare(strict_types=1);

namespace App\Models;

final class UserModel extends BaseModel
{
    public function findByUsername(string $username): ?array
    {
        $sql = 'SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute(['usuario' => $username]);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }
}
