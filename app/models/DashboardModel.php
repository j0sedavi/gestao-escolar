<?php

declare(strict_types=1);

namespace App\Models;

final class DashboardModel extends BaseModel
{
    public function getStats(): array
    {
        return [
            'students' => $this->count('alunos'),
            'teachers' => $this->count('professores'),
            'classes' => $this->count('turmas'),
            'active_enrollments' => $this->count('matriculas', "status = 'ativa'"),
        ];
    }

    private function count(string $table, ?string $condition = null): int
    {
        $sql = sprintf('SELECT COUNT(*) FROM %s', $table);

        if ($condition !== null) {
            $sql .= ' WHERE ' . $condition;
        }

        return (int) $this->db->query($sql)->fetchColumn();
    }
}
