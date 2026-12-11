<?php

$formatter = new IntlDateFormatter(
    'id_ID',
    IntlDateFormatter::LONG,
    IntlDateFormatter::NONE,
    'Asia/Jakarta',
    IntlDateFormatter::GREGORIAN,
    'd MMMM yyyy'
);


$dayNames = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => "Jum'at",
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu',
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <style>
        @page {
            size: 21cm 33cm portrait;
            margin: 2cm 2cm 1.5cm 2cm;
        }

        * {
            box-sizing: border-box;
        }

        @font-face {
            font-family: "Arial Narrow";
            src: url("../public/fonts/ARIALN.TTF") format("truetype");
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: "Arial Narrow";
            src: url("../public/fonts/ARIALNB.TTF") format("truetype");
            font-weight: bold;
            font-style: normal;
        }

        @font-face {
            font-family: "Arial Narrow";
            src: url("../public/fonts/ARIALNI.TTF") format("truetype");
            font-weight: normal;
            font-style: italic;
        }

        @font-face {
            font-family: "Arial Narrow";
            src: url("../public/fonts/ARIALNBI.TTF") format("truetype");
            font-weight: bold;
            font-style: italic;
        }

        body {
            font-family: "Arial Narrow";
            font-size: 12pt;
            color: #000;
        }

        .page {
            width: 100%;
        }

        .kop {
            width: 300px;
            text-align: center;
            line-height: 1.1;
            margin-bottom: 24px;
            font-size: 12pt;
        }

        .kop .line {
            border-bottom: 1px solid #000;
            margin-top: 4px;
        }

        .heading {
            text-align: center;
            margin-top: 40px;
            margin-bottom: 20px;
            line-height: 1;
        }

        .heading h3 {
            font-size: 12pt;
            margin: 0;
            font-weight: bold;
        }

        .heading p {
            font-size: 12pt;
            margin: 0;
        }

        /* TABEL ABSENSI */
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .attendance-table th {
            font-weight: normal;
        }

        .attendance-table th,
        .attendance-table td {
            line-height: 1.1;
            border: 1px solid #000;
            padding: 4px 3px;
            text-align: center;
            vertical-align: middle;
            font-size: 12pt;
            overflow-wrap: break-word;
        }

        .member-row {
            height: 27px;
        }

        /* FOOTER */
        .footer {
            margin-top: 25px;
            width: 100%;
        }

        .footer table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer table,
        .footer td {
            border: none;
        }

        .footer td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 12pt;
            padding: 0 5px;
        }

        .sign-name {
            font-weight: normal;
            text-decoration: underline;
        }

        .sign-name-right {
            display: inline-block;
            width: 297px;
            text-align: center;
            border-bottom: 1.2px solid #000;
            text-decoration: none;
        }

        .sign-role {
            height: 50px;
            vertical-align: top;
            white-space: nowrap;
        }

        .signature-space {
            height: 105px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <?php foreach ($dates as $dateIndex => $date): ?>

        <div class="page">

            <!-- KOP SURAT -->
            <div class="kop">
                KEPOLISIAN NEGARA REPUBLIK INDONESIA<br>
                DAERAH JAWA TIMUR<br>
                RESOR KOTA TUBAN

                <div class="line"></div>
            </div>

            <!-- JUDUL -->
            <div class="heading">
                <h3>DAFTAR HADIR SI TIK POLRESTA TUBAN</h3>

                <p>
                    Hari : <?= $dayNames[$date->format('l')] ?>
                    / Tanggal : <?= $formatter->format($date) ?>
                </p>
            </div>

            <!-- TABEL ABSENSI -->
            <table class="attendance-table">

                <thead>
                    <tr>
                        <th rowspan="2" width="5%">NO</th>
                        <th rowspan="2" width="23%">NAMA</th>
                        <th rowspan="2" width="14%">PANGKAT<br>NRP</th>
                        <th rowspan="2" width="17%">JABATAN</th>
                        <th colspan="2" width="18%">JAM KEHADIRAN</th>
                        <th colspan="2" width="22%">TANDA TANGAN</th>
                    </tr>

                    <tr>
                        <th width="9.5%">DATANG</th>
                        <th width="9%">PULANG</th>
                        <th width="11.5%">DATANG</th>
                        <th width="11%">PULANG</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($members as $index => $member): ?>

                        <tr class="member-row">

                            <!-- NOMOR -->
                            <td>
                                <?= htmlspecialchars((string) $member->priority) ?>
                            </td>

                            <!-- NAMA -->
                            <td style="text-align: left;">
                                <?= htmlspecialchars($member->name) ?>
                            </td>

                            <!-- PANGKAT / NRP -->
                            <td>
                                <?= htmlspecialchars($member->rank) ?><br>
                                <?= htmlspecialchars($member->nrp) ?>
                            </td>

                            <!-- JABATAN -->
                            <td>
                                <?= htmlspecialchars($member->position) ?>
                            </td>

                            <!-- JAM DATANG -->
                            <td>08.00</td>

                            <!-- JAM PULANG -->
                            <td>15.00</td>

                            <!-- TANDA TANGAN DATANG -->
                            <td></td>

                            <!-- TANDA TANGAN PULANG -->
                            <td></td>

                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- TANDA TANGAN PEJABAT -->
            <div class="footer">

                <p style="text-align: right; margin: 15 85px 0px 0;">
                    Tuban, <?= $formatter->format($date) ?>
                </p>

                <table>
                    <tr>
                        <td>
                            <div class="sign-role">
                                Mengetahui<br>
                                a.n. KEPALA KEPOLISIAN RESOR KOTA TUBAN<br>
                                WAKA
                            </div>

                            <div class="signature-space"></div>

                            <span class="sign-name sign-name-right">
                                WINDY SYAFUTRA, S.H., M.Med.Kom.
                            </span>
                            <br>
                            <div style="margin-top: -4px;">AJUN KOMISARIS BESAR POLISI
                                NRP 78101256</div>
                        </td>

                        <td>
                            <div class="sign-role">
                                <br>
                                PS. KASI TIK
                            </div>

                            <div class="signature-space"></div>

                            <span class="sign-name">INDRA DHEDY SETIAWAN, A.Md.</span>
                            <br>
                            <div style="margin-top: -4px;">
                                AIPTU NRP 82031270
                            </div>
                        </td>
                    </tr>
                </table>

            </div>

        </div>

        <?php if ($dateIndex < count($dates) - 1): ?>
            <div class="page-break"></div>
        <?php endif; ?>

    <?php endforeach; ?>

</body>

</html>