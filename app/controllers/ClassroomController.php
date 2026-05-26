<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ClassroomModel;

final class ClassroomController extends BaseController
{
    public function index(): void
    {
        $model = new ClassroomModel();

        $this->render('classes.index', [
            'pageTitle' => 'Gestão de Turmas',
            'classes' => $model->getAll(),
        ]);
    }

    public function create(): void
    {
        $this->render('classes.form', [
            'pageTitle' => 'Cadastrar Turma',
            'classroom' => null,
            'formAction' => '/classes/store',
        ]);
    }

    public function store(): void
    {
        $model = new ClassroomModel();
        $model->create($this->classroomPayload());
        $this->redirectWithMessage('/classes', 'Turma cadastrada com sucesso.');
    }

    public function edit(int $id): void
    {
        $model = new ClassroomModel();
        $classroom = $model->find($id);

        if ($classroom === null) {
            $this->redirectWithMessage('/classes', 'Turma nao encontrada.', 'error');
        }

        $this->render('classes.form', [
            'pageTitle' => 'Editar Turma',
            'classroom' => $classroom,
            'formAction' => '/classes/' . $id . '/update',
        ]);
    }

    public function update(int $id): void
    {
        $model = new ClassroomModel();
        $model->update($id, $this->classroomPayload());
        $this->redirectWithMessage('/classes', 'Turma atualizada com sucesso.');
    }

    public function delete(int $id): void
    {
        $model = new ClassroomModel();
        $model->delete($id);
        $this->redirectWithMessage('/classes', 'Turma excluida com sucesso.');
    }

    private function classroomPayload(): array
    {
        $data = [
            'nome' => $this->sanitize((string) ($_POST['nome'] ?? '')),
            'ano_letivo' => $this->sanitize((string) ($_POST['ano_letivo'] ?? '')),
            'turno' => $this->sanitize((string) ($_POST['turno'] ?? 'manha')),
            'sala' => $this->sanitize((string) ($_POST['sala'] ?? '')),
            'status' => $this->sanitize((string) ($_POST['status'] ?? 'ativa')),
        ];

        if ($data['nome'] === '' || $data['ano_letivo'] === '' || $data['sala'] === '') {
            $path = isset($_POST['id']) ? '/classes/' . (int) $_POST['id'] . '/edit' : '/classes/create';
            $this->redirectBackWithInput($path, $data, 'Preencha os campos obrigatorios da turma.');
        }

        return $data;
    }
}
