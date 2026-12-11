<?php

$members = $members ?? [];
$error = $error ?? null;
$success = $success ?? false;

function memberEditEscape(mixed $value): string
{
    return htmlspecialchars(
        is_scalar($value) ? (string) $value : '',
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Edit Anggota
            </h1>
        </div>
    </div>

    <!-- ALERT -->
    <?php if ($error): ?>
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Gagal menyimpan data</p>
            <p class="mt-1">
                <?= memberEditEscape($error) ?>
            </p>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <p class="font-semibold">Berhasil melakukan perubahan!</p>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form action="/member/update" method="POST" id="member-form" class="space-y-5">

        <!-- TABLE -->
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div
                class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
              

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="add-member"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        <span class="text-lg leading-none">+</span>
                        Tambah Anggota
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="w-24 px-4 py-4 font-semibold">Priority</th>
                            <th class="px-4 py-4 font-semibold">Name</th>
                            <th class="w-48 px-4 py-4 font-semibold">NRP</th>
                            <th class="w-40 px-4 py-4 font-semibold">Rank</th>
                            <th class="px-4 py-4 font-semibold">Position</th>
                            <th class="w-24 px-4 py-4 text-center font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody id="member-list" class="divide-y divide-slate-100">

                        <?php foreach ($members as $index => $member): ?>
                            <tr class="member-row align-top">
                                <td class="px-4 py-3">
                                    <input type="hidden" name="members[<?= $index ?>][id]"
                                        value="<?= memberEditEscape($member['id'] ?? '') ?>">

                                    <input type="number" name="members[<?= $index ?>][priority]"
                                        value="<?= memberEditEscape($member['priority'] ?? ($index + 1)) ?>" min="1"
                                        required
                                        class="member-input w-20 rounded-lg border border-slate-300 px-2 py-2 text-center font-semibold text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </td>

                                <td class="px-4 py-3">
                                    <input type="text" name="members[<?= $index ?>][name]"
                                        value="<?= memberEditEscape($member['name'] ?? '') ?>" maxlength="255" required
                                        placeholder="Nama anggota"
                                        class="member-input w-full min-w-56 rounded-lg border border-slate-300 px-3 py-2 text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </td>

                                <td class="px-4 py-3">
                                    <input type="text" name="members[<?= $index ?>][nrp]"
                                        value="<?= memberEditEscape($member['nrp'] ?? '') ?>" maxlength="30" required
                                        placeholder="NRP"
                                        class="member-input w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </td>

                                <td class="px-4 py-3">
                                    <input type="text" name="members[<?= $index ?>][rank]"
                                        value="<?= memberEditEscape($member['rank'] ?? '') ?>" maxlength="100" required
                                        placeholder="Pangkat"
                                        class="member-input w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </td>

                                <td class="px-4 py-3">
                                    <input type="text" name="members[<?= $index ?>][position]"
                                        value="<?= memberEditEscape($member['position'] ?? '') ?>" maxlength="255" required
                                        placeholder="Jabatan"
                                        class="member-input w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <button type="button"
                                        class="remove-member rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <div id="empty-state" class="<?= empty($members) ? '' : 'hidden' ?> px-5 py-12 text-center">
                <p class="font-semibold text-slate-700">
                    Belum ada anggota.
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Klik Add Member untuk menambahkan anggota.
                </p>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-5 py-3">
                <p class="text-xs text-slate-500">
                    Total : <span id="member-count-footer">
                        <?= count($members) ?>
                    </span>
                </p>
            </div>
        </section>

        <!-- SUBMIT -->
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="/member-all&generate-attendace"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Kembali
            </a>

            <button type="submit" id="save-button"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
    const memberList = document.getElementById('member-list');
    const addButton = document.getElementById('add-member');
    const memberForm = document.getElementById('member-form');
    const memberCount = document.getElementById('member-count');
    const memberCountFooter = document.getElementById('member-count-footer');
    const emptyState = document.getElementById('empty-state');
    const saveButton = document.getElementById('save-button');

    let memberIndex = <?= empty($members)
        ? 0
        : max(array_map('intval', array_keys($members))) + 1 ?>;

    function updateMemberCount() {
        const total = memberList.querySelectorAll('.member-row').length;

        memberCount.textContent = total;
        memberCountFooter.textContent = total;

        emptyState.classList.toggle('hidden', total > 0);
    }

    function createInput(name, value, placeholder, maxLength = 255) {
        const input = document.createElement('input');

        input.type = 'text';
        input.name = name;
        input.value = value;
        input.placeholder = placeholder;
        input.maxLength = maxLength;
        input.required = true;

        input.className =
            'member-input w-full min-w-40 rounded-lg border border-slate-300 px-3 py-2 text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100';

        return input;
    }

    function addMember() {
        const index = memberIndex++;

        const row = document.createElement('tr');
        row.className = 'member-row align-top';

        const priorityCell = document.createElement('td');
        priorityCell.className = 'px-4 py-3';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = `members[${index}][id]`;
        idInput.value = '';

        const priorityInput = document.createElement('input');
        priorityInput.type = 'number';
        priorityInput.name = `members[${index}][priority]`;
        priorityInput.value = memberList.querySelectorAll('.member-row').length + 1;
        priorityInput.min = '1';
        priorityInput.required = true;
        priorityInput.className =
            'member-input w-20 rounded-lg border border-slate-300 px-2 py-2 text-center font-semibold text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100';

        priorityCell.append(idInput, priorityInput);

        const nameCell = document.createElement('td');
        nameCell.className = 'px-4 py-3';
        nameCell.appendChild(
            createInput(`members[${index}][name]`, '', 'Nama anggota')
        );

        const nrpCell = document.createElement('td');
        nrpCell.className = 'px-4 py-3';
        nrpCell.appendChild(
            createInput(`members[${index}][nrp]`, '', 'NRP', 30)
        );

        const rankCell = document.createElement('td');
        rankCell.className = 'px-4 py-3';
        rankCell.appendChild(
            createInput(`members[${index}][rank]`, '', 'Pangkat', 100)
        );

        const positionCell = document.createElement('td');
        positionCell.className = 'px-4 py-3';
        positionCell.appendChild(
            createInput(`members[${index}][position]`, '', 'Jabatan')
        );

        const actionCell = document.createElement('td');
        actionCell.className = 'px-4 py-3 text-center';

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className =
            'remove-member rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50';
        removeButton.textContent = 'Remove';

        actionCell.appendChild(removeButton);

        row.append(
            priorityCell,
            nameCell,
            nrpCell,
            rankCell,
            positionCell,
            actionCell
        );

        memberList.appendChild(row);

        updateMemberCount();

        row.querySelector('input[name$="[name]"]').focus();
    }

    addButton.addEventListener('click', addMember);

    memberList.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-member');

        if (!button) {
            return;
        }

        const row = button.closest('.member-row');

        if (!row) {
            return;
        }

        if (!confirm('Yakin ingin menghapus anggota ini?')) {
            return;
        }

        row.remove();
        updateMemberCount();
    });

    memberForm.addEventListener('submit', function (event) {
        const rows = memberList.querySelectorAll('.member-row');

        if (rows.length === 0) {
            event.preventDefault();
            alert('Minimal harus ada satu anggota.');
            return;
        }

        if (!confirm('Simpan seluruh perubahan data anggota?')) {
            event.preventDefault();
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Saving Changes...';
        saveButton.classList.add('opacity-60', 'cursor-not-allowed');
    });

    updateMemberCount();
</script>