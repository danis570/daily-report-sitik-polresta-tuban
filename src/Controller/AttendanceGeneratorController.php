<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\Config\Database;
use Danish\SiTikAttendanceGenerator\Repository\MemberRepository;
use Danish\SiTikAttendanceGenerator\Service\MemberService;
use Danish\SiTikAttendanceGenerator\Service\PdfService;
use Danish\SiTikAttendanceGenerator\Service\DateService;
use DateTimeImmutable;
use IntlDateFormatter;
use InvalidArgumentException;

class AttendanceGeneratorController
{
    private MemberService $memberService;
    private PdfService $pdfService;
    private MemberRepository $memberRepository;
    private DateService $dateService;

    public function __construct()
    {
        $this->memberRepository = new MemberRepository(
            Database::getConnection()
        );

        $this->memberService = new MemberService(
            $this->memberRepository
        );

        $this->pdfService = new PdfService();
        $this->dateService = new DateService();
    }

    public function generateAttendancePdf(): void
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
        } catch (InvalidArgumentException $exception) {
            http_response_code(400);
            echo htmlspecialchars(
                $exception->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
            return;
        }

        $start = new DateTimeImmutable($startDate);
        $end = new DateTimeImmutable($endDate);

        $members = $this->memberRepository->getAll();

        ob_start();

        require __DIR__ . '/../View/attendance-pdf.php';

        $html = ob_get_clean();

        $formatter = new IntlDateFormatter(
            'en_US',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            'Asia/Jakarta',
            IntlDateFormatter::GREGORIAN,
            'dd-MMM-yyyy'
        );

        $filename = sprintf(
            'attendance-generator-%s-%s.pdf',
            strtolower($formatter->format($start)),
            strtolower($formatter->format($end))
        );

        $this->pdfService->generate($html, $filename);
    }
}
