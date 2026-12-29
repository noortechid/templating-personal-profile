<?php if (!empty($isAdmin)): ?>

<div id="hero-stat-modal" class="editor-modal hidden" aria-hidden="true">

    <div class="editor-modal-backdrop" data-stat-close></div>

    <div class="editor-modal-panel">

        <div class="flex items-center justify-between mb-6">
            <h2 id="hero-stat-title" class="text-xl font-black text-[#65475b]">
                Add Statistic
            </h2>

            <button type="button" data-stat-close>
                ✕
            </button>
        </div>

        <form id="hero-stat-form">

            <input
                type="hidden"
                name="_token"
                value="<?= $escape($csrfToken ?? '') ?>"
            >

            <input type="hidden" name="id"
                value="<?= (int) ($profile['id'] ?? 0) ?>">

            <input type="hidden" name="index" id="hero-stat-index">

            <div class="space-y-2 mb-4">
                <label class="text-sm font-bold text-[#79566d]">
                    Value
                </label>

                <input
                    type="text"
                    name="value"
                    maxlength="50"
                    required
                    placeholder="08+"
                    class="w-full rounded-xl border border-[#dbc4d7] p-3 outline-none"
                >
            </div>

            <div class="space-y-2 mb-6">
                <label class="text-sm font-bold text-[#79566d]">
                    Label
                </label>

                <input
                    type="text"
                    name="label"
                    maxlength="100"
                    required
                    placeholder="Projects Completed"
                    class="w-full rounded-xl border border-[#dbc4d7] p-3 outline-none"
                >
            </div>

            <p id="hero-stat-error" class="text-sm text-red-500 mb-4 hidden"></p>

            <div class="flex justify-end gap-3">

                <button type="button" data-stat-close class="soft-button">
                    Cancel
                </button>

                <button type="submit" id="hero-stat-save" class="soft-button primary-button">
                    Save
                </button>

            </div>

        </form>

    </div>

</div>

<?php endif; ?>
