<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\ClassroomModel;
use App\Models\StudentModel;

final class AttendanceController extends BaseController
{
    public function index(): void
    {
        $studentId = $this->nullableInt($_GET['student_id'] ?? null);
        $classId = $this->nullableInt($_GET['class_id'] ?? null);

        $attendanceModel = new AttendanceModel();
        $studentModel = new StudentModel();
        $classroomModel = new ClassroomModel();

        $this->render('attendance.index', [
            'pageTitle' => 'Frequência',
            'records' => $attendanceModel->getAll($studentId, $classId),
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

        $this->render('attendance.form', [
            'pageTitle' => 'Registrar Frequência',
            'students' => $studentModel->getActive(),
            'classes' => $classroomModel->getActive(),
            'formAction' => '/attendance/store',
        ]);
    }

    public function store(): void
    {
        $data = [
            'aluno_id' => (int) ($_POST['aluno_id'] ?? 0),
            'turma_id' => (int) ($_POST['turma_id'] ?? 0),
            'data_aula' => $this->sanitize((string) ($_POST['data_aula'] ?? date('Y-m-d'))),
            'presente' => (int) ($_POST['presente'] ?? 1),
        ];

        if ($data['aluno_id'] <= 0 || $data['turma_id'] <= 0 || $data['data_aula'] === '') {
            $this->redirectBackWithInput('/attendance/create', $_POST, 'Preencha os campos obrigatórios da frequência.');
        }

        $attendanceModel = new AttendanceModel();
        $attendanceModel->upsert($data);
        $this->redirectWithMessage('/attendance', 'Frequência registrada com sucesso.');
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }
}
