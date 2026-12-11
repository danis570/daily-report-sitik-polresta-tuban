<?php

namespace Danish\SiTikAttendanceGenerator\Service;

use DateTimeImmutable;
use Danish\SiTikAttendanceGenerator\Domain\Report;
use InvalidArgumentException;
use stdClass;

class WeeklyReportService
{
    /**
     * Mengolah seluruh template kegiatan menjadi laporan mingguan.
     *
     * @param Report[] $reports
     * @param DateTimeImmutable[] $workingDates
     *
     * @return stdClass[]
     */
    public function generate(
        array $reports,
        array $workingDates
    ): array {

        $reportsByDay = [];

        // Kelompokkan template berdasarkan hari.
        foreach ($reports as $report) {

            if (!$report instanceof Report) {
                throw new InvalidArgumentException(
                    'Data laporan harus berupa objek Report.'
                );
            }

            $reportsByDay[$report->day->value][] = $report;
        }

        $groupedReports = [];

        // Proses setiap tanggal kerja.
        foreach ($workingDates as $date) {

            if (!$date instanceof DateTimeImmutable) {
                throw new InvalidArgumentException(
                    'Tanggal kerja harus berupa DateTimeImmutable.'
                );
            }

            $dayName = $date->format('l');

            // Ambil template berdasarkan hari.
            $dailyReports = $reportsByDay[$dayName] ?? [];

            foreach ($dailyReports as $report) {

                // Gabungkan kolom yang perlu diperiksa.
                $activityText = implode(' ', [
                    $report->target,
                    $report->activity,
                    $report->expectedResult,
                ]);

                // Abaikan seluruh kegiatan yang berkaitan
                // dengan kata apel.
                if (preg_match('/\bapel\b/ui', $activityText)) {
                    continue;
                }

                // Normalisasi nama sasaran.
                $target = $this->normalizeTarget(
                    $report->target
                );

                // Gunakan lowercase sebagai kunci pengelompokan.
                $targetKey = mb_strtolower(
                    $target,
                    'UTF-8'
                );

                // Lewati jika sasaran kosong.
                if ($targetKey === '') {
                    continue;
                }

                // Buat kelompok baru.
                if (!isset($groupedReports[$targetKey])) {

                    $groupedReports[$targetKey] = [
                        'target' => $target,
                        'activities' => [],
                        'personnelStrengths' => [],
                        'locations' => [],
                        'personInCharges' => [],
                        'expectedResults' => [],
                        'frequency' => 0,
                    ];
                }

                // Hitung frekuensi pelaksanaan.
                $groupedReports[$targetKey]['frequency']++;

                // Gabungkan kegiatan.
                $this->addUniqueValue(
                    $groupedReports[$targetKey]['activities'],
                    $report->activity
                );

                // Gabungkan kuat personel.
                $this->addUniqueValue(
                    $groupedReports[$targetKey]['personnelStrengths'],
                    $report->personnelStrength
                );

                // Gabungkan lokasi.
                $this->addUniqueLocation(
                    $groupedReports[$targetKey]['locations'],
                    $report->location
                );

                // Gabungkan penanggung jawab.
                $this->addUniqueValue(
                    $groupedReports[$targetKey]['personInCharges'],
                    $report->personInCharge
                );

                // Gabungkan hasil yang ingin dicapai.
                $this->addUniqueValue(
                    $groupedReports[$targetKey]['expectedResults'],
                    $report->expectedResult
                );
            }
        }

        // Ubah hasil menjadi objek agar kompatibel dengan view PDF.
        $results = [];

        $number = 1;

        // Narasi khusus berdasarkan sasaran kegiatan.
        $narratives = [
            'pengecekan 110' => [
                'activity' => 'Pengecekan perangkat dan layanan jaringan 110.',
                'expectedResult' => 'Terlaksananya pengecekan perangkat dan layanan jaringan 110 dengan baik.',
            ],
        ];

        // Susun hasil akhir.
        $results = [];

        $number = 1;

        foreach ($groupedReports as $group) {

            $data = new stdClass();

            $data->no = $number++;

            $data->target = $group['target'];

            // Normalisasi sasaran untuk mencari narasi khusus.
            $targetKey = mb_strtolower(
                trim($group['target']),
                'UTF-8'
            );

            // Ambil narasi khusus jika tersedia.
            $narrative = $narratives[$targetKey] ?? null;

            // ==================================================
            // KEGIATAN
            // ==================================================

            $data->activity = $narrative['activity']
                ?? implode("\n", $group['activities']);

            // ==================================================
            // KUAT PERSONEL
            // ==================================================

            $personnel = array_map(
                fn(string $name): string => '- ' . trim($name),
                $group['personnelStrengths']
            );

            $data->personnelStrength = implode(
                "\n",
                $personnel
            );

            // ==================================================
            // LOKASI
            // ==================================================

            $data->location = implode(
                "\n",
                $group['locations']
            );

            // ==================================================
            // PENANGGUNG JAWAB
            // ==================================================

            $data->personInCharge = implode(
                "\n",
                $group['personInCharges']
            );

            // ==================================================
            // HASIL YANG INGIN DICAPAI
            // ==================================================

            $data->expectedResult = $narrative['expectedResult']
                ?? implode("\n", $group['expectedResults']);

            // ==================================================
            // FREKUENSI
            // ==================================================

            $data->frequency = $group['frequency'];

            // Keterangan untuk template PDF.
            $data->keterangan = sprintf(
                'Dilaksanakan %d kali.',
                $group['frequency']
            );

            // Alias untuk kompatibilitas template.
            $data->ket = $data->keterangan;

            $data->description = $data->keterangan;

            $results[] = $data;
        }

        return $results;
    }

    /**
     * Menyeragamkan nama sasaran kegiatan.
     */
    private function normalizeTarget(string $target): string
    {
        $target = trim(
            preg_replace('/\s+/', ' ', $target)
        );

        $normalized = mb_strtolower(
            $target,
            'UTF-8'
        );

        // Daftar nama sasaran yang dianggap sama.
        $aliases = [
            'perangkat 110' => 'Pengecekan 110',
            'pengecekan 110' => 'Pengecekan 110',
        ];

        return $aliases[$normalized] ?? $target;
    }

    /**
     * Menambahkan nilai unik tanpa membedakan huruf besar/kecil.
     */
    private function addUniqueValue(
        array &$values,
        string $value
    ): void {

        $value = trim($value);

        if ($value === '') {
            return;
        }

        $normalized = mb_strtolower(
            $value,
            'UTF-8'
        );

        foreach ($values as $existingValue) {

            if (
                mb_strtolower($existingValue, 'UTF-8')
                === $normalized
            ) {
                return;
            }
        }

        $values[] = $value;
    }

    /**
     * Menambahkan lokasi unik tanpa membedakan:
     * - Huruf besar dan kecil.
     * - Spasi berlebih.
     * - Tanda baca di akhir kalimat.
     */
    /**
     * Menambahkan lokasi unik berdasarkan kemiripan narasi.
     */
    private function addUniqueLocation(
        array &$locations,
        string $location
    ): void {

        $location = trim($location);

        if ($location === '') {
            return;
        }

        // Normalisasi lokasi untuk perbandingan.
        $normalize = function (string $value): string {

            $value = mb_strtolower($value, 'UTF-8');

            // Hilangkan awalan "di".
            $value = preg_replace('/^di\s+/u', '', $value);

            // Hilangkan kata "mako".
            $value = preg_replace('/\bmako\b/u', '', $value);

            // Hilangkan tanda baca dan rapikan spasi.
            $value = preg_replace('/[\p{P}\p{S}]+/u', ' ', $value);

            return trim(
                preg_replace('/\s+/u', ' ', $value)
            );
        };

        $normalized = $normalize($location);

        foreach ($locations as $existingLocation) {

            if (
                $normalize($existingLocation) === $normalized
            ) {
                return;
            }
        }

        $locations[] = $location;
    }
}
