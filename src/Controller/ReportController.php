<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\App\View;
use Danish\SiTikAttendanceGenerator\Config\Database;
use Danish\SiTikAttendanceGenerator\Repository\ReportRepository;
use Danish\SiTikAttendanceGenerator\Service\ReportService;

class ReportController
{
    private ReportService $reportService;
    private ReportRepository $reportRepository;

    public function __construct()
    {
        $this->reportRepository = new ReportRepository(Database::getConnection());
        $this->reportService = new ReportService($this->reportRepository);
    }

    function reportAll()
    {
        $data = $this->reportService->getAll();

        View::render('/report-all', [
            'title' => 'All Report',
            'reports' => $data
        ]);
    }

    public function editByDay(string $day): void
    {
        $reportDay = \Danish\SiTikAttendanceGenerator\Domain\ReportDay::tryFrom($day);

        if ($reportDay === null) {
            http_response_code(404);
            echo 'Hari tidak ditemukan.';
            return;
        }

        $reports = $this->reportService->getByDay($reportDay);

        View::render('/report-edit', [
            'title' => 'Edit Report ' . $reportDay->indonesian(),
            'day' => $reportDay,
            'reports' => $reports
        ]);
    }

    public function updateByDay(string $day): void
    {
        $reportDay = \Danish\SiTikAttendanceGenerator\Domain\ReportDay::tryFrom($day);

        if ($reportDay === null) {
            http_response_code(404);
            echo 'Hari tidak ditemukan.';
            return;
        }

        $reports = $_POST['reports'] ?? [];

        try {
            $this->reportService->updateByDay(
                $reportDay,
                $reports
            );

            header(
                'Location: /report/edit/' . $reportDay->value . '?success=1'
            );
            exit;

        } catch (\InvalidArgumentException $exception) {
            http_response_code(422);

            $existingReports = $this->reportService->getByDay($reportDay);

            View::render('/report-edit', [
                'title' => 'Edit Report ' . $reportDay->indonesian(),
                'day' => $reportDay,
                'reports' => $existingReports,
                'error' => $exception->getMessage()
            ]);
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());

            http_response_code(500);

            $existingReports = $this->reportService->getByDay($reportDay);

            View::render('/report-edit', [
                'title' => 'Edit Report ' . $reportDay->indonesian(),
                'day' => $reportDay,
                'reports' => $existingReports,
                'error' => 'Terjadi kesalahan saat menyimpan laporan. Silakan coba kembali.'
            ]);
        }
    }
}
