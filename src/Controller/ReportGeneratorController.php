<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\Service\DateService;
use Danish\SiTikAttendanceGenerator\Service\PdfService;
use Danish\SiTikAttendanceGenerator\Repository\ReportRepository;
use Danish\SiTikAttendanceGenerator\Config\Database;

class ReportGeneratorController
{
    private DateService $dateService;
    private PdfService $pdfService;
    private ReportRepository $reportRepository;

    public function __construct()
    {
        $this->dateService = new DateService();
        $this->pdfService = new PdfService();

        $this->reportRepository = new ReportRepository(
            Database::getConnection()
        );
    }

    public function generate(): void
    {
        $startDate = $_GET['start_date'] ?? '';
        $endDate = $_GET['end_date'] ?? '';

        if (empty($startDate) || empty($endDate)) {
            http_response_code(400);
            echo 'Tanggal mulai dan selesai wajib diisi';
            return;
        }

        try {
            $dates = $this->dateService->getWorkingDays(
                $startDate,
                $endDate
            );
        } catch (\InvalidArgumentException $exception) {
            http_response_code(400);
            echo htmlspecialchars($exception->getMessage());
            return;
        }

        $reports = $this->reportRepository->getAll();

        ob_start();

        // 1. Generate seluruh dokumen Rencana Kegiatan
        foreach ($dates as $date) {
            $dayName = $date->format('l');

            $dailyReports = array_filter(
                $reports,
                fn($report) => $report->day->value === $dayName
            );

            $titleDocument = 'RENCANA KEGIATAN HARIAN SI TIK POLRESTA TUBAN';

            $isPlan = true;

            $reportDate = $date;

            $signatureDate = $date->modify('-1 day');

            if ((int) $signatureDate->format('N') >= 6) {
                $signatureDate = $signatureDate->modify('last friday');
            }

            $activities = $dailyReports;

            require __DIR__ . '/../View/report-pdf.php';
        }

        // 2. Generate seluruh dokumen Hasil Kegiatan
        foreach ($dates as $date) {
            $dayName = $date->format('l');

            $dailyReports = array_filter(
                $reports,
                fn($report) => $report->day->value === $dayName
            );

            $titleDocument = 'HASIL KEGIATAN HARIAN SI TIK POLRESTA TUBAN';

            $isPlan = false;

            $reportDate = $date;
            $signatureDate = $date;

            $activities = $dailyReports;

            require __DIR__ . '/../View/report-pdf.php';
        }

        $html = ob_get_clean();

        $filename = sprintf(
            'report-generator-%s-%s.pdf',
            $startDate,
            $endDate
        );

        $this->pdfService->generate($html, $filename);
    }
}
