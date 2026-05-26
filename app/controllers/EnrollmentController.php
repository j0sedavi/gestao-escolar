<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ClassroomModel;
use App\Models\EnrollmentModel;
use App\Models\StudentModel;

final class EnrollmentController extends BaseController
{
    public function index(): void
    {
        $studentId = $this->nullableInt($_GET['student_id'] ?? null);
        $classId = $this->nullableInt($_GET['class_id'] ?? null);

        $enrollmentModel = new EnrollmentModel();
        $studentModel = new StudentModel();
        $classroomModel = new ClassroomModel();

        $this->render('enrollments.index', [
            'pageTitle' => 'Matrículas',
            'enrollments' => $enrollmentModel->getAll($studentId, $classId),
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

        $this->render('enrollments.form', [
            'pageTitle' => 'Nova Matrícula',
            'students' => $studentModel->getActive(),
            'classes' => $classroomModel->getActive(),
            'formAction' => '/enrollments/store',
        ]);
    }

    public function store(): void
    {
        $data = [
            'aluno_id' => (int) ($_POST['aluno_id'] ?? 0),
            'turma_id' => (int) ($_POST['turma_id'] ?? 0),
            'data_matricula' => $this->sanitize((string) ($_POST['data_matricula'] ?? date('Y-m-d'))),
            'status' => $this->sanitize((string) ($_POST['status'] ?? 'ativa')),
        ];

        if ($data['aluno_id'] <= 0 || $data['turma_id'] <= 0 || $data['data_matricula'] === '') {
            $this->redirectBackWithInput('/enrollments/create', [
                'aluno_id' => (string) $data['aluno_id'],
                'turma_id' => (string) $data['turma_id'],
                'data_matricula' => $data['data_matricula'],
                'status' => $data['status'],
            ], 'Preencha os campos obrigatorios da matrícula.');
        }

        $enrollmentModel = new EnrollmentModel();
        $enrollmentModel->createOrReactivate($data);

        $this->redirectWithMessage('/enrollments', 'Matrícula registrada com sucesso.');
    }

    public function cancel(int $id): void
    {
        $enrollmentModel = new EnrollmentModel();
        $enrollmentModel->cancel($id);
        $this->redirectWithMessage('/enrollments', 'Matrícula cancelada com sucesso.');
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }
}
