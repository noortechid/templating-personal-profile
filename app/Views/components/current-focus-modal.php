<?php if (!empty($isAdmin)): ?>

<div id="current-focus-modal" class="editor-modal hidden" aria-hidden="true">

    <div class="editor-modal-backdrop" data-focus-close></div>

    <div class="editor-modal-panel">

        <h2 class="text-xl font-black text-[#65475b] mb-2">
            Edit Current Focus
        </h2>

        <p class="text-sm text-[#b28ba1] mb-6">
            Update your current area of focus.
        </p>

        <form id="current-focus-form">

            <input
                type="hidden"
                name="_token"
                value="<?= $escape($csrfToken ?? '') ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?= (int) $profile['id'] ?>"
            >

            <div class="mb-4">
                <label class="block text-sm font-bold text-[#79566d] mb-2">
                    Label
                </label>

                <input
                    type="text"
                    name="label"
                    maxlength="50"
                    required
                    value="<?= $escape($profile['current_focus']['label'] ?? 'CURRENT FOCUS') ?>"
                    class="w-full rounded-xl border border-[#dbc4d7] p-3 outline-none"
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-[#79566d] mb-2">
                    Content
                </label>

                <input
                    type="text"
                    name="content"
                    maxlength="100"
                    required
                    value="<?= $escape($profile['current_focus']['content'] ?? 'Software Engineering ✿') ?>"
                    class="w-full rounded-xl border border-[#dbc4d7] p-3 outline-none"
                >
            </div>

            <p id="current-focus-error" class="hidden text-sm text-red-500 mb-4"></p>

            <div class="flex justify-end gap-3">
                <button type="button" data-focus-close class="soft-button">
                    Cancel
                </button>

                <button type="submit" id="current-focus-save" class="soft-button primary-button">
                    Save Changes
                </button>
            </div>

        </form>

    </div>
</div>

<?php endif; ?>
