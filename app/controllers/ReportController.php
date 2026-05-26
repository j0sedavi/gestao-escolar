<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\ClassroomModel;
use App\Models\EnrollmentModel;
use App\Models\GradeModel;
use App\Models\StudentModel;
use App\Models\TeacherModel;

final class ReportController extends BaseController
{
    public function index(): void
    {
        $this->render('reports.index', [
            'pageTitle' => 'Relatórios',
        ]);
    }

    public function classStudents(): void
    {
        $classId = $this->nullableInt($_GET['class_id'] ?? null);
        $classroomModel = new ClassroomModel();
        $enrollmentModel = new EnrollmentModel();

        $this->render('reports.class_students', [
            'pageTitle' => 'Lista de Alunos por Turma',
            'classes' => $classroomModel->getActive(),
            'classId' => $classId,
            'items' => $classId !== null ? $enrollmentModel->getActiveByClass($classId) : [],
        ]);
    }

    public function studentReportCard(): void
    {
        $studentId = $this->nullableInt($_GET['student_id'] ?? null);
        $studentModel = new StudentModel();
        $gradeModel = new GradeModel();

        $this->render('reports.student_report_card', [
            'pageTitle' => 'Boletim do Aluno',
            'students' => $studentModel->getActive(),
            'studentId' => $studentId,
            'items' => $studentId !== null ? $gradeModel->getByStudent($studentId) : [],
        ]);
    }

    public function studentAttendance(): void
    {
        $studentId = $this->nullableInt($_GET['student_id'] ?? null);
        $studentModel = new StudentModel();
        $attendanceModel = new AttendanceModel();

        $this->render('reports.student_attendance', [
            'pageTitle' => 'Frequência do Aluno',
            'students' => $studentModel->getActive(),
            'studentId' => $studentId,
            'items' => $studentId !== null ? $attendanceModel->getByStudent($studentId) : [],
        ]);
    }

    public function teachers(): void
    {
        $teacherModel = new TeacherModel();

        $this->render('reports.teachers', [
            'pageTitle' => 'Professores Cadastrados',
            'teachers' => $teacherModel->getAll(),
        ]);
    }

    public function activeEnrollments(): void
    {
        $enrollmentModel = new EnrollmentModel();

        $this->render('reports.active_enrollments', [
            'pageTitle' => 'Matrículas Ativas',
            'items' => $enrollmentModel->getActiveOnly(),
        ]);
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }
}
