<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$members = $members ?? [];
?>

<div class="space-y-8">

    <!-- PAGE HEADER -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Generator Presensi
            </h1>
        </div>
    </div>

    <!-- GENERATE PDF -->
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <form action="/member/generate/pdf" method="GET" id="generate-form"
            class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

            <div>
                <label for="start_date" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Mulai
                </label>

                <input type="date" name="start_date" id="start_date" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label for="end_date" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Selesai
                </label>

                <input type="date" name="end_date" id="end_date" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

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

    <!-- MEMBERS TABLE -->
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div
            class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-semibold text-slate-900">
                    Members
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <a href="/member/edit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Edit
                </a>

            </div>
        </div>

        <?php if (empty($members)): ?>

            <!-- EMPTY STATE -->
            <div class="px-5 py-16 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-slate-400" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="10" cy="7" r="4" />
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>

                <h3 class="font-semibold text-slate-800">
                    Belum Ada Data Anggota
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Data anggota belum tersedia.
                </p>
            </div>

        <?php else: ?>

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">No.</th>
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Rank</th>
                            <th class="px-6 py-4 font-semibold">NRP</th>
                            <th class="px-6 py-4 font-semibold">Position</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($members as $index => $member): ?>
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 text-slate-500">
                                    <?= $index + 1 ?>
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    <?= e($member->name) ?>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    <?= e($member->rank) ?>
                                </td>

                                <td class="px-6 py-4 font-medium tabular-nums text-slate-700">
                                    <?= e($member->nrp) ?>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    <?= e($member->position) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

</div>

<script>
    const generateForm = document.getElementById('generate-form');
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');

    startDate.addEventListener('change', function () {
        endDate.min = this.value;

        if (endDate.value && endDate.value < this.value) {
            endDate.value = '';
        }
    });

    endDate.addEventListener('change', function () {
        startDate.max = this.value;
    });

    generateForm.addEventListener('submit', function (event) {
        if (startDate.value > endDate.value) {
            event.preventDefault();
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
            return;
        }
    });
</script>