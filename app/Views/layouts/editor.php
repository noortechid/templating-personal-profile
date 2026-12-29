<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#f8eef2">

    <title>
        <?= htmlspecialchars($title ?? 'NOOR Editor', ENT_QUOTES, 'UTF-8') ?>
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="h-screen overflow-hidden bg-[#eee8ef] text-[#79566d]">

    <!-- Workspace Background -->
    <div class="relative flex h-full flex-col overflow-hidden">

        <!-- Decorative Background -->
        <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-[#d9a8c1]/30 blur-3xl"></div>

        <div class="pointer-events-none absolute -bottom-40 -right-20 h-[500px] w-[500px] rounded-full bg-[#a98dbd]/20 blur-3xl"></div>

        <!-- Toolbar -->
        <header class="relative z-10 flex shrink-0 items-center justify-between border-b border-white/70 bg-white/60 px-5 py-3 backdrop-blur-xl md:px-8">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#d9a8c1] to-[#a77b9c] font-black text-white">
                    N
                </div>

                <div>
                    <h1 class="font-extrabold tracking-wide">
                        NOOR
                    </h1>

                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#b18da5]">
                        Visual Editor
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-2 md:gap-4">

                <span class="hidden text-xs font-semibold text-[#a78b9d] sm:block">
                    <?= htmlspecialchars($admin['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
                </span>

                <a
                    href="/admin"
                    class="rounded-xl border border-[#ead6e2] bg-white/80 px-3 py-2 text-xs font-bold transition hover:bg-white md:px-4"
                >
                    Dashboard
                </a>

                <form action="/admin/logout" method="POST">

                    <input
                        type="hidden"
                        name="_token"
                        value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <button
                        type="submit"
                        class="rounded-xl bg-[#c084a4] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#ad7394] md:px-4"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </header>

        <!-- Preview Workspace -->
        <main class="relative z-10 flex min-h-0 flex-1 items-center justify-center p-3 md:p-6">

            <div class="h-full w-full max-w-[1600px] overflow-hidden rounded-2xl border border-white/80 bg-white shadow-[0_20px_80px_rgba(121,86,109,0.15)] md:rounded-3xl">

                <?= $content ?? '' ?>

            </div>

        </main>

    </div>

</body>
</html>
