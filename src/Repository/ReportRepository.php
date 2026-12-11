<?php

namespace Danish\SiTikAttendanceGenerator\Repository;

use Danish\SiTikAttendanceGenerator\Domain\Report;
use Danish\SiTikAttendanceGenerator\Domain\ReportDay;
use PDO;

class ReportRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM reports ORDER BY day, no");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];

        foreach ($rows as $row) {
            $results[] = $this->mapToDomain($row);
        }

        return $results;
    }

    public function getById(int $id): ?Report
    {
        $stmt = $this->pdo->prepare("SELECT * FROM reports WHERE id = ?");
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->mapToDomain($row);
    }

    public function getByDay(ReportDay $day): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM reports WHERE day = ? ORDER BY no ASC"
        );

        $stmt->execute([$day->value]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(
            fn(array $row) => $this->mapToDomain($row),
            $rows
        );
    }

    /**
     * Mengganti seluruh kegiatan dalam satu hari.
     *
     * Operasi dilakukan dalam satu transaksi.
     */
    public function replaceByDay(
        ReportDay $day,
        array $reports
    ): void {
        try {
            $this->pdo->beginTransaction();

            // Hapus seluruh template hari yang dipilih.
            $delete = $this->pdo->prepare(
                "DELETE FROM reports WHERE day = ?"
            );

            $delete->execute([$day->value]);

            // Masukkan kembali seluruh data terbaru.
            $insert = $this->pdo->prepare(
                "INSERT INTO reports (
                no,
                target,
                activity,
                personnel_strength,
                location,
                person_in_charge,
                expected_result,
                day
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            foreach ($reports as $index => $report) {
                $insert->execute([
                    $index + 1,
                    $report['target'],
                    $report['activity'],
                    $report['personnel_strength'],
                    $report['location'],
                    $report['person_in_charge'],
                    $report['expected_result'],
                    $day->value
                ]);
            }

            $this->pdo->commit();

        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    private function mapToDomain(array $row): Report
    {
        $report = new Report();

        $report->id = (int) $row['id'];
        $report->no = (int) $row['no'];
        $report->target = $row['target'];
        $report->activity = $row['activity'];
        $report->personnelStrength = $row['personnel_strength'];
        $report->location = $row['location'];
        $report->personInCharge = $row['person_in_charge'];
        $report->expectedResult = $row['expected_result'];
        $report->day = ReportDay::from($row['day']);

        return $report;
    }
}