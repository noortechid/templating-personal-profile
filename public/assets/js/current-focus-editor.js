document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('#current-focus-modal');
    const form = document.querySelector('#current-focus-form');

    if (!modal || !form) return;

    const error = document.querySelector('#current-focus-error');
    const saveButton = document.querySelector('#current-focus-save');

    function closeModal() {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('editor-modal-open');
    }

    document.addEventListener('click', event => {
        if (event.target.closest('[data-focus-action="edit"]')) {
            error.classList.add('hidden');
            error.textContent = '';

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('editor-modal-open');
        }

        if (event.target.closest('[data-focus-close]')) {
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

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        try {
            const response = await fetch(
                '/admin/profile/current-focus/update',
                {
                    method: 'POST',
                    body: new FormData(form)
                }
            );

            const responseText = await response.text();

            let result;

            try {
                result = JSON.parse(responseText);
            } catch {
                throw new Error('Server tidak mengembalikan JSON yang valid.');
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Failed to update current focus.');
            }

            window.location.reload();

        } catch (err) {
            error.textContent = err.message;
            error.classList.remove('hidden');

        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Save Changes';
        }
    });
});
