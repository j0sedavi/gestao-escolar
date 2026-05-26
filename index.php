<?php

declare(strict_types=1);

$bootstrapCandidates = [
    __DIR__ . '/app/config/bootstrap.php',
    dirname(__DIR__) . '/app/config/bootstrap.php',
];

$bootstrapLoaded = false;

foreach ($bootstrapCandidates as $bootstrapFile) {
    if (is_file($bootstrapFile)) {
        require_once $bootstrapFile;
        $bootstrapLoaded = true;
        break;
    }
}

if (!$bootstrapLoaded) {
    http_response_code(500);
    exit('Arquivo de inicializacao nao encontrado.');
}

use App\Controllers\AttendanceController;
use App\Controllers\AuthController;
use App\Controllers\ClassroomController;
use App\Controllers\DashboardController;
use App\Controllers\EnrollmentController;
use App\Controllers\GradeController;
use App\Controllers\ReportController;
use App\Controllers\StudentController;
use App\Controllers\TeacherController;
use App\Helpers\Router;

$router = new Router();

$router->get('/login', [AuthController::class, 'showLogin'], false);
$router->post('/login', [AuthController::class, 'login'], false);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/', [DashboardController::class, 'index']);

$router->get('/students', [StudentController::class, 'index']);
$router->get('/students/create', [StudentController::class, 'create']);
$router->post('/students/store', [StudentController::class, 'store']);
$router->get('/students/{id}/edit', [StudentController::class, 'edit']);
$router->post('/students/{id}/update', [StudentController::class, 'update']);
$router->post('/students/{id}/delete', [StudentController::class, 'delete']);

$router->get('/teachers', [TeacherController::class, 'index']);
$router->get('/teachers/create', [TeacherController::class, 'create']);
$router->post('/teachers/store', [TeacherController::class, 'store']);
$router->get('/teachers/{id}/edit', [TeacherController::class, 'edit']);
$router->post('/teachers/{id}/update', [TeacherController::class, 'update']);
$router->post('/teachers/{id}/delete', [TeacherController::class, 'delete']);

$router->get('/classes', [ClassroomController::class, 'index']);
$router->get('/classes/create', [ClassroomController::class, 'create']);
$router->post('/classes/store', [ClassroomController::class, 'store']);
$router->get('/classes/{id}/edit', [ClassroomController::class, 'edit']);
$router->post('/classes/{id}/update', [ClassroomController::class, 'update']);
$router->post('/classes/{id}/delete', [ClassroomController::class, 'delete']);

$router->get('/enrollments', [EnrollmentController::class, 'index']);
$router->get('/enrollments/create', [EnrollmentController::class, 'create']);
$router->post('/enrollments/store', [EnrollmentController::class, 'store']);
$router->post('/enrollments/{id}/cancel', [EnrollmentController::class, 'cancel']);

$router->get('/grades', [GradeController::class, 'index']);
$router->get('/grades/create', [GradeController::class, 'create']);
$router->post('/grades/store', [GradeController::class, 'store']);
$router->get('/grades/{id}/edit', [GradeController::class, 'edit']);
$router->post('/grades/{id}/update', [GradeController::class, 'update']);

$router->get('/attendance', [AttendanceController::class, 'index']);
$router->get('/attendance/create', [AttendanceController::class, 'create']);
$router->post('/attendance/store', [AttendanceController::class, 'store']);

$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/class-students', [ReportController::class, 'classStudents']);
$router->get('/reports/student-report-card', [ReportController::class, 'studentReportCard']);
$router->get('/reports/student-attendance', [ReportController::class, 'studentAttendance']);
$router->get('/reports/teachers', [ReportController::class, 'teachers']);
$router->get('/reports/active-enrollments', [ReportController::class, 'activeEnrollments']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
