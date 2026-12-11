<?php

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SI TIK POLRESTA TUBAN</title>

    <link rel="stylesheet" href="/styles/output.css">
</head>

<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">

    <!-- MAIN -->
    <main class="flex flex-1 items-center justify-center px-5 py-12">

        <div class="w-full max-w-md">

            <!-- BRAND -->
            <div class="mb-8 flex flex-col items-center">

                <img src="/TIK_POLRI.png" alt="Logo TIK POLRI" class="mb-4 h-16 w-16 object-contain">

                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    SI TIK
                </h1>

                <p class="mt-1 text-xs font-medium tracking-wider text-slate-500">
                    POLRESTA TUBAN
                </p>

            </div>

            <!-- LOGIN CARD -->
            <div class="rounded-xl border border-slate-200 bg-white p-7 shadow-sm sm:p-8">

                <div class="mb-7">

                    <h2 class="text-xl font-bold text-slate-900">
                        Selamat Datang
                    </h2>

                </div>

                <!-- ERROR -->
                <?php if (!empty($error)): ?>

                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-600">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                <?php endif; ?>

                <!-- FORM -->
                <form action="/login" method="POST" class="space-y-5">

                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                    <!-- USERNAME -->
                    <div>

                        <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">
                            Username
                        </label>

                        <input type="text" id="username" name="username" autocomplete="username"
                            placeholder="Masukkan username" required autofocus
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        <input type="password" id="password" name="password" autocomplete="current-password"
                            placeholder="Masukkan password" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Masuk
                    </button>

                </form>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="mx-auto max-w-7xl px-5 py-6 text-center sm:px-8">

            <p class="mt-1 text-xs text-slate-400">
                SI TIK POLRESTA TUBAN
            </p>

            <p class="text-sm font-medium text-slate-600">
                &copy;
                <?= date('Y') ?>
                <span class="font-bold text-slate-800">
                    Teknik Informatika UNIROW Tuban
                </span>
            </p>

        </div>
    </footer>

</body>

</html>