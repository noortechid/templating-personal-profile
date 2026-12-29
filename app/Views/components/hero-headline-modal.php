<?php if (!empty($isAdmin)): ?>

<div
    id="hero-headline-modal"
    class="editor-modal hidden"
    aria-hidden="true"
>
    <!-- Backdrop -->
    <div
        class="editor-modal-backdrop"
        data-headline-close
    ></div>

    <!-- Modal -->
    <div class="editor-modal-panel">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">

            <div>
                <h2 class="text-xl font-black text-[#65475b]">
                    Edit Hero Headline
                </h2>

                <p class="text-sm text-[#b28ba1] mt-1">
                    Customize your hero section headline.
                </p>
            </div>

            <button
                type="button"
                data-headline-close
                class="text-[#b28ba1] hover:text-[#79566d] text-2xl"
                aria-label="Close modal"
            >
                &times;
            </button>

        </div>

        <!-- Form -->
        <form id="hero-headline-form">

            <!-- CSRF Token -->
            <input
                type="hidden"
                name="_token"
                value="<?= $escape($csrfToken ?? '') ?>"
            >

            <!-- Profile ID -->
            <input
                type="hidden"
                name="id"
                value="<?= (int) ($profile['id'] ?? 0) ?>"
            >

            <!-- Headline Input -->
            <div class="mb-5">

                <label
                    for="hero-headline-input"
                    class="block text-sm font-bold text-[#79566d] mb-2"
                >
                    Headline
                </label>

                <input
                    type="text"
                    name="headline"
                    id="hero-headline-input"
                    maxlength="120"
                    value="<?= $escape(
                        implode(' ', [
                            $profile['hero_headline']['line_1'] ?? 'Building',
                            $profile['hero_headline']['line_2'] ?? 'digital',
                            $profile['hero_headline']['line_3'] ?? 'experiences',
                        ]) . ($profile['hero_headline']['suffix'] ?? '.')
                    ) ?>"
                    placeholder="Building digital experiences."
                    required
                    autocomplete="off"
                    class="w-full rounded-xl border border-[#dbc4d7] bg-white/70 p-3 text-[#65475b] font-bold outline-none transition focus:border-[#c084a4] focus:ring-2 focus:ring-[#c084a4]/20"
                >

                <p class="text-xs text-[#b28ba1] mt-2 leading-relaxed">
                    Enter exactly three words. The second word will
                    automatically receive the gradient style.
                </p>

            </div>

            <!-- Preview -->
            <div class="rounded-2xl border border-[#ead9e5] bg-[#fdf7fb] p-5 mb-5">

                <p class="text-[10px] font-extrabold tracking-widest uppercase text-[#b28ba1] mb-3">
                    Headline Preview
                </p>

                <div
                    id="hero-headline-preview"
                    class="text-2xl font-black leading-tight tracking-tight text-[#65475b]"
                >
                    <span id="preview-line-1">Building</span>
                    <span id="preview-line-2" class="gradient-text">digital</span>
                    <span id="preview-line-3">experiences.</span>
                </div>

            </div>

            <!-- Error -->
            <p
                id="hero-headline-error"
                class="hidden text-sm text-red-500 mb-4"
                role="alert"
            ></p>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3">

                <button
                    type="button"
                    data-headline-close
                    class="soft-button"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    id="hero-headline-save"
                    class="soft-button primary-button"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

<?php endif; ?>
