<div class="min-h-screen flex items-center justify-center px-6 py-12">

    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-[#79566d]">
                NOOR
            </h1>

            <p class="text-sm text-[#a78b9d] mt-2">
                Admin Dashboard
            </p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-white rounded-3xl shadow-xl p-8">

            <h2 class="text-xl font-bold text-[#79566d] mb-2">
                Welcome Back
            </h2>

            <p class="text-sm text-gray-500 mb-7">
                Sign in to manage your personal profile.
            </p>

            <?php if (!empty($error)): ?>
                <div class="mb-5 rounded-xl bg-red-50 border border-red-100 px-4 py-3 text-sm text-red-600">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="/admin/login" method="POST" class="space-y-5">

                <input
                    type="hidden"
                    name="_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div>
                    <label class="block text-sm font-semibold text-[#79566d] mb-2">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        autocomplete="username"
                        required
                        class="w-full rounded-xl border border-[#eadce5] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#c084a4] focus:ring-2 focus:ring-[#c084a4]/20"
                        placeholder="Enter your username"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#79566d] mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-[#eadce5] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#c084a4] focus:ring-2 focus:ring-[#c084a4]/20"
                        placeholder="Enter your password"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-[#c084a4] to-[#a77b9c] px-4 py-3 font-bold text-white shadow-lg shadow-[#c084a4]/20 transition hover:opacity-90"
                >
                    Sign In
                </button>

            </form>

        </div>

        <p class="text-center text-xs text-[#a78b9d] mt-6">
            &copy; <?= date('Y') ?> NOOR. All rights reserved.
        </p>

    </div>

</div>
