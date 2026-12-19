document.addEventListener('DOMContentLoaded', () => {
    const forms = [...document.querySelectorAll('form[data-site-search]')];
    let timer;
    let pending;

    function render(form, items, query) {
        const preview = form.querySelector('[data-search-preview]');
        const list = preview.querySelector('ul');
        const itemClass = form.classList.contains('mobile-search') ? 'mobile-search__item' : 'header__search-item';
        list.replaceChildren();
        for (const item of items) {
            const row = document.createElement('li');
            row.className = itemClass;
            const link = document.createElement('a');
            link.href = item.url;
            link.innerHTML = item.titleHtml;
            const excerpt = document.createElement('p');
            excerpt.className = 'text-caption';
            excerpt.innerHTML = item.excerptHtml;
            row.append(link, excerpt);
            list.append(row);
        }
        if (query) {
            const row = document.createElement('li');
            row.className = itemClass;
            const link = document.createElement('a');
            link.className = 'main-button-blue';
            link.href = '/search/?' + new URLSearchParams({ q: query });
            link.innerHTML = 'Расширенный поиск <iconify-icon icon="lucide:chevron-right" class="chevron-right" noobserver=""></iconify-icon>';
            row.append(link);
            list.append(row);
        }
    }

    function update(input) {
        clearTimeout(timer);
        pending?.abort();
        const query = input.value.trim();
        for (const form of forms) {
            if (form.elements.q !== input) form.elements.q.value = input.value;
            form.classList.toggle('has-value', Boolean(query));
            render(form, [], query);
        }
        if (query.length < 2) return;

        const controller = new AbortController();
        pending = controller;
        timer = setTimeout(async () => {
            try {
                const response = await fetch('/ajax/search.php?' + new URLSearchParams({ q: query }), { signal: controller.signal });
                if (!response.ok) return;
                const result = await response.json();
                if (controller.signal.aborted || input.value.trim() !== query) return;
                for (const form of forms) render(form, result.items, query);
            } catch {
                // The search form remains available when suggestions cannot load.
            }
        }, 350);
    }

    for (const form of forms) {
        const input = form.elements.q;
        input.addEventListener('input', event => {
            if (!event.isComposing) update(input);
        });
        input.addEventListener('compositionend', () => update(input));
        form.querySelector('button[type="button"]').addEventListener('click', () => {
            if (!input.value) update(input);
        });
        form.addEventListener('click', event => {
            // The theme handles a click on the desktop icon as a request to focus the field.
            const submit = event.target.closest('.header__search-btn--search');
            if (submit && input.value.trim()) {
                event.preventDefault();
                event.stopPropagation();
                form.requestSubmit(submit);
            }
        }, true);
        form.addEventListener('submit', event => {
            input.value = input.value.trim();
            if (!input.value) event.preventDefault();
        });
    }
});
