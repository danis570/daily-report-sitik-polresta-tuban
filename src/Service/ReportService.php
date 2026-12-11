<?php

namespace Danish\SiTikAttendanceGenerator\Service;

use Danish\SiTikAttendanceGenerator\Domain\ReportDay;
use Danish\SiTikAttendanceGenerator\Repository\ReportRepository;
use InvalidArgumentException;

class ReportService
{
    private ReportRepository $reportRepository;

    public function __construct(ReportRepository $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }

    public function getAll(): array
    {
        return $this->reportRepository->getAll();
    }

    public function getByDay(ReportDay $day): array
    {
        return $this->reportRepository->getByDay($day);
    }

    public function updateByDay(
        ReportDay $day,
        array $reports
    ): void {
        $validatedReports = [];

        foreach ($reports as $index => $report) {
            if (!is_array($report)) {
                throw new InvalidArgumentException(
                    'Format data kegiatan tidak valid.'
                );
            }

            $fields = [
                'target',
                'activity',
                'personnel_strength',
                'location',
                'person_in_charge',
                'expected_result'
            ];

            $validated = [];

            foreach ($fields as $field) {
                $value = trim((string) ($report[$field] ?? ''));

                if ($value === '') {
                    throw new InvalidArgumentException(
                        'Semua kolom kegiatan wajib diisi. Periksa kegiatan nomor '
                        . ($index + 1) . '.'
                    );
                }

                $validated[$field] = $value;
            }

            $validatedReports[] = $validated;
        }

        if (empty($validatedReports)) {
            throw new InvalidArgumentException(
                'Minimal harus ada satu kegiatan.'
            );
        }

        $this->reportRepository->replaceByDay(
            $day,
            $validatedReports
        );
    }
}