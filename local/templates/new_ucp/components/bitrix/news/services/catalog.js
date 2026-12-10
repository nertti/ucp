document.addEventListener('DOMContentLoaded', () => {
    const catalog = document.querySelector('[data-service-catalog]');
    if (!catalog) return;

    const form = catalog.querySelector('#service-catalog-search');
    const search = form.querySelector('[data-catalog-search]');
    const sideSearch = catalog.querySelector('[data-catalog-side-search]');
    const sortField = form.querySelector('.catalog-sort-field');
    const sort = sortField.querySelector('[data-catalog-sort]');
    const status = catalog.querySelector('[data-catalog-status]');
    const clear = form.querySelector('[data-catalog-clear]');
    const sidebarLinks = [...catalog.querySelectorAll('[data-catalog-section]')];
    const mobileMenu = catalog.querySelector('#service-catalog-menu');
    const menuButton = catalog.querySelector('[aria-controls="service-catalog-menu"]');
    const categoryButton = catalog.querySelector('[aria-controls="service-catalog-categories"]');
    const categoryDialog = catalog.querySelector('#service-catalog-categories');
    const categoryFields = categoryDialog.querySelector('[data-catalog-category-fields]');
    const categoryApply = categoryDialog.querySelector('[data-catalog-category-show]');
    const categoryError = categoryDialog.querySelector('[data-catalog-category-error]');
    const mobileLayout = matchMedia('(max-width: 950px)');
    let fragment = catalog.querySelector('[data-catalog-fragment]');
    let fields = fragment.querySelector('[data-catalog-fields]');
    let request;
    let searchTimer;

    function catalogUrl(value = fragment.dataset.catalogUrl) {
        return new URL(value, location.origin);
    }

    function updateSidebar() {
        const path = fragment.dataset.path.split(',');
        sidebarLinks.forEach(link => {
            const id = link.dataset.catalogSection;
            const destination = catalogUrl();
            destination.searchParams.set('section', id);
            destination.searchParams.delete('page');
            link.href = destination;
            link.classList.toggle('checked', path.includes(id));
            if (path.at(-1) === id) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');

            const summary = link.closest('summary');
            if (summary && path.includes(id)) {
                summary.parentElement.open = true;
                summary.classList.add('--spoller-active');
                summary.nextElementSibling.hidden = false;
            }
        });
    }

    function updateInputs(url) {
        search.value = url.searchParams.get('search') || '';
        sideSearch.value = search.value;
        sideSearch.closest('.page__sidebar-search').classList.toggle('has-value', Boolean(search.value));
        clear.hidden = !search.value;
        sort.value = url.searchParams.get('sort') || 'popular';
        const filterCount = fragment.dataset.path.split(',').filter(Boolean).length
            + ['form', 'city', 'tag', 'institute'].filter(key => url.searchParams.has(key)).length;
        const filterLabel = filterCount ? `Фильтр (${filterCount})` : 'Фильтр';
        menuButton.querySelector('[data-catalog-filter-label]').textContent = filterLabel;
        menuButton.setAttribute('aria-label', filterLabel);
    }

    function placeFields() {
        if (mobileLayout.matches) {
            if (sortField.parentElement !== categoryDialog) categoryFields.before(sortField);
            if (fields.parentElement !== categoryFields) categoryFields.replaceChildren(fields);
        } else {
            if (categoryDialog.open) categoryDialog.close();
            if (mobileMenu.classList.contains('_active')) mobileMenu.querySelector('.filter-close').click();
            if (sortField.parentElement !== form) form.append(sortField);
            if (fields.parentElement !== fragment) fragment.insertBefore(fields, fragment.querySelector('[data-catalog-results]'));
            categoryFields.replaceChildren();
        }
    }

    function showResults(focus = false) {
        const results = fragment.querySelector('[data-catalog-results]');
        if (focus) results.focus({ preventScroll: true });
        results.scrollIntoView({ block: 'start' });
    }

    async function refresh(url, options = {}) {
        clearTimeout(searchTimer);
        request?.abort();
        const controller = new AbortController();
        request = controller;
        const endpoint = new URL('/ajax/services.php', location.origin);
        endpoint.search = url.search;
        endpoint.searchParams.set('scope', 'catalog');
        fragment.setAttribute('aria-busy', 'true');
        categoryApply.disabled = true;
        categoryError.hidden = true;
        status.classList.remove('has-error');
        status.textContent = '';

        try {
            const response = await fetch(endpoint, { signal: controller.signal });
            if (!response.ok) throw new Error('Catalog request failed');
            const template = document.createElement('template');
            template.innerHTML = await response.text();
            const next = template.content.querySelector('[data-catalog-fragment]');
            if (!next) throw new Error('Catalog response missing');
            if (controller.signal.aborted) return;

            const focused = document.activeElement;
            const restoreFocus = fragment.contains(focused) || fields.contains(focused);
            fragment.replaceWith(next);
            fragment = next;
            fields = fragment.querySelector('[data-catalog-fields]');
            placeFields();
            const canonical = catalogUrl();
            updateInputs(canonical);
            updateSidebar();
            status.textContent = fragment.querySelector('[data-catalog-count]').textContent;
            if (canonical.href !== location.href) {
                const method = options.history === 'replace' ? 'replaceState' : 'pushState';
                history[method](null, '', canonical);
            }
            if (options.sidebar || options.paginate) {
                if (options.sidebar && mobileMenu.classList.contains('_active')) {
                    mobileMenu.querySelector('.filter-close').click();
                }
                showResults(options.sidebar || restoreFocus);
            } else if (restoreFocus && options.focusSelector) {
                const target = catalog.querySelector(options.focusSelector) || fragment.querySelector('[data-catalog-link="reset"]');
                target.focus({ preventScroll: true });
            }
            if (options.branch) {
                const branch = fragment.querySelector(`[data-catalog-branch="${CSS.escape(options.branch)}"]`);
                if (!branch) {
                    showResults(restoreFocus);
                } else if (branch.getBoundingClientRect().top > innerHeight - 180) {
                    branch.scrollIntoView({ block: 'start' });
                }
            }
            if (options.filter && !categoryDialog.open
                && fragment.querySelector('[data-catalog-results]').getBoundingClientRect().top > innerHeight - 140) {
                fields.scrollIntoView({ block: 'start' });
            }
        } catch (error) {
            if (controller.signal.aborted) return;
            updateInputs(catalogUrl());
            status.classList.add('has-error');
            status.textContent = 'Не удалось обновить каталог. Повторите действие.';
            if (categoryDialog.open) {
                categoryError.textContent = status.textContent;
                categoryError.hidden = false;
            }
        } finally {
            if (request === controller) {
                fragment.removeAttribute('aria-busy');
                categoryApply.disabled = false;
            }
        }
    }

    function applySearch(historyMode = 'push') {
        const url = catalogUrl();
        const value = search.value.trim();
        if (value) url.searchParams.set('search', value);
        else url.searchParams.delete('search');
        url.searchParams.delete('page');
        refresh(url, { history: historyMode });
    }

    let searchStarted = false;
    const onSearchInput = event => {
        if (event.isComposing) return;
        const value = event.target.value;
        search.value = value;
        sideSearch.value = value;
        clear.hidden = !value;
        request?.abort();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            const historyMode = searchStarted ? 'replace' : 'push';
            searchStarted = true;
            applySearch(historyMode);
        }, 300);
    };

    [search, sideSearch].forEach(input => {
        input.addEventListener('input', onSearchInput);
        input.addEventListener('compositionend', onSearchInput);
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        applySearch(searchStarted ? 'replace' : 'push');
    });
    sideSearch.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.isComposing) {
            event.preventDefault();
            applySearch(searchStarted ? 'replace' : 'push');
        }
    });
    clear.addEventListener('click', () => {
        search.value = '';
        sideSearch.value = '';
        search.focus();
        applySearch(searchStarted ? 'replace' : 'push');
    });

    mobileLayout.addEventListener('change', placeFields);
    categoryButton.addEventListener('click', () => {
        categoryDialog.returnValue = '';
        categoryDialog.showModal();
    });
    categoryDialog.querySelector('[data-catalog-category-close]').addEventListener('click', () => categoryDialog.close());
    categoryApply.addEventListener('click', () => categoryDialog.close('results'));
    categoryDialog.querySelector('[data-catalog-category-reset]').addEventListener('click', () => {
        searchStarted = false;
        refresh(catalogUrl('/services/'));
    });
    categoryDialog.addEventListener('close', () => {
        if (categoryDialog.returnValue === 'results') showResults(true);
    });
    mobileMenu.querySelector('[data-catalog-show]').addEventListener('click', () => requestAnimationFrame(() => showResults(true)));

    catalog.addEventListener('click', event => {
        const link = event.target.closest('[data-catalog-link], [data-catalog-section], [data-catalog-page], [data-catalog-jump]');
        if (!link || event.defaultPrevented || event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (link.hasAttribute('data-catalog-jump')) {
            showResults(true);
            return;
        }
        if (link.dataset.catalogSection) event.stopPropagation();
        const url = catalogUrl(link.href);
        const paginate = link.hasAttribute('data-catalog-page');
        if (link.dataset.catalogLink !== 'reset') {
            const value = search.value.trim();
            if (paginate && value !== (url.searchParams.get('search') || '')) url.searchParams.delete('page');
            if (value) url.searchParams.set('search', value);
            else url.searchParams.delete('search');
        }
        searchStarted = false;
        const key = link.dataset.catalogLink;
        refresh(url, {
            focusSelector: key ? `[data-catalog-link="${CSS.escape(key)}"]` : '',
            paginate,
            sidebar: link.hasAttribute('data-catalog-section'),
            branch: key?.startsWith('tile-') && !link.hasAttribute('aria-current') ? key.slice(5) : '',
        });
    });

    catalog.addEventListener('change', event => {
        const select = event.target.closest('[data-catalog-select], [data-catalog-sort]');
        if (!select) return;
        const key = select.dataset.catalogSelect;
        const url = key ? catalogUrl(select.value) : catalogUrl();
        if (!key) url.searchParams.set('sort', select.value);
        const value = search.value.trim();
        if (value) url.searchParams.set('search', value);
        else url.searchParams.delete('search');
        url.searchParams.delete('page');
        searchStarted = false;
        refresh(url, { filter: Boolean(key), focusSelector: key ? `[data-catalog-select="${key}"]` : '' });
    });

    window.addEventListener('popstate', () => {
        searchStarted = false;
        refresh(catalogUrl(location.href), { history: 'replace' });
    });
    new MutationObserver(() => {
        const open = mobileMenu.classList.contains('_active');
        menuButton.setAttribute('aria-expanded', String(open));
        if (open) mobileMenu.querySelector('.filter-close').focus({ preventScroll: true });
        else if (mobileMenu.contains(document.activeElement)) menuButton.focus({ preventScroll: true });
    }).observe(mobileMenu, { attributes: true, attributeFilter: ['class'] });
    const initial = catalogUrl();
    if (initial.search && initial.search !== location.search) {
        history.replaceState(null, '', initial);
    }
    updateInputs(initial);
    updateSidebar();
    placeFields();
});
