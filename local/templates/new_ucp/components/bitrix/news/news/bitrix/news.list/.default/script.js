document.addEventListener('DOMContentLoaded', function () {
    const newsList = document.getElementById('news-list');
    const form = document.querySelector('.news-search-form');
    if (!newsList || !form) {
        return;
    }

    const pageParameter = newsList.dataset.pageParameter || 'PAGEN_1';
    const filterKeys = ['category', 'section', 'tag', 'project', 'is-project'];
    const searchKeys = ['tag_search', 'date_from', 'date_to'];
    const hiddenFilters = form.querySelector('[data-news-search-filters]');
    const resetLink = form.querySelector('[data-news-search-reset]');
    const tagLabels = new Map(Array.from(form.querySelectorAll('option[data-tag-id]'),
        option => [option.dataset.tagId, option.value]));
    const header = document.querySelector('.hashtags-header');
    const chips = header?.querySelector('ul');
    let activeRequest;

    function values(params, key) {
        if (key === 'tag' && params.get('tag_search')?.trim()) {
            return [];
        }
        return [...new Set(Array.from(params)
            .filter(([name, value]) => value && (name === key || (name.startsWith(key + '[') && name.endsWith(']'))))
            .map(([, value]) => value))];
    }

    function replaceValues(params, key, selected) {
        for (const name of new Set(params.keys())) {
            if (name === key || (name.startsWith(key + '[') && name.endsWith(']'))) {
                params.delete(name);
            }
        }
        selected.forEach(value => params.append(key + '[]', value));
    }

    function pageNumber(url) {
        const fallback = Array.from(url.searchParams).find(([key]) => /^PAGEN_\d+$/.test(key));
        const page = Number(url.searchParams.get(pageParameter) ?? fallback?.[1]);
        return Number.isSafeInteger(page) && page > 0 ? page : 1;
    }

    function setPage(url, page) {
        for (const key of new Set(url.searchParams.keys())) {
            if (/^(PAGEN|SHOWALL)_\d+$/.test(key)) {
                url.searchParams.delete(key);
            }
        }
        if (page > 1) {
            url.searchParams.set(pageParameter, String(page));
        }
    }

    function filterUrl(url, key, value, multiple) {
        const next = new URL(url);
        const selected = values(next.searchParams, key);
        const other = multiple ? selected : [];
        const changed = selected.includes(value) ? selected.filter(item => item !== value) : [...other, value];
        replaceValues(next.searchParams, key, changed);
        if (key === 'tag') {
            next.searchParams.delete('tag_search');
        }
        setPage(next, 1);
        return next;
    }

    function filterName(key, value) {
        if (key === 'tag') {
            return tagLabels.get(value) || value;
        }
        if (key === 'is-project') {
            return 'Проект';
        }
        const link = Array.from(newsList.querySelectorAll('.news-filter-project[data-project]'))
            .find(item => item.dataset.project === value);
        return link?.dataset.name || value;
    }

    function syncFilters(url) {
        const params = url.searchParams;
        const query = params.get('tag_search')?.trim() || params.get('search')?.trim() || '';
        form.elements.namedItem('tag_search').value = Array.from(query).slice(0, 200).join('');
        const from = form.elements.namedItem('date_from');
        const to = form.elements.namedItem('date_to');
        from.value = params.get('date_from') || '';
        to.value = params.get('date_to') || '';
        if (from.value && to.value && from.value > to.value) {
            [from.value, to.value] = [to.value, from.value];
        }

        hiddenFilters.replaceChildren();
        for (const key of filterKeys) {
            for (const value of values(params, key)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key + '[]';
                input.value = value;
                hiddenFilters.appendChild(input);
            }
        }
        resetLink.hidden = !hiddenFilters.childElementCount &&
            ![...searchKeys, 'search'].some(key => params.get(key));

        for (const key of ['category', 'section']) {
            const selected = values(params, key);
            for (const link of document.querySelectorAll('.news-filter-' + key)) {
                const active = selected.includes(link.dataset[key]);
                link.classList.toggle('checked', active);
                if (active) {
                    link.setAttribute('aria-current', 'true');
                } else {
                    link.removeAttribute('aria-current');
                }
                link.href = filterUrl(url, key, link.dataset[key], true).href;
            }
        }

        if (!chips) {
            return;
        }
        chips.replaceChildren();
        for (const key of ['tag', 'project', 'is-project']) {
            for (const value of values(params, key)) {
                const item = document.createElement('li');
                const link = document.createElement('a');
                const label = filterName(key, value);
                const text = document.createElement('span');
                const icon = document.createElement('iconify-icon');
                text.textContent = '#' + label;
                icon.setAttribute('icon', 'lucide:x');
                icon.setAttribute('width', '16');
                icon.setAttribute('height', '16');
                icon.setAttribute('aria-hidden', 'true');
                link.href = filterUrl(url, key, value, false).href;
                link.className = 'selected-filter';
                link.dataset.removeNewsFilter = '';
                link.setAttribute('aria-label', 'Снять фильтр «' + label + '»');
                link.append(text, icon);
                item.appendChild(link);
                chips.appendChild(item);
            }
        }
        header.style.display = chips.childElementCount ? '' : 'none';
    }

    function ajaxParams(url) {
        const params = new URLSearchParams({PAGEN_1: String(pageNumber(url))});
        for (const key of [...searchKeys, 'search']) {
            const value = url.searchParams.get(key);
            if (value) {
                params.set(key, value);
            }
        }
        for (const key of filterKeys) {
            values(url.searchParams, key).forEach(value => params.append(key + '[]', value));
        }
        return params;
    }

    async function loadNews(url) {
        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;
        newsList.classList.add('is-loading');

        try {
            const response = await fetch('/ajax/news.php', {
                method: 'POST',
                body: ajaxParams(url),
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                signal: request.signal
            });
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            const html = await response.text();
            if (activeRequest === request) {
                newsList.innerHTML = html;
                syncFilters(url);
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error('Ошибка загрузки новостей', error);
            }
        } finally {
            if (activeRequest === request) {
                newsList.classList.remove('is-loading');
            }
        }
    }

    document.addEventListener('click', function (event) {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        const link = event.target.closest('a');
        if (!link) {
            return;
        }

        const current = new URL(window.location.href);
        let next;
        const paging = newsList.contains(link) && Boolean(link.closest('.pagination'));
        if (paging) {
            if (!link.getAttribute('href')) {
                return;
            }
            next = new URL(current);
            setPage(next, pageNumber(new URL(link.href)));
        } else if (link.matches('[data-remove-news-filter]')) {
            next = new URL(link.href);
        } else if (link.matches('.news-filter-category, .news-filter-section, .news-filter-tag, .news-filter-project')) {
            const key = filterKeys.find(name => link.dataset[name === 'is-project' ? 'isProject' : name]);
            if (!key) {
                return;
            }
            const value = link.dataset[key === 'is-project' ? 'isProject' : key];
            next = filterUrl(current, key, value, key === 'category' || key === 'section');
        } else {
            return;
        }

        event.preventDefault();
        window.history.pushState({}, '', next);
        syncFilters(next);
        loadNews(next);
        if (paging) {
            newsList.scrollIntoView({behavior: 'smooth', block: 'start'});
        }
    });

    form.addEventListener('submit', function () {
        const useSearch = Boolean(form.elements.namedItem('tag_search').value.trim());
        for (const input of hiddenFilters.querySelectorAll('input[name="tag[]"]')) {
            input.disabled = useSearch;
        }
    });

    window.addEventListener('popstate', function () {
        const url = new URL(window.location.href);
        syncFilters(url);
        loadNews(url);
    });

    syncFilters(new URL(window.location.href));
});
