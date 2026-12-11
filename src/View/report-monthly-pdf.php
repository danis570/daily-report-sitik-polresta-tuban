<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>
        Laporan Bulanan - <?= htmlspecialchars($monthName, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <style>
        @page {
            size: 33cm 21.5cm;
            margin-top: 2cm;
            margin-bottom: 1cm;
            margin-left: 3cm;
            margin-right: 1.5cm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12pt;
            color: #000;
            background: #fff;
        }

        .container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .document-header {
            position: relative;
            width: 100%;
            min-height: 60px;
            margin-bottom: 8px;
            margin-top: 8px;
        }

        .header-left {
            position: absolute;
            top: 0;
            left: 0;
            width: 42%;
            text-align: center;
            font-size: 12pt;
            line-height: 1.2;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .header-left .line {
            width: 77%;
            border-bottom: 1px solid #000;
            margin-top: 4px;
            margin-left: 51px;
        }

        .header-right {
            position: absolute;
            top: 0;
            right: 0;
            width: 42%;
            font-size: 12pt;
            line-height: 1.3;
            text-transform: uppercase;
        }

        .header-right table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header-right td {
            padding: 0.5px 0;
            vertical-align: top;
            border-bottom: none;
        }

        /* Jarak awal garis */
        .header-right .line-offset {
            width: 30%;
            border-bottom: none;
        }

        /* Kolom tulisan */
        .header-right .label {
            width: 35%;
            padding-left: 0;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid #000;
        }

        /* Kolom titik dua */
        .header-right .separator {
            width: 5%;
            text-align: center;
            border-bottom: 1px solid #000;
        }

        /* Kolom isi */
        .header-right .value {
            width: 30%;
            padding-left: 0;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid #000;
        }

        .header-right .colon {
            display: inline-block;
            transform: translateX(-40px);
        }

        .hidden-text {
            visibility: hidden;
        }

        .document-title {
            text-align: center;
            margin-top: 66px;
            margin-bottom: 8px;
            font-size: 12pt;
            font-weight: 700;
            text-transform: uppercase;
        }

        .document-title .title {
            text-decoration: underline;
            display: inline-block;
            padding-bottom: 2px;
        }

        .document-title .meta {
            width: 280px;
            margin: 6px auto 0;
            font-weight: 400;
            line-height: 1.2;
            padding-left: 60px;
            text-align: left;
            font-size: 12pt;
            text-transform: uppercase;
        }

        .document-title .meta>div {
            display: table;
            width: 100%;
        }

        .document-title .meta-label,
        .document-title .meta-separator,
        .document-title .meta-value {
            display: table-cell;
        }

        .document-title .meta-label {
            width: 110px;
            text-align: left;
        }

        .document-title .meta-separator {
            width: 15px;
            text-align: center;
        }

        .document-title .meta-value {
            text-align: left;
            white-space: nowrap;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            page-break-inside: auto;
            font-size: 12pt;
            margin-top: 22px;
            margin-bottom: 10px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000;
            padding: 8px 10px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
            line-height: 1.4;
        }

        .report-table thead {
            display: table-header-group;
        }

        .report-table th {
            text-align: center;
            font-weight: 700;
            vertical-align: middle;
            text-transform: uppercase;
            line-height: 1.05;
            font-size: 12pt;
        }

        .report-table .column-number {
            font-weight: 400;
            text-align: center;
            padding-top: 2px;
            padding-bottom: 2px;
        }

        .report-table .no {
            width: 5%;
            text-align: center;
        }

        .report-table .target {
            width: 14%;
        }

        .report-table .activity {
            width: 16%;
        }

        .report-table .personnel {
            width: 12%;
        }

        .report-table .location {
            width: 12%;
        }

        .report-table .pic {
            width: 13%;
        }

        .report-table .result {
            width: 21%;
        }

        .report-table .ket {
            width: 8%;
        }

        .report-table tbody tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .report-table tbody td {
            min-height: 50px;
        }

        .report-table ul {
            margin: 0;
            padding-left: 16px;
            line-height: 1.3;
            list-style-type: disc;
        }

        .report-table li {
            margin-bottom: 3px;
        }

        .signature {
            width: 100%;
            margin-top: 50px;
            page-break-inside: avoid;
        }

        .signature-box {
            width: 240px;
            margin-left: auto;
            text-align: center;
            font-size: 12pt;
            line-height: 1.3;
        }

        .signature-space {
            height: 80px;
        }

        .signature-name {
            font-weight: 400;
            text-decoration: none;
            width: 162px;
            margin: 0 auto 2px;
            padding-bottom: 2px;
            border-bottom: 1px solid #000;
            text-align: center;
        }

        .manual-date {
            display: inline-block;
            width: 35px;
            height: 16px;
            margin-left: 5px;
            margin-right: 5px;
            vertical-align: baseline;
        }

        /* Daftar kuat personel */
        .personnel-list {
            margin: 0;
            padding-left: 18px;
            line-height: 1.3;
        }

        /* Isi tetap mengambil ruang, tetapi tidak terlihat */
        .personnel-placeholder {
            visibility: hidden;
        }

        .personnel-list li {
            margin-bottom: 3px;
        }
    </style>
</head>

<body>

    <?php
    $hariIndonesia = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
    ];

    $bulanIndonesia = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember',
    ];

    $tanggalTtd =
        $signatureDate->format('d') . ' ' .
        $bulanIndonesia[$signatureDate->format('m')] . ' ' .
        $signatureDate->format('Y');

    /**
     * Memecah teks berdasarkan baris baru atau nomor urut.
     */
    $formatLines = static function (string $text): array {
        $lines = array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text)),
            fn($line) => $line !== ''
        );

        if (count($lines) <= 1 && preg_match('/\d+[\.\)]\s/', $text)) {
            $parts = preg_split(
                '/(?=\b\d+[\.\)]\s)/',
                $text,
                -1,
                PREG_SPLIT_NO_EMPTY
            );

            $lines = array_filter(
                array_map(
                    static function ($part) {
                        return trim(
                            preg_replace('/^\d+[\.\)]\s*/', '', trim($part))
                        );
                    },
                    $parts
                ),
                fn($line) => $line !== ''
            );
        }

        return array_values($lines);
    };
    ?>

    <div class="container">

        <!-- HEADER DOKUMEN -->

        <div class="document-header">

            <div class="header-left">
                <div>KEPOLISIAN NEGARA REPUBLIK INDONESIA</div>
                <div>DAERAH JAWA TIMUR</div>
                <div>RESOR KOTA TUBAN</div>
                <div class="line"></div>
            </div>

            <div class="header-right">
                <table>
                    <tr>
                        <td class="line-offset"></td>
                        <td class="label">LAMPIRAN</td>
                        <td class="separator"></td>
                        <td class="value"></td>
                    </tr>

                    <tr>
                        <td class="line-offset"></td>
                        <td class="label">PETUNJUK PELAKSANAAN KAPOLRI</td>
                        <td class="separator"></td>
                        <td class="value"></td>
                    </tr>

                    <tr>
                        <td class="line-offset"></td>
                        <td class="label">NO.POL</td>
                        <td class="separator">
                            <span class="colon">:</span>
                        </td>
                        <td class="value">
                            <span class="hidden-text"></span>JUKLAK 02/II/1993
                        </td>
                    </tr>

                    <tr>
                        <td class="line-offset"></td>
                        <td class="label">TANGGAL</td>
                        <td class="separator">
                            <span class="colon">:</span>
                        </td>
                        <td class="value">
                            <span class="hidden-text"></span>1 FEBRUARI 1993
                        </td>
                    </tr>
                </table>
            </div>

        </div>

        <!-- JUDUL -->

        <div class="document-title">

            <div class="title">
                <?= htmlspecialchars(
                    $isPlan
                    ? 'Rencana Kegiatan Bulan ' . $monthName
                    : 'Hasil Kegiatan Bulan ' . $monthName,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>

        </div>

        <!-- TABEL LAPORAN -->

        <table class="report-table">

            <colgroup>
                <col class="no">
                <col class="target">
                <col class="activity">
                <col class="personnel">
                <col class="location">
                <col class="pic">
                <col class="result">
                <col class="ket">
            </colgroup>

            <thead>
                <tr>
                    <th class="no">NO</th>
                    <th class="target">SASARAN</th>
                    <th class="activity">KEGIATAN</th>
                    <th class="personnel">KUAT PERS</th>
                    <th class="location">LOKASI</th>
                    <th class="pic">PENANGGUNG<br>JAWAB</th>
                    <th class="result">HASIL YANG<br>INGIN DICAPAI</th>
                    <th class="ket">KET</th>
                </tr>

                <tr>
                    <td class="column-number">1</td>
                    <td class="column-number">2</td>
                    <td class="column-number">3</td>
                    <td class="column-number">4</td>
                    <td class="column-number">5</td>
                    <td class="column-number">6</td>
                    <td class="column-number">7</td>
                    <td class="column-number">8</td>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($activities)): ?>

                    <?php foreach ($activities as $data): ?>

                        <tr>

                            <td class="no">
                                <?= htmlspecialchars((string) $data->no, ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data->target, ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?php $activityLines = $formatLines($data->activity); ?>

                                <?php if (count($activityLines) > 1): ?>

                                    <ul>
                                        <?php foreach ($activityLines as $line): ?>
                                            <li><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>

                                <?php elseif (count($activityLines) === 1): ?>

                                    <?= htmlspecialchars($activityLines[0], ENT_QUOTES, 'UTF-8') ?>

                                <?php else: ?>

                                    -

                                <?php endif; ?>
                            </td>

                            <td>

                                <?php

                                // Pecah nama personel berdasarkan baris.
                                $personnelNames = preg_split(
                                    '/\r\n|\r|\n/',
                                    $data->personnelStrength ?? ''
                                );

                                // Bersihkan tanda bullet dan spasi.
                                $personnelNames = array_filter(
                                    array_map(
                                        static function ($name) {

                                            return trim(
                                                preg_replace(
                                                    '/^\s*-\s*/u',
                                                    '',
                                                    $name
                                                )
                                            );
                                        },
                                        $personnelNames
                                    ),
                                    fn($name) => $name !== ''
                                );

                                ?>

                                <ol class="personnel-list <?= $isPlan ? 'personnel-placeholder' : '' ?>">

                                    <?php foreach ($personnelNames as $personnelName): ?>

                                        <li>
                                            <?= htmlspecialchars(
                                                $personnelName,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ol>

                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    str_replace("\n", '; ', $data->location),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data->personInCharge, ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?php $resultLines = $formatLines($data->expectedResult); ?>

                                <?php if (count($resultLines) > 1): ?>

                                    <ul>
                                        <?php foreach ($resultLines as $line): ?>
                                            <li><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>

                                <?php elseif (count($resultLines) === 1): ?>

                                    <?= htmlspecialchars($resultLines[0], ENT_QUOTES, 'UTF-8') ?>

                                <?php else: ?>

                                    -

                                <?php endif; ?>
                            </td>

                            <!-- KETERANGAN -->
                            <td>
                                <?= htmlspecialchars($data->keterangan ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align: center;">
                            Belum ada kegiatan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <!-- TANDA TANGAN -->

        <div class="signature">

            <div class="signature-box">

                <div>
                    Tuban,
                    <span class="manual-date"></span>
                    <?= htmlspecialchars($bulanIndonesia[$signatureDate->format('m')], ENT_QUOTES, 'UTF-8') ?>
                    <?= htmlspecialchars($signatureDate->format('Y'), ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div>
                    Ps.KASI TIK
                </div>

                <div class="signature-space"></div>

                <div class="signature-name">
                    INDRA DHEDY.S
                </div>

                <div>
                    AIPTU NRP 82031270
                </div>

            </div>

        </div>

    </div>

</body>

</html>