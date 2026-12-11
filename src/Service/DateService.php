<?php

namespace Danish\SiTikAttendanceGenerator\Service;

use DateTimeImmutable;
use InvalidArgumentException;

class DateService
{
    /**
     * Mengambil seluruh hari kerja dalam rentang tanggal.
     *
     * Sabtu dan Minggu otomatis dilewati.
     * Tanggal libur tambahan dapat diberikan secara manual.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $holidayDates Daftar tanggal libur format Y-m-d
     *
     * @return DateTimeImmutable[]
     */
    public function getWorkingDays(
        string $startDate,
        string $endDate,
        array $holidayDates = []
    ): array {
        $start = $this->parseDate($startDate);
        $end = $this->parseDate($endDate);

        if ($start > $end) {
            throw new InvalidArgumentException(
                'Tanggal mulai tidak boleh melebihi tanggal selesai'
            );
        }

        $holidays = [];

        foreach ($holidayDates as $holidayDate) {
            if (!is_string($holidayDate)) {
                throw new InvalidArgumentException(
                    'Format tanggal libur tidak valid'
                );
            }

            $holiday = $this->parseDate($holidayDate);

            $holidays[$holiday->format('Y-m-d')] = true;
        }

        $dates = [];

        for (
            $date = $start;
            $date <= $end;
            $date = $date->modify('+1 day')
        ) {
            $dayOfWeek = (int) $date->format('N');

            // Sabtu dan Minggu otomatis libur.
            if ($dayOfWeek >= 6) {
                continue;
            }

            // Lewati tanggal libur tambahan.
            if (isset($holidays[$date->format('Y-m-d')])) {
                continue;
            }

            $dates[] = $date;
        }

        return $dates;
    }

    /**
     * Memvalidasi dan mengubah tanggal menjadi DateTimeImmutable.
     */
    private function parseDate(string $date): DateTimeImmutable
    {
        $parsedDate = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date
        );

        if (
            !$parsedDate ||
            $parsedDate->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException(
                'Format tanggal harus YYYY-MM-DD'
            );
        }

        return $parsedDate;
    }
}
