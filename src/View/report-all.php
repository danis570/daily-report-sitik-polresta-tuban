<?php

use Danish\SiTikAttendanceGenerator\Domain\ReportDay;

function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Kelompokkan laporan berdasarkan hari.
$groupedReports = [];

foreach (ReportDay::cases() as $day) {
    $groupedReports[$day->value] = [];
}

foreach ($reports as $report) {
    $groupedReports[$report->day->value][] = $report;
}

?>

<div class="space-y-8">

    <!-- ====================================================== -->
    <!-- PAGE HEADER -->
    <!-- ====================================================== -->

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Generator Laporan
            </h1>
        </div>

    </div>


    <!-- ====================================================== -->
    <!-- GENERATOR LAPORAN HARIAN -->
    <!-- ====================================================== -->

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-slate-900">
                Laporan Harian
            </h2>
        </div>

        <form action="/report/generate/pdf" method="GET" id="generate-daily-form"
            class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

            <!-- TANGGAL MULAI -->
            <div>

                <label for="daily-start-date" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Mulai
                </label>

                <input type="date" name="start_date" id="daily-start-date" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>


            <!-- TANGGAL SELESAI -->
            <div>

                <label for="daily-end-date" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Selesai
                </label>

                <input type="date" name="end_date" id="daily-end-date" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>


            <!-- BUTTON -->
            <div class="flex justify-end sm:col-span-2">

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8M8 17h8" />
                    </svg>

                    Generate PDF

                </button>

            </div>

        </form>

    </section>


    <!-- ====================================================== -->
    <!-- GENERATOR LAPORAN MINGGUAN -->
    <!-- ====================================================== -->

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">

            <h2 class="font-semibold text-slate-900">
                Laporan Mingguan
            </h2>

        </div>


        <form action="/report/generate/weekly/pdf" method="GET" id="generate-weekly-form"
            class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

            <!-- BULAN MULAI -->
            <div>

                <label for="weekly-month-start" class="mb-2 block text-sm font-medium text-slate-700">
                    Bulan Mulai
                </label>

                <input type="month" name="month_start" id="weekly-month-start" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>


            <!-- BULAN SELESAI -->
            <div>

                <label for="weekly-month-end" class="mb-2 block text-sm font-medium text-slate-700">
                    Bulan Selesai
                </label>

                <input type="month" name="month_end" id="weekly-month-end" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>


            <!-- ====================================================== -->
            <!-- HARI LIBUR MANUAL -->
            <!-- ====================================================== -->

            <div class="sm:col-span-2">

                <label class="flex cursor-pointer items-center gap-3">

                    <input type="checkbox" id="weekly-enable-holidays"
                        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                    <span class="text-sm font-medium text-slate-700">
                        Tambahkan Hari Libur
                    </span>

                </label>


                <div id="weekly-holiday-container" class="mt-4 hidden">

                    <textarea name="holiday_dates" id="weekly-holiday-dates" rows="4" disabled
                        placeholder="2026-01-01&#10;2026-01-16&#10;2026-02-17"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>

                </div>

            </div>


            <!-- ====================================================== -->
            <!-- BUTTON GENERATE MINGGUAN -->
            <!-- ====================================================== -->

            <div class="flex justify-end sm:col-span-2">

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8M8 17h8" />
                    </svg>

                    Generate PDF

                </button>

            </div>



        </form>

    </section>


    <!-- ====================================================== -->
    <!-- GENERATOR LAPORAN BULANAN -->
    <!-- ====================================================== -->

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">

            <h2 class="font-semibold text-slate-900">
                Laporan Bulanan
            </h2>

        </div>

        <form action="/report/generate/monthly/pdf" method="GET" id="generate-monthly-form"
            class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

            <!-- BULAN MULAI -->
            <div>

                <label for="monthly-month-start" class="mb-2 block text-sm font-medium text-slate-700">
                    Bulan Mulai
                </label>

                <input type="month" name="month_start" id="monthly-month-start" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>

            <!-- BULAN SELESAI -->
            <div>

                <label for="monthly-month-end" class="mb-2 block text-sm font-medium text-slate-700">
                    Bulan Selesai
                </label>

                <input type="month" name="month_end" id="monthly-month-end" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>

            <!-- HARI LIBUR MANUAL -->
            <div class="sm:col-span-2">

                <label class="flex cursor-pointer items-center gap-3">

                    <input type="checkbox" id="monthly-enable-holidays"
                        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                    <span class="text-sm font-medium text-slate-700">
                        Tambahkan Hari Libur
                    </span>

                </label>

                <div id="monthly-holiday-container" class="mt-4 hidden">

                    <textarea name="holiday_dates" id="monthly-holiday-dates" rows="4" disabled
                        placeholder="2026-01-01&#10;2026-01-16&#10;2026-02-17"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>

                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end sm:col-span-2">

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8M8 17h8" />
                    </svg>

                    Generate PDF

                </button>

            </div>

        </form>

    </section>

    <script>

        // ======================================================
        // GENERATOR BULANAN
        // ======================================================

        const monthlyForm = document.getElementById(
            'generate-monthly-form'
        );

        const monthlyMonthStart = document.getElementById(
            'monthly-month-start'
        );

        const monthlyMonthEnd = document.getElementById(
            'monthly-month-end'
        );

        const monthlyEnableHolidays = document.getElementById(
            'monthly-enable-holidays'
        );

        const monthlyHolidayContainer = document.getElementById(
            'monthly-holiday-container'
        );

        const monthlyHolidayDates = document.getElementById(
            'monthly-holiday-dates'
        );


        // ======================================================
        // TOGGLE HARI LIBUR
        // ======================================================

        function updateMonthlyHolidayInput() {

            const enabled = monthlyEnableHolidays.checked;

            monthlyHolidayContainer.classList.toggle(
                'hidden',
                !enabled
            );

            monthlyHolidayDates.disabled = !enabled;

        }

        monthlyEnableHolidays.addEventListener(
            'change',
            updateMonthlyHolidayInput
        );

        updateMonthlyHolidayInput();


        // ======================================================
        // VALIDASI RENTANG BULAN
        // ======================================================

        monthlyMonthStart.addEventListener('change', function () {

            monthlyMonthEnd.min = this.value;

            if (
                monthlyMonthEnd.value &&
                monthlyMonthEnd.value < this.value
            ) {
                monthlyMonthEnd.value = '';
            }

        });

        monthlyMonthEnd.addEventListener('change', function () {

            monthlyMonthStart.max = this.value;

        });


        // ======================================================
        // VALIDASI TANGGAL LIBUR
        // ======================================================

        function isValidMonthlyDate(dateString) {

            if (!/^\d{4}-\d{2}-\d{2}$/.test(dateString)) {
                return false;
            }

            const [year, month, day] = dateString
                .split('-')
                .map(Number);

            const date = new Date(year, month - 1, day);

            return (
                date.getFullYear() === year &&
                date.getMonth() === month - 1 &&
                date.getDate() === day
            );

        }


        // ======================================================
        // VALIDASI SUBMIT BULANAN
        // ======================================================

        monthlyForm.addEventListener('submit', function (event) {

            if (
                monthlyMonthStart.value &&
                monthlyMonthEnd.value &&
                monthlyMonthStart.value > monthlyMonthEnd.value
            ) {

                event.preventDefault();

                alert(
                    'Bulan mulai tidak boleh melebihi bulan selesai.'
                );

                return;

            }

            if (!monthlyEnableHolidays.checked) {
                return;
            }

            if (monthlyHolidayDates.value.trim() === '') {
                return;
            }

            const dates = monthlyHolidayDates.value
                .split(/\r?\n/)
                .map(date => date.trim())
                .filter(date => date !== '');

            const invalidDate = dates.some(function (date) {
                return !isValidMonthlyDate(date);
            });

            if (invalidDate) {

                event.preventDefault();

                alert(
                    'Format tanggal libur tidak valid. Gunakan YYYY-MM-DD.'
                );

            }

        });

    </script>

    <!-- ====================================================== -->
    <!-- REPORT BY DAY -->
    <!-- ====================================================== -->

    <div class="space-y-6">

        <?php foreach ($groupedReports as $day => $dayReports): ?>

            <?php
            $dayName = ReportDay::from($day)->indonesian();
            ?>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <!-- DAY HEADER -->
                <div
                    class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                    <div>

                        <h3 class="font-semibold text-slate-900">
                            <?= e($dayName) ?>
                        </h3>

                    </div>

                    <a href="/report/edit/<?= e($day) ?>"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Edit
                    </a>

                </div>


                <!-- TABLE -->
                <?php if (empty($dayReports)): ?>

                    <!-- EMPTY STATE -->
                    <div class="px-5 py-16 text-center">

                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-slate-400" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>

                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Belum Ada Kegiatan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Belum ada template kegiatan untuk hari <?= e($dayName) ?>.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[1100px] text-left text-sm">

                            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                                <tr>

                                    <th class="px-6 py-4 font-semibold">
                                        No.
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Sasaran
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Kegiatan
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Kuat Pers
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Lokasi
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Penanggung Jawab
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Hasil yang Ingin Dicapai
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100">

                                <?php foreach ($dayReports as $report): ?>

                                    <tr class="transition hover:bg-slate-50">

                                        <td class="px-6 py-4 text-slate-500">
                                            <?= e((string) $report->no) ?>
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            <?= e($report->target) ?>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">
                                            <?= nl2br(e($report->activity)) ?>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">
                                            <?= e($report->personnelStrength) ?>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">
                                            <?= e($report->location) ?>
                                        </td>

                                        <td class="px-6 py-4 font-medium text-slate-700">
                                            <?= e($report->personInCharge) ?>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">
                                            <?= nl2br(e($report->expectedResult)) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </section>

        <?php endforeach; ?>

    </div>

</div>


<!-- ========================================================== -->
<!-- JAVASCRIPT -->
<!-- ========================================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ======================================================
        // GENERATOR HARIAN
        // ======================================================

        const dailyForm = document.getElementById(
            'generate-daily-form'
        );

        const dailyStartDate = document.getElementById(
            'daily-start-date'
        );

        const dailyEndDate = document.getElementById(
            'daily-end-date'
        );


        // Validasi tanggal mulai harian.
        dailyStartDate.addEventListener('change', function () {

            dailyEndDate.min = this.value;

            if (
                dailyEndDate.value &&
                dailyEndDate.value < this.value
            ) {
                dailyEndDate.value = '';
            }

        });


        // Validasi tanggal selesai harian.
        dailyEndDate.addEventListener('change', function () {

            dailyStartDate.max = this.value;

        });


        // Validasi submit harian.
        dailyForm.addEventListener('submit', function (event) {

            if (
                dailyStartDate.value &&
                dailyEndDate.value &&
                dailyStartDate.value > dailyEndDate.value
            ) {

                event.preventDefault();

                alert(
                    'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.'
                );

            }

        });


        // ======================================================
        // GENERATOR MINGGUAN
        // ======================================================

        const weeklyForm = document.getElementById(
            'generate-weekly-form'
        );

        const weeklyMonthStart = document.getElementById(
            'weekly-month-start'
        );

        const weeklyMonthEnd = document.getElementById(
            'weekly-month-end'
        );

        const weeklyEnableHolidays = document.getElementById(
            'weekly-enable-holidays'
        );

        const weeklyHolidayContainer = document.getElementById(
            'weekly-holiday-container'
        );

        const weeklyHolidayDates = document.getElementById(
            'weekly-holiday-dates'
        );


        // ======================================================
        // TOGGLE HARI LIBUR
        // ======================================================

        function updateHolidayInput() {

            const enabled = weeklyEnableHolidays.checked;

            weeklyHolidayContainer.classList.toggle(
                'hidden',
                !enabled
            );

            weeklyHolidayDates.disabled = !enabled;

        }

        weeklyEnableHolidays.addEventListener(
            'change',
            updateHolidayInput
        );

        // Kondisi awal.
        updateHolidayInput();


        // ======================================================
        // VALIDASI RENTANG BULAN
        // ======================================================

        weeklyMonthStart.addEventListener('change', function () {

            weeklyMonthEnd.min = this.value;

            if (
                weeklyMonthEnd.value &&
                weeklyMonthEnd.value < this.value
            ) {

                weeklyMonthEnd.value = '';

            }

        });


        weeklyMonthEnd.addEventListener('change', function () {

            weeklyMonthStart.max = this.value;

        });


        // ======================================================
        // VALIDASI TANGGAL LIBUR
        // ======================================================

        function isValidDate(dateString) {

            if (!/^\d{4}-\d{2}-\d{2}$/.test(dateString)) {
                return false;
            }

            const [year, month, day] = dateString
                .split('-')
                .map(Number);

            // Gunakan waktu lokal agar tidak terpengaruh UTC.
            const date = new Date(year, month - 1, day);

            return (
                date.getFullYear() === year &&
                date.getMonth() === month - 1 &&
                date.getDate() === day
            );

        }


        // ======================================================
        // VALIDASI SUBMIT MINGGUAN
        // ======================================================

        weeklyForm.addEventListener('submit', function (event) {

            // Validasi bulan.
            if (
                weeklyMonthStart.value &&
                weeklyMonthEnd.value &&
                weeklyMonthStart.value > weeklyMonthEnd.value
            ) {

                event.preventDefault();

                alert(
                    'Bulan mulai tidak boleh melebihi bulan selesai.'
                );

                return;

            }


            // Jika fitur hari libur tidak diaktifkan,
            // tidak perlu memvalidasi tanggal libur.
            if (!weeklyEnableHolidays.checked) {
                return;
            }


            // Jika textarea kosong, lanjutkan.
            if (weeklyHolidayDates.value.trim() === '') {
                return;
            }


            // Ambil seluruh tanggal libur.
            const dates = weeklyHolidayDates.value
                .split(/\r?\n/)
                .map(date => date.trim())
                .filter(date => date !== '');


            // Cari tanggal yang tidak valid.
            const invalidDate = dates.some(function (date) {

                return !isValidDate(date);

            });


            if (invalidDate) {

                event.preventDefault();

                alert(
                    'Format tanggal libur tidak valid. Gunakan YYYY-MM-DD.'
                );

                return;

            }

        });

    });
</script>