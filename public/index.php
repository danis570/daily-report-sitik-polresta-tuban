<?php

ini_set('max_execution_time', '600');
ini_set('memory_limit', '1080M');

require_once __DIR__ . '/../vendor/autoload.php';

use Danish\SiTikAttendanceGenerator\App\Router;
use Danish\SiTikAttendanceGenerator\Middleware\AuthMiddleware;

use Danish\SiTikAttendanceGenerator\Controller\AuthController;
use Danish\SiTikAttendanceGenerator\Controller\AttendanceGeneratorController;
use Danish\SiTikAttendanceGenerator\Controller\HomeController;
use Danish\SiTikAttendanceGenerator\Controller\MemberController;
use Danish\SiTikAttendanceGenerator\Controller\ReportController;
use Danish\SiTikAttendanceGenerator\Controller\ReportGeneratorController;
use Danish\SiTikAttendanceGenerator\Controller\ReportMonthlyGeneratorController;
use Danish\SiTikAttendanceGenerator\Controller\ReportWeeklyGeneratorController;

use Dotenv\Dotenv;

// Load environment configuration.
$startEnv = Dotenv::createImmutable(__DIR__ . '/../');
$startEnv->load();

// Timezone.
date_default_timezone_set('Asia/Jakarta');

// Session configuration.
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);

session_start();

// Global authentication middleware.
Router::before([
    AuthMiddleware::class,
    'handle',
]);

// Authentication routes.
Router::get('/login', [AuthController::class, 'login']);
Router::post('/login', [AuthController::class, 'authenticate']);
Router::post('/logout', [AuthController::class, 'logout']);

// Home.
Router::get('/', [HomeController::class, 'home']);

// Member.
Router::get(
    '/member-all&generate-attendace',
    [MemberController::class, 'memberAll']
);

Router::get(
    '/member/generate/pdf',
    [AttendanceGeneratorController::class, 'generateAttendancePdf']
);

Router::get(
    '/member/edit',
    [MemberController::class, 'editAll']
);

Router::post(
    '/member/update',
    [MemberController::class, 'updateAll']
);

// Report.
Router::get(
    '/report-all&generate-report',
    [ReportController::class, 'reportAll']
);

Router::get(
    '/report/generate/pdf',
    [ReportGeneratorController::class, 'generate']
);

Router::get(
    '/report/edit/{day}',
    [ReportController::class, 'editByDay']
);

Router::post(
    '/report/update/{day}',
    [ReportController::class, 'updateByDay']
);

// Weekly report.
Router::get(
    '/report/generate/weekly/pdf',
    [ReportWeeklyGeneratorController::class, 'generate']
);

// Monthly report.
Router::get(
    '/report/generate/monthly/pdf',
    [ReportMonthlyGeneratorController::class, 'generate']
);

// Run router.
Router::run();
