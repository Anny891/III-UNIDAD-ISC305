document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('[data-list-form]');

    forms.forEach((form) => {
        const regionId = form.dataset.region;
        const region = document.getElementById(regionId);
        const status = document.querySelector(`[data-list-status="${regionId}"]`);
        if (!region || !status) return;
        let timer;
        let controller;
        let requestNumber = 0;

        const syncForm = (url) => {
            const params = new URL(url, window.location.origin).searchParams;
            form.querySelectorAll('[name]').forEach((field) => {
                if (field.type === 'checkbox' || field.type === 'radio') {
                    field.checked = params.getAll(field.name).includes(field.value);
                } else {
                    field.value = params.get(field.name) ?? '';
                }
            });
        };

        const load = (url, updateHistory = true) => {
            controller?.abort();
            controller = new AbortController();
            const currentRequest = ++requestNumber;
            status.textContent = 'Cargando…';

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            })
                .then((response) => {
                    if (!response.ok) throw new Error('No se pudo cargar el listado.');
                    return response.text();
                })
                .then((html) => {
                    if (currentRequest !== requestNumber) return;
                    region.innerHTML = html;
                    status.textContent = '';
                    syncForm(url);
                    if (updateHistory) history.pushState({}, '', url);
                })
                .catch((error) => {
                    if (error.name !== 'AbortError') status.textContent = error.message;
                });
        };

        const submit = () => {
            const params = new URLSearchParams(new FormData(form));
            params.set('page', '1');
            [...params.entries()].forEach(([key, value]) => {
                if (value === '') params.delete(key);
            });
            load(`${form.action}?${params.toString()}`);
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submit();
        });

        form.querySelectorAll('input[type="search"], input[type="date"], select')
            .forEach((field) => ['input', 'change'].forEach((eventName) => field.addEventListener(eventName, () => {
                clearTimeout(timer);
                timer = setTimeout(submit, 300);
            })));

        form.querySelector('[data-list-clear]')?.addEventListener('click', () => {
            form.reset();
            submit();
        });

        region.addEventListener('click', (event) => {
            const link = event.target.closest('nav[aria-label*="Pagination"] a');
            if (!link) return;
            event.preventDefault();
            load(link.href);
        });

        window.addEventListener('popstate', () => {
            syncForm(window.location.href);
            load(window.location.href, false);
        });
    });
});
