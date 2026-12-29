<?php if (!empty($isAdmin)): ?>

<div
    id="visual-editor-modal"
    class="editor-modal hidden"
    aria-hidden="true"
>

    <div class="editor-modal-backdrop" data-editor-close></div>

    <div
        class="editor-modal-panel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="editor-modal-title"
    >

        <div class="flex items-center justify-between mb-6">

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#b18da5]">
                    NOOR Visual CMS
                </p>

                <h2
                    id="editor-modal-title"
                    class="text-xl font-extrabold text-[#79566d] mt-1"
                >
                    Edit Content
                </h2>
            </div>

            <button
                type="button"
                data-editor-close
                class="w-9 h-9 rounded-xl bg-[#f5e5ee] text-[#946783]"
                aria-label="Close editor"
            >
                ✕
            </button>

        </div>

        <form id="visual-editor-form">

            <input
                type="hidden"
                name="_token"
                value="<?= $escape($csrfToken ?? '') ?>"
            >

            <input type="hidden" name="id">
            <input type="hidden" name="field">

            <label
                for="editor-value"
                class="block text-sm font-bold text-[#79566d] mb-2"
            >
                Content
            </label>

            <textarea
                id="editor-value"
                name="value"
                rows="6"
                required
                maxlength="2000"
                class="w-full rounded-xl border border-[#ead6e2] bg-white p-4 text-sm text-[#79566d] outline-none focus:border-[#c084a4] focus:ring-2 focus:ring-[#c084a4]/20"
            ></textarea>

<input
    type="file"
    name="photo"
    id="editor-photo"
    accept="image/jpeg,image/png,image/webp"
    class="hidden"
>

            <p
                id="editor-error"
                class="hidden text-sm text-red-500 mt-3"
                role="alert"
            ></p>

            <div class="flex justify-end gap-3 mt-6">

                <button
                    type="button"
                    data-editor-close
                    class="rounded-xl px-5 py-3 text-sm font-bold text-[#946783] bg-[#f5e5ee]"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    id="editor-save"
                    class="rounded-xl px-5 py-3 text-sm font-bold text-white bg-[#c084a4] hover:bg-[#ad7394] transition"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

<?php endif; ?>
