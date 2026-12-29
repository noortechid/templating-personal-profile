<?php if (!empty($isAdmin)): ?>

    <div class="visual-editor-controls">

        <button
            type="button"
            class="visual-editor-btn visual-editor-edit"
            data-editor-action="edit"
            title="Edit"
            aria-label="Edit content"
        >
            <svg viewBox="0 0 24 24" width="16" height="16"
                fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M12 20h9"/>
                <path d="m16.5 3.5 4 4L8 20H4v-4z"/>
            </svg>
        </button>

        <button
            type="button"
            class="visual-editor-btn visual-editor-delete"
            data-editor-action="delete"
            title="Delete"
            aria-label="Delete content"
        >
            <svg viewBox="0 0 24 24" width="16" height="16"
                fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M3 6h18"/>
                <path d="M8 6V4h8v2"/>
                <path d="m19 6-1 14H6L5 6"/>
                <path d="M10 11v5"/>
                <path d="M14 11v5"/>
            </svg>
        </button>

    </div>

<?php endif; ?>
