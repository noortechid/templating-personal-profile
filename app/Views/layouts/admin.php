<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#f8eef2">

    <title>
        <?= htmlspecialchars($title ?? 'NOOR Admin', ENT_QUOTES, 'UTF-8') ?>
    </title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="min-h-screen bg-[#f8eef2] text-[#79566d]">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="hidden lg:flex w-72 shrink-0 flex-col border-r border-white/70 bg-white/50 backdrop-blur-xl p-6">

            <a href="/admin" class="flex items-center gap-3 mb-12">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#d9a8c1] to-[#a77b9c] flex items-center justify-center text-white font-extrabold text-lg">
                    N
                </div>

                <div>
                    <h1 class="font-extrabold text-xl tracking-wide">
                        NOOR
                    </h1>

                    <p class="text-xs text-[#b18da5]">
                        Admin Workspace
                    </p>
                </div>
            </a>

            <div class="mb-3">
                <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#b18da5]">
                    Workspace
                </p>
            </div>

            <nav class="space-y-2">

                <a
                    href="/admin"
                    class="flex items-center gap-3 rounded-xl bg-[#f5e5ee] px-4 py-3 text-sm font-bold text-[#946783]"
                >
                    <span>◈</span>
                    Dashboard
                </a>

                <a
                    href="/"
                    target="_blank"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#9d8195] transition hover:bg-white/80"
                >
                    <span>↗</span>
                    View Website
                </a>

            </nav>

            <div class="mt-auto rounded-2xl border border-[#f0dce7] bg-white/70 p-4">

                <p class="text-xs font-bold text-[#946783]">
                    NOOR Visual CMS
                </p>

                <p class="mt-2 text-xs leading-relaxed text-[#aa8da0]">
                    Manage your personal profile directly from your website.
                </p>

            </div>

        </aside>

        <!-- Main -->
        <main class="min-w-0 flex-1">

            <!-- Topbar -->
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-white/70 bg-[#f8eef2]/80 px-5 py-4 backdrop-blur-xl md:px-8">

                <div>
                    <p class="text-xs text-[#b18da5]">
                        NOOR / Workspace
                    </p>

                    <h2 class="font-bold text-lg">
                        Dashboard
                    </h2>
                </div>

                <div class="flex items-center gap-3">

                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold">
                            <?= htmlspecialchars($admin['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p class="text-xs text-[#b18da5]">
                            Administrator
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[#d9a8c1] to-[#a77b9c] font-bold text-white">
                        <?= strtoupper(substr($admin['username'] ?? 'A', 0, 1)) ?>
                    </div>

                    <form action="/admin/logout" method="POST">
                        <input
                            type="hidden"
                            name="_token"
                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <button
                            type="submit"
                            class="rounded-xl border border-[#ead6e2] bg-white/70 px-4 py-2 text-xs font-bold transition hover:bg-white"
                        >
                            Logout
                        </button>
                    </form>

                </div>

            </header>

            <!-- Content -->
            <div class="p-5 md:p-8">
                <?= $content ?>
            </div>

        </main>

    </div>

</body>
</html>
