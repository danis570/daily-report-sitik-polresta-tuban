<?php

use Danish\SiTikAttendanceGenerator\Domain\ReportDay;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$reports = $reports ?? [];

$dayName = $day->indonesian();

?>

<div class="space-y-8">

    <!-- PAGE HEADER -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <p class="mt-2 text-lg text-slate-500">
                Daftar kegiatan hari
                <span class="font-semibold text-slate-700">
                    <?= e($dayName) ?>
                </span>.
            </p>
        </div>
    </div>


    <!-- ALERT -->
    <?php if (!empty($error)): ?>

            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="mt-0.5 shrink-0">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>

                <div>
                    <p class="text-sm font-bold">
                        Gagal menyimpan perubahan
                    </p>

                    <p class="mt-1 text-sm">
                        <?= e($error) ?>
                    </p>
                </div>

            </div>

    <?php endif; ?>


    <?php if (isset($_GET['success'])): ?>

            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>

                <div>
                    <p class="text-sm font-bold">
                        Berhasil!
                    </p>

                    <p class="text-sm">
                        Seluruh template kegiatan hari <?= e($dayName) ?> berhasil diperbarui.
                    </p>
                </div>

            </div>

    <?php endif; ?>

    <!-- FORM -->
    <form
        action="/report/update/<?= e($day->value) ?>"
        method="POST"
        id="report-form"
        class="space-y-6"
    >

        <!-- REPORT LIST HEADER -->
        <div class="flex justify-end sm:col-span-2">

            <button
                type="button"
                id="add-report"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>
                </svg>

                Tambah Kegiatan
            </button>

        </div>


        <!-- REPORT CONTAINER -->
        <div id="report-container" class="space-y-5">

            <?php foreach ($reports as $index => $report): ?>

                    <section class="report-item overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                        <!-- CARD HEADER -->
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">

                            <div class="flex items-center gap-3">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800">
                                        Kegiatan <?= $index + 1 ?>
                                    </h3>
                                </div>

                            </div>

                            <button
                                type="button"
                                class="remove-report inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"/>
                                    <path d="M8 6V4h8v2"/>
                                    <path d="m19 6-1 14H6L5 6"/>
                                    <path d="M10 11v5"/>
                                    <path d="M14 11v5"/>
                                </svg>

                                Hapus
                            </button>

                        </div>


                        <!-- CARD BODY -->
                        <div class="grid gap-5 p-5 sm:grid-cols-2">

                            <!-- SASARAN -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Sasaran
                                </label>

                                <input
                                    type="text"
                                    name="reports[<?= $index ?>][target]"
                                    value="<?= e($report->target) ?>"
                                    required
                                    placeholder="Contoh: Apel Pagi"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                >
                            </div>


                            <!-- KUAT PERSONEL -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Kuat Personel
                                </label>

                                <input
                                    type="text"
                                    name="reports[<?= $index ?>][personnel_strength]"
                                    value="<?= e($report->personnelStrength) ?>"
                                    required
                                    placeholder="Contoh: 4 anggota TIK"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                >
                            </div>


                            <!-- KEGIATAN -->
                            <div class="space-y-2 sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Kegiatan
                                </label>

                                <textarea
                                    name="reports[<?= $index ?>][activity]"
                                    rows="3"
                                    required
                                    placeholder="Deskripsikan kegiatan..."
                                    class="w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                ><?= e($report->activity) ?></textarea>
                            </div>


                            <!-- LOKASI -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Lokasi
                                </label>

                                <input
                                    type="text"
                                    name="reports[<?= $index ?>][location]"
                                    value="<?= e($report->location) ?>"
                                    required
                                    placeholder="Lokasi kegiatan"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                >
                            </div>


                            <!-- PENANGGUNG JAWAB -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Penanggung Jawab
                                </label>

                                <input
                                    type="text"
                                    name="reports[<?= $index ?>][person_in_charge]"
                                    value="<?= e($report->personInCharge) ?>"
                                    required
                                    placeholder="Nama penanggung jawab"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                >
                            </div>


                            <!-- EXPECTED RESULT -->
                            <div class="space-y-2 sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Hasil yang Ingin Dicapai
                                </label>

                                <textarea
                                    name="reports[<?= $index ?>][expected_result]"
                                    rows="3"
                                    required
                                    placeholder="Deskripsikan hasil yang ingin dicapai..."
                                    class="w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                ><?= e($report->expectedResult) ?></textarea>
                            </div>

                        </div>

                    </section>

            <?php endforeach; ?>

        </div>


        <!-- EMPTY STATE -->
        <div
            id="empty-state"
            class="<?= count($reports) > 0 ? 'hidden' : '' ?> rounded-xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center"
        >
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 6h13"/>
                    <path d="M8 12h13"/>
                    <path d="M8 18h13"/>
                    <path d="M3 6h.01"/>
                    <path d="M3 12h.01"/>
                    <path d="M3 18h.01"/>
                </svg>
            </div>

            <h3 class="mt-3 font-bold text-slate-700">
                Belum ada kegiatan
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Klik tombol Tambah Kegiatan untuk membuat template baru.
            </p>
        </div>


        <!-- FORM ACTIONS -->
        <div class="sticky bottom-0 z-10 -mx-5 border-t border-slate-200 bg-white/95 px-5 py-4 backdrop-blur sm:static sm:mx-0 sm:rounded-xl sm:border sm:px-5">

            <div class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center">

                <p class="text-xs text-slate-500">
                    Pastikan seluruh perubahan sudah benar sebelum menyimpan.
                </p>

                <button
                    type="submit"
                    id="save-button"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>

                    Simpan Seluruh Perubahan
                </button>

            </div>

        </div>

    </form>

</div>


<!-- JAVASCRIPT -->
<script>
    const container = document.getElementById('report-container');
    const addButton = document.getElementById('add-report');
    const form = document.getElementById('report-form');
    const totalReports = document.getElementById('total-reports');
    const emptyState = document.getElementById('empty-state');
    const saveButton = document.getElementById('save-button');

    let reportIndex = <?= count($reports) ?>;

    function updateReportNumbers() {
        const items = container.querySelectorAll('.report-item');

        items.forEach((item, index) => {
            item.querySelector('h3').textContent = `Kegiatan ${index + 1}`;

            item.querySelector('.report-number').textContent = index + 1;
        });

        totalReports.textContent = items.length;

        emptyState.classList.toggle('hidden', items.length > 0);
    }


    function createField(label, name, placeholder, textarea = false) {
        const wrapper = document.createElement('div');

        wrapper.className = 'space-y-2';

        const fieldLabel = document.createElement('label');

        fieldLabel.className = 'block text-sm font-semibold text-slate-700';
        fieldLabel.textContent = label;

        let field;

        if (textarea) {
            field = document.createElement('textarea');
            field.rows = 3;

            field.className = 'w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100';
        } else {
            field = document.createElement('input');
            field.type = 'text';

            field.className = 'w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100';
        }

        field.name = name;
        field.placeholder = placeholder;
        field.required = true;

        wrapper.appendChild(fieldLabel);
        wrapper.appendChild(field);

        return wrapper;
    }


    function addReport() {
        const index = reportIndex++;

        const item = document.createElement('section');

        item.className = 'report-item overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm';

        const header = document.createElement('div');

        header.className = 'flex items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4';

        header.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="report-number flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-700"></div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800"></h3>
                    <p class="text-xs text-slate-500">Template kegiatan harian</p>
                </div>
            </div>

            <button type="button" class="remove-report inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                Hapus
            </button>
        `;

        const body = document.createElement('div');

        body.className = 'grid gap-5 p-5 sm:grid-cols-2';

        body.appendChild(createField(
            'Sasaran',
            `reports[${index}][target]`,
            'Contoh: Apel Pagi'
        ));

        body.appendChild(createField(
            'Kuat Personel',
            `reports[${index}][personnel_strength]`,
            'Contoh: 4 anggota TIK'
        ));

        const activity = createField(
            'Kegiatan',
            `reports[${index}][activity]`,
            'Deskripsikan kegiatan...',
            true
        );

        activity.classList.add('sm:col-span-2');

        body.appendChild(activity);

        body.appendChild(createField(
            'Lokasi',
            `reports[${index}][location]`,
            'Lokasi kegiatan'
        ));

        body.appendChild(createField(
            'Penanggung Jawab',
            `reports[${index}][person_in_charge]`,
            'Nama penanggung jawab'
        ));

        const expectedResult = createField(
            'Hasil yang Ingin Dicapai',
            `reports[${index}][expected_result]`,
            'Deskripsikan hasil yang ingin dicapai...',
            true
        );

        expectedResult.classList.add('sm:col-span-2');

        body.appendChild(expectedResult);

        item.appendChild(header);
        item.appendChild(body);

        container.appendChild(item);

        updateReportNumbers();

        item.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        item.querySelector('input').focus();
    }


    addButton.addEventListener('click', addReport);


    container.addEventListener('click', (event) => {
        const button = event.target.closest('.remove-report');

        if (!button) {
            return;
        }

        const items = container.querySelectorAll('.report-item');

        if (items.length <= 1) {
            alert('Minimal harus ada satu kegiatan.');
            return;
        }

        if (!confirm('Yakin ingin menghapus kegiatan ini?')) {
            return;
        }

        button.closest('.report-item').remove();

        updateReportNumbers();
    });


    form.addEventListener('submit', (event) => {
        const items = container.querySelectorAll('.report-item');

        if (items.length === 0) {
            event.preventDefault();
            alert('Minimal harus ada satu kegiatan.');
            return;
        }

        if (!confirm('Simpan seluruh perubahan template kegiatan <?= e($dayName) ?>?')) {
            event.preventDefault();
            return;
        }

        saveButton.disabled = true;

        saveButton.textContent = 'Menyimpan perubahan...';
    });


    updateReportNumbers();
</script>
