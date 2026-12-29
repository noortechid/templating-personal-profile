<main>

    <!-- =================================
         HERO
    ================================== -->

    <section id="home" class="relative h-screen min-h-[760px] flex items-center pt-32 pb-20 overflow-hidden">

        <div class="decorative-circle w-[400px] h-[400px] bg-[#ec8fc4]/15 blur-3xl -top-20 -right-20"></div>
        <div class="decorative-circle w-[300px] h-[300px] bg-[#dbc4d7]/35 blur-3xl bottom-0 left-0"></div>

        <span class="flower-decoration text-6xl top-32 right-[8%]">✿</span>
        <span class="flower-decoration text-4xl bottom-24 left-[8%]">❀</span>
        <span class="flower-decoration text-3xl top-[55%] right-[48%]">✿</span>

        <div class="site-container relative">

            <div class="grid lg:grid-cols-[1.2fr_.8fr] gap-14 items-center">

                <!-- Hero content -->
                <div class="reveal">

                    <!-- Short Bio -->
                    <div
                        class="visual-editor-target mb-7"
                        data-entity="profile"
                        data-id="<?= (int) ($profile['id'] ?? 0) ?>"
                        data-field="short_bio"
                    >

                        <div class="eyebrow">
                            <?= $escape($profile['short_bio'] ?? '') ?>
                        </div>

                        <?php require __DIR__ . '/../../components/editor-controls.php'; ?>

                    </div>
<div
    class="visual-editor-target"
    data-entity="hero-headline"
    data-id="<?= (int) $profile['id'] ?>"
>
    <h1
        id="hero-headline"
        class="text-[clamp(3.5rem,8vw,6.5rem)] font-black leading-[.98] tracking-[-.075em] text-[#65475b]"
    >
        <?= $escape($profile['hero_headline']['line_1'] ?? 'Building') ?><br>

        <span class="gradient-text">
            <?= $escape($profile['hero_headline']['line_2'] ?? 'digital') ?>
        </span><br>

        <?= $escape($profile['hero_headline']['line_3'] ?? 'experiences') ?><span class="text-[#ec8fc4]"><?= $escape($profile['hero_headline']['suffix'] ?? '.') ?></span>
    </h1>

    <?php if (!empty($isAdmin)): ?>
        <div class="visual-editor-controls">
            <button
                type="button"
                class="visual-editor-btn visual-editor-edit"
                data-headline-action="edit"
                title="Edit headline"
            >
                ✎
            </button>
        </div>
    <?php endif; ?>
</div>
                   <div class="mt-8 max-w-lg">

                        <!-- About -->
                        <div
                            class="visual-editor-target"
                            data-entity="profile"
                            data-id="<?= (int) ($profile['id'] ?? 0) ?>"
                            data-field="about"
                        >

                            <p class="text-base md:text-lg leading-8 text-[#997d91] font-semibold">
                                <?= $escape($profile['about'] ?? '') ?>
                            </p>

                            <?php require __DIR__ . '/../../components/editor-controls.php'; ?>

                        </div>

                    </div>

                    <div class="flex flex-wrap gap-4 mt-9">

                        <a href="#projects" class="soft-button primary-button">
                            Explore Projects
                            <span>↗</span>
                        </a>

                        <a href="#about" class="soft-button">
                            More About Me
                            <span>↓</span>
                        </a>

                    </div>

<div class="flex flex-wrap items-center gap-6 mt-12">

    <?php foreach (($profile['hero_stats'] ?? []) as $index => $stat): ?>

        <div
            class="visual-editor-target"
            data-entity="hero-stat"
            data-id="<?= (int) $profile['id'] ?>"
            data-index="<?= (int) $index ?>"
        >

            <div>
                <p class="text-2xl font-black text-[#79566d]">
                    <?= $escape($stat['value'] ?? '') ?>
                </p>

                <p class="text-[10px] font-extrabold text-[#b28ba1] tracking-widest uppercase">
                    <?= $escape($stat['label'] ?? '') ?>
                </p>
            </div>

            <?php if (!empty($isAdmin)): ?>
                <div class="visual-editor-controls">

                    <button
                        type="button"
                        class="visual-editor-btn visual-editor-edit"
                        data-stat-action="edit"
                        title="Edit statistic"
                    >
                        ✎
                    </button>

                    <button
                        type="button"
                        class="visual-editor-btn visual-editor-delete"
                        data-stat-action="delete"
                        title="Delete statistic"
                    >
                        ×
                    </button>

                </div>
            <?php endif; ?>

        </div>

        <?php if ($index < count($profile['hero_stats']) - 1): ?>
            <div class="w-px h-10 bg-[#dbc4d7]"></div>
        <?php endif; ?>

    <?php endforeach; ?>

    <?php if (!empty($isAdmin)): ?>
        <button
            type="button"
            class="visual-editor-btn visual-editor-edit"
            data-stat-action="create"
            title="Add statistic"
        >
            + Add
        </button>
    <?php endif; ?>

</div>
                </div>


                <!-- Hero visual -->
                <div class="relative reveal">

                    <div class="absolute inset-4 rounded-[45%] bg-[#ec8fc4]/20 blur-3xl"></div>

                    <div class="relative soft-card p-3 rotate-2">

<div
    class="visual-editor-target"
    data-entity="profile"
    data-id="<?= (int) ($profile['id'] ?? 0) ?>"
    data-field="photo_path"
    data-editor-type="image"
>
    <?php require __DIR__ . '/../../components/editor-controls.php'; ?>

    <div class="relative soft-card p-3 rotate-2">
        <img
            id="profile-photo"
            src="/<?= $escape($profile['photo_path'] ?? '') ?>"
            alt="<?= $escape($profile['full_name'] ?? 'Profile photo') ?>"
            class="w-full h-full object-cover"
        >
    </div>
</div>
                    </div>

<div
    class="absolute -left-8 bottom-10 glass-card rounded-2xl px-5 py-4 -rotate-3 visual-editor-target"
    data-entity="current-focus"
    data-id="<?= (int) $profile['id'] ?>"
>
    <p class="text-[10px] font-black text-[#b27e9c] tracking-widest">
        <?= $escape($profile['current_focus']['label'] ?? 'CURRENT FOCUS') ?>
    </p>

    <p class="font-black text-sm mt-1">
        <?= $escape($profile['current_focus']['content'] ?? 'Software Engineering ✿') ?>
    </p>

    <?php if (!empty($isAdmin)): ?>
        <div class="visual-editor-controls">
            <button
                type="button"
                class="visual-editor-btn visual-editor-edit"
                data-focus-action="edit"
                title="Edit current focus"
            >
                ✎
            </button>
        </div>
    <?php endif; ?>
</div>

            </div>
        </div>

    </section>
</main>
