<div class="mx-auto max-w-7xl space-y-8">

    <!-- Welcome -->
    <section>
        <p class="text-sm text-[#b18da5]">
            Welcome back, <?= htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8') ?>!
        </p>

        <h1 class="mt-2 text-3xl font-extrabold tracking-tight">
            Your workspace.
        </h1>

        <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#a78b9d]">
            Manage your personal website, update your information,
            and keep your digital presence up to date.
        </p>
    </section>

    <!-- Main Action -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#d9a8c1] via-[#c084a4] to-[#98718f] p-7 text-white shadow-xl shadow-[#c084a4]/20 md:p-10">

        <div class="relative z-10 max-w-xl">

            <span class="rounded-full border border-white/30 bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-widest">
                Visual Editor
            </span>

            <h2 class="mt-5 text-2xl font-extrabold md:text-3xl">
                Your website, your control.
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-white/80">
                Edit your profile, projects, skills, and other content
                directly from the public website.
            </p>

            <a
                href="/"
                target="_blank"
                class="mt-7 inline-flex items-center gap-3 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#946783] transition hover:bg-[#fff5fa]"
            >
                Open Visual Editor

                <span>↗</span>
            </a>

        </div>

        <div class="pointer-events-none absolute -right-10 -top-16 h-72 w-72 rounded-full border border-white/20"></div>
        <div class="pointer-events-none absolute -right-2 -top-8 h-56 w-56 rounded-full border border-white/20"></div>
        <div class="pointer-events-none absolute -bottom-28 right-28 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>

    </section>

    <!-- Information Cards -->
    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

        <article class="rounded-2xl border border-white/80 bg-white/70 p-6 shadow-sm backdrop-blur-xl">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#f5e5ee] text-xl">
                ◈
            </div>

            <h3 class="mt-5 font-bold">
                Personal Profile
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-[#a78b9d]">
                Manage your name, biography, profile photo, and contact information.
            </p>
        </article>

        <article class="rounded-2xl border border-white/80 bg-white/70 p-6 shadow-sm backdrop-blur-xl">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#f5e5ee] text-xl">
                ◇
            </div>

            <h3 class="mt-5 font-bold">
                Projects & Skills
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-[#a78b9d]">
                Update your portfolio projects, technologies, and achievements.
            </p>
        </article>

        <article class="rounded-2xl border border-white/80 bg-white/70 p-6 shadow-sm backdrop-blur-xl sm:col-span-2 xl:col-span-1">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#f5e5ee] text-xl">
                ✧
            </div>

            <h3 class="mt-5 font-bold">
                Experiences
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-[#a78b9d]">
                Maintain your professional experience and educational background.
            </p>
        </article>

    </section>

    <!-- Getting Started -->
    <section class="rounded-2xl border border-white/80 bg-white/70 p-6 shadow-sm backdrop-blur-xl">

        <h2 class="font-bold text-lg">
            Getting Started
        </h2>

        <p class="mt-2 text-sm text-[#a78b9d]">
            Your visual content management workflow.
        </p>

        <div class="mt-6 space-y-4">

            <div class="flex items-start gap-4">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#f5e5ee] text-sm font-bold">
                    1
                </span>

                <div>
                    <h3 class="text-sm font-bold">
                        Open your public website
                    </h3>

                    <p class="mt-1 text-xs text-[#a78b9d]">
                        Navigate to your personal profile.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#f5e5ee] text-sm font-bold">
                    2
                </span>

                <div>
                    <h3 class="text-sm font-bold">
                        Select an editable element
                    </h3>

                    <p class="mt-1 text-xs text-[#a78b9d]">
                        Use the floating pencil and trash controls.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#f5e5ee] text-sm font-bold">
                    3
                </span>

                <div>
                    <h3 class="text-sm font-bold">
                        Save your changes
                    </h3>

                    <p class="mt-1 text-xs text-[#a78b9d]">
                        Your content will be updated in the database.
                    </p>
                </div>
            </div>

        </div>

    </section>

</div>
