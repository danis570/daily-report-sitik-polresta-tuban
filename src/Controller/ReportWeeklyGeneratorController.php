<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\Config\Database;
use Danish\SiTikAttendanceGenerator\Repository\ReportRepository;
use Danish\SiTikAttendanceGenerator\Service\DateService;
use Danish\SiTikAttendanceGenerator\Service\PdfService;
use Danish\SiTikAttendanceGenerator\Service\WeeklyReportService;
use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ReportWeeklyGeneratorController
{
    private DateService $dateService;
    private PdfService $pdfService;
    private ReportRepository $reportRepository;
    private WeeklyReportService $weeklyReportService;

    private const WEEKS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
    ];

    private const MONTHS = [
        '01' => 'JANUARI',
        '02' => 'FEBRUARI',
        '03' => 'MARET',
        '04' => 'APRIL',
        '05' => 'MEI',
        '06' => 'JUNI',
        '07' => 'JULI',
        '08' => 'AGUSTUS',
        '09' => 'SEPTEMBER',
        '10' => 'OKTOBER',
        '11' => 'NOVEMBER',
        '12' => 'DESEMBER',
    ];

    public function __construct()
    {
        $this->dateService = new DateService();

        $this->pdfService = new PdfService();

        $this->reportRepository = new ReportRepository(
            Database::getConnection()
        );

        $this->weeklyReportService = new WeeklyReportService();
    }

    /**
     * Generate laporan mingguan berdasarkan rentang bulan.
     */
    public function generate(): void
    {
        $monthStart = $_GET['month_start'] ?? '';
        $monthEnd = $_GET['month_end'] ?? '';
        $holidayInput = $_GET['holiday_dates'] ?? '';

        $initialBufferLevel = ob_get_level();

        try {

            if (
                !is_string($monthStart) ||
                !is_string($monthEnd) ||
                $monthStart === '' ||
                $monthEnd === ''
            ) {
                throw new InvalidArgumentException(
                    'Bulan mulai dan bulan selesai wajib diisi.'
                );
            }

            // Validasi bulan.
            $start = $this->parseMonth($monthStart);
            $end = $this->parseMonth($monthEnd);

            if ($start > $end) {
                throw new InvalidArgumentException(
                    'Bulan mulai tidak boleh melebihi bulan selesai.'
                );
            }

            // Validasi tanggal libur.
            $holidays = $this->parseHolidays($holidayInput);

            // Ambil seluruh template kegiatan.
            $reports = $this->reportRepository->getAll();

            if (empty($reports)) {
                throw new RuntimeException(
                    'Data template kegiatan belum tersedia.'
                );
            }

            // Mulai membuat HTML.
            ob_start();

            // Generate setiap bulan yang dipilih.
            for (
                $currentMonth = $start;
                $currentMonth <= $end;
                $currentMonth = $currentMonth->modify('+1 month')
            ) {
                $this->generateMonthlyReports(
                    $currentMonth,
                    $reports,
                    $holidays
                );
            }

            $html = ob_get_clean();

            if ($html === false || trim($html) === '') {
                throw new RuntimeException(
                    'Gagal membuat HTML laporan mingguan.'
                );
            }

            // Nama file PDF.
            $filename = sprintf(
                'laporan-mingguan-%s-sampai-%s.pdf',
                $start->format('Y-m'),
                $end->format('Y-m')
            );

            // Generate PDF.
            $this->pdfService->generate(
                $html,
                $filename
            );

        } catch (InvalidArgumentException $exception) {

            $this->cleanOutputBuffer($initialBufferLevel);

            $this->errorResponse(
                400,
                $exception->getMessage()
            );

        } catch (Throwable $exception) {

            $this->cleanOutputBuffer($initialBufferLevel);

            error_log(
                sprintf(
                    "[Weekly Report Error]\nMessage: %s\nFile: %s\nLine: %d\nTrace:\n%s",
                    $exception->getMessage(),
                    $exception->getFile(),
                    $exception->getLine(),
                    $exception->getTraceAsString()
                )
            );

            $this->errorResponse(
                500,
                'Terjadi kesalahan saat membuat laporan PDF. Silakan periksa log server.'
            );
        }
    }

    /**
     * Generate empat laporan mingguan dalam satu bulan.
     */
    private function generateMonthlyReports(
        DateTimeImmutable $monthDate,
        array $reports,
        array $holidays
    ): void {

        $monthStart = $monthDate->modify(
            'first day of this month'
        );

        $monthEnd = $monthDate->modify(
            'last day of this month'
        );

        // Ambil seluruh hari kerja.
        // Sabtu, Minggu, dan tanggal libur dilewati.
        $workingDays = $this->dateService->getWorkingDays(
            $monthStart->format('Y-m-d'),
            $monthEnd->format('Y-m-d'),
            $holidays
        );

        // Siapkan empat kelompok minggu.
        $weeklyDates = [
            1 => [],
            2 => [],
            3 => [],
            4 => [],
        ];

        foreach ($workingDays as $date) {

            $dayOfMonth = (int) $date->format('d');

            // Minggu I   : 1 - 7
            // Minggu II  : 8 - 14
            // Minggu III : 15 - 21
            // Minggu IV  : 22 - akhir bulan

            $weekNumber = intdiv(
                $dayOfMonth - 1,
                7
            ) + 1;

            $weeklyDates[$weekNumber][] = $date;
        }

        // ==========================================
// 1. GENERATE SEMUA RENCANA MINGGUAN
// ==========================================

        $isPlan = true;

        foreach (self::WEEKS as $weekNumber => $weekRoman) {

            $this->renderWeeklyReport(
                $monthDate,
                $weekNumber,
                $weekRoman,
                $weeklyDates[$weekNumber],
                $reports,
                $isPlan
            );
        }


        // ==========================================
// 2. GENERATE SEMUA HASIL MINGGUAN
// ==========================================

        $isPlan = false;

        foreach (self::WEEKS as $weekNumber => $weekRoman) {

            $this->renderWeeklyReport(
                $monthDate,
                $weekNumber,
                $weekRoman,
                $weeklyDates[$weekNumber],
                $reports,
                $isPlan
            );
        }
    }


    /**
     * Render satu dokumen laporan mingguan.
     *
     * @param DateTimeImmutable $monthDate
     * @param int $weekNumber
     * @param string $weekRoman
     * @param DateTimeImmutable[] $dates
     * @param array $reports
     * @param bool $isPlan
     */
    private function renderWeeklyReport(
        DateTimeImmutable $monthDate,
        int $weekNumber,
        string $weekRoman,
        array $dates,
        array $reports,
        bool $isPlan
    ): void {

        // Gabungkan kegiatan berdasarkan sasaran.
        $activities = $this->weeklyReportService->generate(
            $reports,
            $dates
        );

        // Judul dokumen.
        $titleDocument = $isPlan
            ? 'RENCANA KEGIATAN MINGGUAN'
            : 'HASIL KEGIATAN MINGGUAN';

        // Informasi minggu.
        $weekLabel = 'MINGGU ' . $weekRoman;
        $weekName = $weekLabel;

        // Informasi bulan dan tahun.
        $monthName = self::MONTHS[
            $monthDate->format('m')
        ];

        $monthYear = $monthDate->format('Y');

        // Informasi periode.
        $totalWorkingDays = count($dates);

        $weekStart = !empty($dates)
            ? reset($dates)
            : null;

        $weekEnd = !empty($dates)
            ? end($dates)
            : null;

        // Tanggal tanda tangan.
        if ($weekEnd !== null) {

            $signatureDate = $weekEnd;

        } else {

            $monthStart = $monthDate->modify(
                'first day of this month'
            );

            $monthEnd = $monthDate->modify(
                'last day of this month'
            );

            $periodEndDay = min(
                $weekNumber * 7,
                (int) $monthEnd->format('d')
            );

            $signatureDate = $monthStart->setDate(
                (int) $monthDate->format('Y'),
                (int) $monthDate->format('m'),
                $periodEndDay
            );
        }

        // Variabel yang digunakan template.
        $reportDate = $monthDate;

        // Penanda rencana atau hasil.
        $isPlan = $isPlan;

        // Render PDF.
        require __DIR__ . '/../View/report-wekly-pdf.php';
    }


    /**
     * Memvalidasi format bulan YYYY-MM.
     */
    private function parseMonth(
        string $month
    ): DateTimeImmutable {

        if (
            !preg_match(
                '/^\d{4}-(0[1-9]|1[0-2])$/',
                $month
            )
        ) {
            throw new InvalidArgumentException(
                'Format bulan harus YYYY-MM.'
            );
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m',
            $month
        );

        if (
            !$date ||
            $date->format('Y-m') !== $month
        ) {
            throw new InvalidArgumentException(
                'Bulan yang dipilih tidak valid.'
            );
        }

        return $date;
    }

    /**
     * Memvalidasi input tanggal libur manual.
     *
     * Format input:
     * 2026-05-01
     * 2026-05-14
     * 2026-05-25
     */
    private function parseHolidays(mixed $input): array
    {
        if (!is_string($input)) {
            throw new InvalidArgumentException(
                'Format tanggal libur tidak valid.'
            );
        }

        if (trim($input) === '') {
            return [];
        }

        $dates = preg_split(
            '/\r\n|\r|\n/',
            $input
        );

        $holidays = [];

        foreach ($dates as $date) {

            $date = trim($date);

            if ($date === '') {
                continue;
            }

            $parsed = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $date
            );

            if (
                !$parsed ||
                $parsed->format('Y-m-d') !== $date
            ) {
                throw new InvalidArgumentException(
                    "Tanggal libur {$date} tidak valid. Gunakan format YYYY-MM-DD."
                );
            }

            $holidays[] = $date;
        }

        return array_values(
            array_unique($holidays)
        );
    }

    /**
     * Membersihkan output buffer yang dibuat controller.
     */
    private function cleanOutputBuffer(
        int $initialLevel
    ): void {

        while (ob_get_level() > $initialLevel) {
            ob_end_clean();
        }
    }

    /**
     * Menampilkan respons kesalahan.
     */
    private function errorResponse(
        int $status,
        string $message
    ): void {

        http_response_code($status);

        header(
            'Content-Type: text/plain; charset=UTF-8'
        );

        echo htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}
