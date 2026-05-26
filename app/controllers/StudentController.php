<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StudentModel;

final class StudentController extends BaseController
{
    public function index(): void
    {
        $search = $this->sanitize((string) ($_GET['search'] ?? ''));
        $model = new StudentModel();

        $this->render('students.index', [
            'pageTitle' => 'Gestão de Alunos',
            'students' => $model->getAll($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $this->render('students.form', [
            'pageTitle' => 'Cadastrar Aluno',
            'student' => null,
            'formAction' => '/students/store',
        ]);
    }

    public function store(): void
    {
        $data = $this->studentPayload();
        $model = new StudentModel();

        if ($model->cpfExists($data['cpf'])) {
            $this->redirectBackWithInput('/students/create', $data, 'Ja existe um aluno cadastrado com este CPF.');
        }

        $model->create($data);
        $this->redirectWithMessage('/students', 'Aluno cadastrado com sucesso.');
    }

    public function edit(int $id): void
    {
        $model = new StudentModel();
        $student = $model->find($id);

        if ($student === null) {
            $this->redirectWithMessage('/students', 'Aluno nao encontrado.', 'error');
        }

        $this->render('students.form', [
            'pageTitle' => 'Editar Aluno',
            'student' => $student,
            'formAction' => '/students/' . $id . '/update',
        ]);
    }

    public function update(int $id): void
    {
        $data = $this->studentPayload();
        $model = new StudentModel();

        if ($model->cpfExists($data['cpf'], $id)) {
            $this->redirectBackWithInput('/students/' . $id . '/edit', $data, 'Ja existe um aluno cadastrado com este CPF.');
        }

        $model->update($id, $data);
        $this->redirectWithMessage('/students', 'Aluno atualizado com sucesso.');
    }

    public function delete(int $id): void
    {
        $model = new StudentModel();
        $model->delete($id);
        $this->redirectWithMessage('/students', 'Aluno excluido com sucesso.');
    }

    private function studentPayload(): array
    {
        $data = [
            'nome' => $this->sanitize((string) ($_POST['nome'] ?? '')),
            'data_nascimento' => $this->sanitize((string) ($_POST['data_nascimento'] ?? '')),
            'cpf' => $this->sanitize((string) ($_POST['cpf'] ?? '')),
            'telefone' => $this->sanitize((string) ($_POST['telefone'] ?? '')),
            'endereco' => $this->sanitize((string) ($_POST['endereco'] ?? '')),
            'nome_responsavel' => $this->sanitize((string) ($_POST['nome_responsavel'] ?? '')),
            'telefone_responsavel' => $this->sanitize((string) ($_POST['telefone_responsavel'] ?? '')),
            'status' => $this->sanitize((string) ($_POST['status'] ?? 'ativo')),
        ];

        if ($data['nome'] === '' || $data['data_nascimento'] === '' || $data['cpf'] === '' || $data['nome_responsavel'] === '') {
            $path = isset($_POST['id']) ? '/students/' . (int) $_POST['id'] . '/edit' : '/students/create';
            $this->redirectBackWithInput($path, $data, 'Preencha os campos obrigatorios do aluno.');
        }

        return $data;
    }
}
