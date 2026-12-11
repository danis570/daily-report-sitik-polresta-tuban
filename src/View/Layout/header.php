<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'SI TIK POLRESTA TUBAN') ?></title>

    <link rel="stylesheet" href="/styles/output.css">
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">


    <!-- HEADER -->
    <header class="bg-slate-900 text-white shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">

            <!-- BRAND -->
            <div class="flex items-center gap-3">
                <img src="/TIK_POLRI.png" alt="Logo TIK POLRI" class="h-11 w-11 object-contain">

                <div>
                    <h1 class="text-lg font-bold tracking-wide">
                        SI TIK
                    </h1>

                    <p class="text-xs text-slate-400">
                        POLRESTA TUBAN
                    </p>
                </div>
            </div>

            <!-- LOGOUT -->
            <form action="/logout" method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin logout?')"
                    class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-600">
                    Logout
                </button>

            </form>

        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl gap-2 overflow-x-auto px-5 sm:px-8">

            <?php
            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

            $navigation = [
                [
                    'label' => 'Home',
                    'url' => '/',
                    'active' => $currentPath === '/'
                ],
                [
                    'label' => 'Absensi',
                    'url' => '/member-all&generate-attendace',
                    'active' => str_starts_with($currentPath, '/member')
                ],
                [
                    'label' => 'Laporan',
                    'url' => '/report-all&generate-report',
                    'active' => str_starts_with($currentPath, '/report')
                ],
            ];
            ?>

            <?php foreach ($navigation as $item): ?>
                <a href="<?= htmlspecialchars($item['url']) ?>" class="shrink-0 border-b-2 px-4 py-4 text-sm font-semibold transition
                    <?= $item['active']
                        ? 'border-blue-600 text-blue-600'
                        : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-900'
                        ?>">
                    <?= htmlspecialchars($item['label']) ?>
                </a>
            <?php endforeach; ?>

        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="mx-auto min-h-[70vh] max-w-7xl px-5 py-8 sm:px-8">