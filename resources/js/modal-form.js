const modalElement = document.getElementById('formModal');

if (modalElement) {
    const modalTitle = document.getElementById('formModalTitle');
    const modalBody = document.getElementById('formModalBody');
    let activeLoad;
    let saving = false;
    let inlineForm;
    let inlineContainer;

    const showMessage = (message) => {
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger';
        alert.setAttribute('role', 'alert');
        alert.textContent = message;
        modalBody.prepend(alert);
    };

    const prepareForm = (form) => {
        const ids = new Map();
        form.querySelectorAll('[id]').forEach((element) => {
            const originalId = element.id;
            element.id = `modal-form-${originalId}`;
            ids.set(originalId, element.id);
        });

        form.querySelectorAll('label[for], [aria-describedby], [aria-labelledby]').forEach((element) => {
            for (const attribute of ['for', 'aria-describedby', 'aria-labelledby']) {
                if (!element.hasAttribute(attribute)) continue;
                const value = element.getAttribute(attribute).split(/\s+/)
                    .map((id) => ids.get(id) || id).join(' ');
                element.setAttribute(attribute, value);
            }
        });

        form.querySelectorAll('a.btn-secondary').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                bootstrap.Modal.getInstance(modalElement).hide();
            });
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (saving) return;

            modalBody.querySelectorAll('.modal-form-error').forEach((element) => element.remove());
            form.querySelectorAll('.is-invalid').forEach((element) => element.classList.remove('is-invalid'));
            const submitButtons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
            saving = true;
            let redirecting = false;
            submitButtons.forEach((button) => { button.disabled = true; });

            try {
                const action = new URL(form.action, window.location.href);
                if (action.origin !== window.location.origin) {
                    throw new Error('Tujuan formulir tidak valid.');
                }

                const response = await fetch(action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Modal-Form': '1',
                    },
                    credentials: 'same-origin',
                });

                if (response.status === 422) {
                    const result = await response.json();
                    const messages = Object.values(result.errors || {}).flat();
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-danger modal-form-error';
                    alert.setAttribute('role', 'alert');
                    const heading = document.createElement('strong');
                    heading.textContent = 'Periksa kembali data yang dimasukkan.';
                    alert.append(heading);
                    const list = document.createElement('ul');
                    list.className = 'mb-0 mt-2';
                    messages.forEach((message) => {
                        const item = document.createElement('li');
                        item.textContent = message;
                        list.append(item);
                    });
                    alert.append(list);
                    modalBody.prepend(alert);
                    Object.keys(result.errors || {}).forEach((name) => {
                        const field = form.elements.namedItem(name);
                        if (field instanceof HTMLElement) field.classList.add('is-invalid');
                    });
                    return;
                }

                if (!response.ok) {
                    const message = response.status === 401 || response.status === 419
                        ? 'Sesi berakhir. Muat ulang halaman dan masuk kembali.'
                        : `Data tidak dapat disimpan (HTTP ${response.status}).`;
                    throw new Error(message);
                }
                const result = await response.json();
                if (typeof result.redirect !== 'string'
                    || new URL(result.redirect, window.location.href).origin !== window.location.origin) {
                    throw new Error('Respons penyimpanan tidak sesuai. Periksa kembali data sebelum mencoba lagi.');
                }

                redirecting = true;
                window.location.assign(result.redirect);
            } catch (error) {
                const message = error instanceof TypeError
                    ? 'Koneksi terputus. Periksa apakah data sudah tersimpan sebelum mencoba lagi.'
                    : (error instanceof Error ? error.message : 'Terjadi kesalahan saat menyimpan data.');
                showMessage(message);
                modalBody.firstElementChild.classList.add('modal-form-error');
            } finally {
                if (!redirecting) {
                    saving = false;
                    submitButtons.forEach((button) => { button.disabled = false; });
                }
            }
        });
    };

    modalElement.addEventListener('hide.bs.modal', (event) => {
        if (saving) {
            event.preventDefault();
            return;
        }
        if (activeLoad) activeLoad.abort();
    });

    modalElement.addEventListener('hidden.bs.modal', () => {
        if (inlineForm && inlineContainer) {
            inlineContainer.append(inlineForm);
            inlineForm = null;
            inlineContainer = null;
        }
    });

    if (window.bootstrap && window.bootstrap.Modal) {
        document.querySelectorAll('[data-modal-inline]').forEach((button) => {
            const card = document.getElementById(button.dataset.modalInline);
            const container = card?.querySelector('.card-body');
            const form = container?.querySelector('form');
            if (!form) return;

            card.classList.add('d-none');
            button.classList.remove('d-none');
            button.addEventListener('click', () => {
                inlineForm = form;
                inlineContainer = container;
                modalTitle.textContent = button.dataset.modalTitle || 'Formulir';
                modalBody.replaceChildren(form);
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            });
            if (button.hasAttribute('data-modal-reopen')) button.click();
        });
    }

    document.addEventListener('click', async (event) => {
        const link = event.target.closest('a[data-modal-form]');
        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey
            || !window.bootstrap || !window.bootstrap.Modal) return;

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin) return;

        event.preventDefault();
        if (activeLoad) activeLoad.abort();
        const controller = new AbortController();
        activeLoad = controller;
        modalTitle.textContent = link.dataset.modalTitle || 'Formulir';
        modalBody.textContent = 'Memuat formulir...';
        bootstrap.Modal.getOrCreateInstance(modalElement).show();

        try {
            const response = await fetch(url, {
                headers: { Accept: 'text/html' },
                credentials: 'same-origin',
                signal: controller.signal,
            });
            if (response.redirected) {
                throw new Error('Sesi mungkin telah berakhir. Buka halaman formulir untuk masuk kembali.');
            }
            if (!response.ok) {
                throw new Error(`Formulir tidak dapat dimuat (HTTP ${response.status}).`);
            }
            const html = await response.text();
            if (activeLoad !== controller) return;
            const page = new DOMParser().parseFromString(html, 'text/html');
            const form = page.querySelector('form[data-modal-source-form]');
            if (!form) throw new Error('Formulir tidak ditemukan.');
            prepareForm(form);
            modalBody.replaceChildren(form);
            form.querySelector('input:not([type="hidden"]), select, textarea')?.focus();
        } catch (error) {
            if (error.name === 'AbortError') return;
            modalBody.replaceChildren();
            showMessage(error instanceof Error ? error.message : 'Formulir tidak dapat dimuat.');
            const fallback = document.createElement('a');
            fallback.href = url.href;
            fallback.className = 'btn btn-outline-primary';
            fallback.textContent = 'Buka halaman formulir';
            modalBody.append(fallback);
        }
    });
}
