document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('#visual-editor-modal');
    const form = document.querySelector('#visual-editor-form');

    if (!modal || !form) return;

    const textarea = form.querySelector('[name="value"]');
    const idInput = form.querySelector('[name="id"]');
    const fieldInput = form.querySelector('[name="field"]');
    const photoInput = form.querySelector('#editor-photo');

    const errorElement = document.querySelector('#editor-error');
    const saveButton = document.querySelector('#editor-save');

    let activeTarget = null;
    let editorType = 'text';

    function openModal(target) {
        activeTarget = target;
        editorType = target.dataset.editorType || 'text';

        idInput.value = target.dataset.id;
        fieldInput.value = target.dataset.field;

        errorElement.textContent = '';
        errorElement.classList.add('hidden');

        if (editorType === 'image') {
            textarea.classList.add('hidden');
            photoInput.classList.remove('hidden');
            photoInput.value = '';
        } else {
            textarea.classList.remove('hidden');
            photoInput.classList.add('hidden');

            const content = target.querySelector('p, .eyebrow');

            if (!content) return;

            textarea.value = content.textContent.trim();
        }

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('editor-modal-open');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('editor-modal-open');

        activeTarget = null;
    }

    document.addEventListener('click', event => {
        const editButton = event.target.closest(
            '[data-editor-action="edit"]'
        );

        if (editButton) {
            const target = editButton.closest('.visual-editor-target');

            if (target) openModal(target);
        }

        if (event.target.closest('[data-editor-close]')) {
            closeModal();
        }
    });

    document.addEventListener('keydown', event => {
        if (
            event.key === 'Escape' &&
            !modal.classList.contains('hidden')
        ) {
            closeModal();
        }
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();

        if (!activeTarget) return;

        if (editorType === 'image' && !photoInput.files.length) {
            errorElement.textContent = 'Please select an image.';
            errorElement.classList.remove('hidden');
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        errorElement.classList.add('hidden');

        try {
            const endpoint = editorType === 'image'
                ? '/admin/profile/photo'
                : '/admin/profile/update';

            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Failed to save.');
            }

            if (editorType === 'image') {
                const image = activeTarget.querySelector('img');

                image.src = result.photo_path + '?t=' + Date.now();
            } else {
                const content = activeTarget.querySelector('p, .eyebrow');

                if (content) {
                    content.textContent = result.value;
                }
            }

            closeModal();

        } catch (error) {
            errorElement.textContent = error.message;
            errorElement.classList.remove('hidden');

        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Save Changes';
        }
    });
});
