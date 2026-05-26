<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\TeacherModel;

final class TeacherController extends BaseController
{
    public function index(): void
    {
        $search = $this->sanitize((string) ($_GET['search'] ?? ''));
        $model = new TeacherModel();

        $this->render('teachers.index', [
            'pageTitle' => 'Gestão de Professores',
            'teachers' => $model->getAll($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $this->render('teachers.form', [
            'pageTitle' => 'Cadastrar Professor',
            'teacher' => null,
            'formAction' => '/teachers/store',
        ]);
    }

    public function store(): void
    {
        $data = $this->teacherPayload();
        $model = new TeacherModel();

        if ($model->cpfExists($data['cpf'])) {
            $this->redirectBackWithInput('/teachers/create', $data, 'Ja existe um professor cadastrado com este CPF.');
        }

        $model->create($data);
        $this->redirectWithMessage('/teachers', 'Professor cadastrado com sucesso.');
    }

    public function edit(int $id): void
    {
        $model = new TeacherModel();
        $teacher = $model->find($id);

        if ($teacher === null) {
            $this->redirectWithMessage('/teachers', 'Professor nao encontrado.', 'error');
        }

        $this->render('teachers.form', [
            'pageTitle' => 'Editar Professor',
            'teacher' => $teacher,
            'formAction' => '/teachers/' . $id . '/update',
        ]);
    }

    public function update(int $id): void
    {
        $data = $this->teacherPayload();
        $model = new TeacherModel();

        if ($model->cpfExists($data['cpf'], $id)) {
            $this->redirectBackWithInput('/teachers/' . $id . '/edit', $data, 'Ja existe um professor cadastrado com este CPF.');
        }

        $model->update($id, $data);
        $this->redirectWithMessage('/teachers', 'Professor atualizado com sucesso.');
    }

    public function delete(int $id): void
    {
        $model = new TeacherModel();
        $model->delete($id);
        $this->redirectWithMessage('/teachers', 'Professor excluido com sucesso.');
    }

    private function teacherPayload(): array
    {
        $data = [
            'nome' => $this->sanitize((string) ($_POST['nome'] ?? '')),
            'cpf' => $this->sanitize((string) ($_POST['cpf'] ?? '')),
            'telefone' => $this->sanitize((string) ($_POST['telefone'] ?? '')),
            'email' => $this->sanitize((string) ($_POST['email'] ?? '')),
            'disciplina' => $this->sanitize((string) ($_POST['disciplina'] ?? '')),
            'status' => $this->sanitize((string) ($_POST['status'] ?? 'ativo')),
        ];

        if ($data['nome'] === '' || $data['cpf'] === '' || $data['disciplina'] === '') {
            $path = isset($_POST['id']) ? '/teachers/' . (int) $_POST['id'] . '/edit' : '/teachers/create';
            $this->redirectBackWithInput($path, $data, 'Preencha os campos obrigatorios do professor.');
        }

        return $data;
    }
}
