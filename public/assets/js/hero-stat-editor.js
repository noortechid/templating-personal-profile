document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('#hero-stat-modal');
    const form = document.querySelector('#hero-stat-form');

    if (!modal || !form) return;

    const title = document.querySelector('#hero-stat-title');
    const indexInput = document.querySelector('#hero-stat-index');
    const valueInput = form.querySelector('[name="value"]');
    const labelInput = form.querySelector('[name="label"]');
    const error = document.querySelector('#hero-stat-error');
    const saveButton = document.querySelector('#hero-stat-save');

    let activeTarget = null;
    let action = 'create';

    function openModal(type, target = null) {
        action = type;
        activeTarget = target;

        form.reset();
        error.classList.add('hidden');
        error.textContent = '';

        if (type === 'create') {
            title.textContent = 'Add Statistic';
            indexInput.value = '';
        } else {
            title.textContent = 'Edit Statistic';

            indexInput.value = target.dataset.index;

            const values = target.querySelectorAll('p');

            valueInput.value = values[0].textContent.trim();
            labelInput.value = values[1].textContent.trim();
        }

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('editor-modal-open');

        valueInput.focus();
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('editor-modal-open');

        activeTarget = null;
    }

    document.addEventListener('click', async event => {
        const button = event.target.closest('[data-stat-action]');

        if (!button) {
            if (event.target.closest('[data-stat-close]')) {
                closeModal();
            }
            return;
        }

        const type = button.dataset.statAction;

        if (type === 'create') {
            openModal('create');
            return;
        }

        const target = button.closest('[data-entity="hero-stat"]');

        if (!target) return;

        if (type === 'edit') {
            openModal('edit', target);
            return;
        }

        if (type === 'delete') {
            if (!confirm('Delete this statistic?')) return;

            const data = new FormData();

            data.append('_token', form.querySelector('[name="_token"]').value);
            data.append('id', target.dataset.id);
            data.append('index', target.dataset.index);

            try {
                const response = await fetch(
                    '/admin/profile/hero-stats/delete',
                    {
                        method: 'POST',
                        body: data
                    }
                );

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Delete failed.');
                }

                window.location.reload();

            } catch (err) {
                alert(err.message);
            }
        }
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        const endpoint = action === 'create'
            ? '/admin/profile/hero-stats/store'
            : '/admin/profile/hero-stats/update';

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Save failed.');
            }

            window.location.reload();

        } catch (err) {
            error.textContent = err.message;
            error.classList.remove('hidden');

        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Save';
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
