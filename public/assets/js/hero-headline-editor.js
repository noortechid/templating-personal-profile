document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('#hero-headline-modal');
    const form = document.querySelector('#hero-headline-form');

    if (!modal || !form) return;

    const error = document.querySelector('#hero-headline-error');
    const saveButton = document.querySelector('#hero-headline-save');

    function closeModal() {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('editor-modal-open');
    }

    document.addEventListener('click', event => {
        if (event.target.closest('[data-headline-action="edit"]')) {
            error.classList.add('hidden');

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');

            document.body.classList.add('editor-modal-open');
        }

        if (event.target.closest('[data-headline-close]')) {
            closeModal();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        try {
            const response = await fetch(
                '/admin/profile/hero-headline/update',
                {
                    method: 'POST',
                    body: new FormData(form)
                }
            );

const responseText = await response.text();

console.log('HTTP Status:', response.status);
console.log('Server Response:', responseText);

let result;

try {
    result = JSON.parse(responseText);
} catch (error) {
    throw new Error(
        'Server tidak mengembalikan JSON. Periksa console untuk melihat respons.'
    );
}

if (!response.ok || !result.success) {
    throw new Error(result.message || 'Failed to update headline.');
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
const headlineInput = document.querySelector('#hero-headline-input');

const previewLine1 = document.querySelector('#preview-line-1');
const previewLine2 = document.querySelector('#preview-line-2');
const previewLine3 = document.querySelector('#preview-line-3');

headlineInput.addEventListener('input', () => {
    const words = headlineInput.value.trim().split(/\s+/);

    previewLine1.textContent = words[0] || '';
    previewLine2.textContent = words[1] || '';

    previewLine3.textContent = words.slice(2).join(' ');
});
