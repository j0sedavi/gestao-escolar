<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ClassroomModel;
use App\Models\GradeModel;
use App\Models\StudentModel;

final class GradeController extends BaseController
{
    public function index(): void
    {
        $studentId = $this->nullableInt($_GET['student_id'] ?? null);
        $classId = $this->nullableInt($_GET['class_id'] ?? null);

        $gradeModel = new GradeModel();
        $studentModel = new StudentModel();
        $classroomModel = new ClassroomModel();

        $this->render('grades.index', [
            'pageTitle' => 'Notas',
            'grades' => $gradeModel->getAll($studentId, $classId),
            'students' => $studentModel->getActive(),
            'classes' => $classroomModel->getActive(),
            'studentId' => $studentId,
            'classId' => $classId,
        ]);
    }

    public function create(): void
    {
        $studentModel = new StudentModel();
        $classroomModel = new ClassroomModel();

        $this->render('grades.form', [
            'pageTitle' => 'Lançar Notas',
            'grade' => null,
            'students' => $studentModel->getActive(),
            'classes' => $classroomModel->getActive(),
            'formAction' => '/grades/store',
        ]);
    }

    public function store(): void
    {
        $gradeModel = new GradeModel();
        $data = $this->gradePayload();

        if ($gradeModel->findByUniqueKeys($data['aluno_id'], $data['turma_id'], $data['disciplina']) !== null) {
            $this->redirectBackWithInput('/grades/create', $_POST, 'Já existe um lançamento para este aluno, turma e disciplina.');
        }

        $gradeModel->create($data);
        $this->redirectWithMessage('/grades', 'Notas lançadas com sucesso.');
    }

    public function edit(int $id): void
    {
        $gradeModel = new GradeModel();
        $studentModel = new StudentModel();
        $classroomModel = new ClassroomModel();
        $grade = $gradeModel->find($id);

        if ($grade === null) {
            $this->redirectWithMessage('/grades', 'Registro de notas não encontrado.', 'error');
        }

        $this->render('grades.form', [
            'pageTitle' => 'Editar Notas',
            'grade' => $grade,
            'students' => $studentModel->getActive(),
            'classes' => $classroomModel->getActive(),
            'formAction' => '/grades/' . $id . '/update',
        ]);
    }

    public function update(int $id): void
    {
        $gradeModel = new GradeModel();
        $data = $this->gradePayload();

        if ($gradeModel->findByUniqueKeys($data['aluno_id'], $data['turma_id'], $data['disciplina'], $id) !== null) {
            $this->redirectBackWithInput('/grades/' . $id . '/edit', $_POST, 'Já existe um lançamento para este aluno, turma e disciplina.');
        }

        $gradeModel->update($id, $data);
        $this->redirectWithMessage('/grades', 'Notas atualizadas com sucesso.');
    }

    private function gradePayload(): array
    {
        $alunoId = (int) ($_POST['aluno_id'] ?? 0);
        $turmaId = (int) ($_POST['turma_id'] ?? 0);
        $disciplina = $this->sanitize((string) ($_POST['disciplina'] ?? ''));
        $nota1 = $this->sanitizeNote($_POST['nota_1'] ?? 0);
        $nota2 = $this->sanitizeNote($_POST['nota_2'] ?? 0);
        $nota3 = $this->sanitizeNote($_POST['nota_3'] ?? 0);
        $nota4 = $this->sanitizeNote($_POST['nota_4'] ?? 0);

        if ($alunoId <= 0 || $turmaId <= 0 || $disciplina === '') {
            $path = isset($_POST['id']) ? '/grades/' . (int) $_POST['id'] . '/edit' : '/grades/create';
            $this->redirectBackWithInput($path, $_POST, 'Preencha os campos obrigatórios das notas.');
        }

        $media = round(($nota1 + $nota2 + $nota3 + $nota4) / 4, 2);
        $situacao = $media >= 7 ? 'Aprovado' : ($media >= 5 ? 'Recuperacao' : 'Reprovado');

        return [
            'aluno_id' => $alunoId,
            'turma_id' => $turmaId,
            'disciplina' => $disciplina,
            'nota_1' => $nota1,
            'nota_2' => $nota2,
            'nota_3' => $nota3,
            'nota_4' => $nota4,
            'media' => $media,
            'situacao' => $situacao,
        ];
    }

    private function sanitizeNote(mixed $value): float
    {
        $note = (float) str_replace(',', '.', trim((string) $value));
        return max(0, min(10, $note));
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }
}
