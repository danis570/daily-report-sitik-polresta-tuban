<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\Config\Database;
use Danish\SiTikAttendanceGenerator\Repository\ReportRepository;
use Danish\SiTikAttendanceGenerator\Service\DateService;
use Danish\SiTikAttendanceGenerator\Service\MonthlyReportService;
use Danish\SiTikAttendanceGenerator\Service\PdfService;
use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ReportMonthlyGeneratorController
{
    private DateService $dateService;
    private PdfService $pdfService;
    private ReportRepository $reportRepository;
    private MonthlyReportService $monthlyReportService;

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

        $this->monthlyReportService = new MonthlyReportService();
    }

    /**
     * Generate laporan bulanan berdasarkan rentang bulan.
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

            // Validasi tanggal libur manual.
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

            // ==========================================
            // 1. GENERATE SEMUA RENCANA BULANAN
            // ==========================================

            for (
                $currentMonth = $start;
                $currentMonth <= $end;
                $currentMonth = $currentMonth->modify('+1 month')
            ) {
                $this->generateMonthlyReport(
                    $currentMonth,
                    $reports,
                    $holidays,
                    true
                );
            }

            // ==========================================
            // 2. GENERATE SEMUA HASIL BULANAN
            // ==========================================

            for (
                $currentMonth = $start;
                $currentMonth <= $end;
                $currentMonth = $currentMonth->modify('+1 month')
            ) {
                $this->generateMonthlyReport(
                    $currentMonth,
                    $reports,
                    $holidays,
                    false
                );
            }

            $html = ob_get_clean();

            if ($html === false || trim($html) === '') {
                throw new RuntimeException(
                    'Gagal membuat HTML laporan bulanan.'
                );
            }

            // Nama file PDF.
            $filename = sprintf(
                'laporan-bulanan-%s-sampai-%s.pdf',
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
                    "[Monthly Report Error]\nMessage: %s\nFile: %s\nLine: %d\nTrace:\n%s",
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
     * Generate satu laporan bulanan.
     *
     * @param DateTimeImmutable $monthDate
     * @param array $reports
     * @param array $holidays
     * @param bool $isPlan
     */
    private function generateMonthlyReport(
        DateTimeImmutable $monthDate,
        array $reports,
        array $holidays,
        bool $isPlan
    ): void {

        // Awal dan akhir bulan.
        $monthStart = $monthDate->modify(
            'first day of this month'
        );

        $monthEnd = $monthDate->modify(
            'last day of this month'
        );

        // Ambil seluruh hari kerja.
        // Sabtu, Minggu, dan tanggal libur manual dilewati.
        $workingDays = $this->dateService->getWorkingDays(
            $monthStart->format('Y-m-d'),
            $monthEnd->format('Y-m-d'),
            $holidays
        );

        // Gabungkan seluruh kegiatan dalam bulan.
        $activities = $this->monthlyReportService->generate(
            $reports,
            $workingDays
        );

        // Judul dokumen.
        $titleDocument = $isPlan
            ? 'RENCANA KEGIATAN BULANAN'
            : 'HASIL KEGIATAN BULANAN';

        // Informasi bulan.
        $monthName = self::MONTHS[
            $monthDate->format('m')
        ];

        $monthYear = $monthDate->format('Y');

        // Informasi periode.
        $totalWorkingDays = count($workingDays);

        $periodStart = $monthStart;

        $periodEnd = $monthEnd;

        // Tanggal tanda tangan.
        // Menggunakan hari kerja terakhir dalam bulan.
        if (!empty($workingDays)) {

            $signatureDate = end($workingDays);

        } else {

            // Jika seluruh hari dalam bulan libur,
            // gunakan tanggal terakhir bulan tersebut.
            $signatureDate = $monthEnd;
        }

        // Variabel untuk template PDF.
        $reportDate = $monthDate;

        $isPlan = $isPlan;

        // Render template PDF bulanan.
        require __DIR__ . '/../View/report-monthly-pdf.php';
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
     * Format:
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
     * Membersihkan output buffer.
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
