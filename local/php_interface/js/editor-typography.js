(() => {
    const textTags = new Set((
        'a b blockquote br caption code dd del div dl dt em font h1 h2 h3 h4 h5 h6 hr i img li ol p pre ' +
        's span strike strong sub sup table tbody td tfoot th thead tr u ul'
    ).split(' '));
    const skippedTags = new Set(['head', 'script', 'style', 'iframe', 'object', 'template', 'svg', 'math']);
    const textStyles = ['font-weight', 'font-style', 'text-align', 'text-decoration-line'];

    function safeUrl(value, forImage) {
        if (!value) return false;
        try {
            const protocol = new URL(value, document.baseURI).protocol;
            return ['http:', 'https:'].includes(protocol) || (!forImage && ['mailto:', 'tel:'].includes(protocol));
        } catch {
            return false;
        }
    }

    function copyContent(source, destination) {
        for (const child of source.childNodes) {
            if (child.nodeType === Node.TEXT_NODE) {
                destination.append(child.cloneNode());
                continue;
            }
            if (child.nodeType !== Node.ELEMENT_NODE || skippedTags.has(child.localName)) continue;

            const tag = child.localName;
            if (!textTags.has(tag)) {
                copyContent(child, destination);
                continue;
            }

            const name = tag === 'font' ? 'span' : tag === 'strike' ? 's' : tag;
            const copy = destination.ownerDocument.createElement(name);
            for (const name of ['title', 'lang', 'dir']) {
                if (child.hasAttribute(name)) copy.setAttribute(name, child.getAttribute(name));
            }
            if (tag === 'a' && safeUrl(child.getAttribute('href'), false)) {
                copy.setAttribute('href', child.getAttribute('href'));
            }
            if (tag === 'img') {
                if (!safeUrl(child.getAttribute('src'), true)) continue;
                copy.setAttribute('src', child.getAttribute('src'));
                copy.setAttribute('alt', child.getAttribute('alt') || '');
            }
            for (const name of ['colspan', 'rowspan', 'start', 'value']) {
                const value = child.getAttribute(name);
                if (value !== null && /^\d{1,4}$/.test(value)) copy.setAttribute(name, value);
            }
            for (const name of textStyles) {
                const value = child.style.getPropertyValue(name);
                if (value && !value.includes('var(')) copy.style.setProperty(name, value);
            }
            copyContent(child, copy);
            destination.append(copy);
        }
    }

    // Sprint's plain-text paste also discards lists, links and emphasis.
    document.addEventListener('paste', event => {
        const editor = event.target.closest?.('.trumbowyg-editor[contenteditable="true"]');
        if (!editor?.closest('[class*="sp-x-editor"]') || !event.clipboardData) return;
        const html = event.clipboardData.getData('text/html');
        if (!html || !document.queryCommandSupported('insertHTML')) return;

        const fragment = document.createElement('template');
        fragment.innerHTML = html;
        const result = document.createElement('template');
        copyContent(fragment.content, result.content);
        const content = result.innerHTML;
        if (!content) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        document.execCommand('insertHTML', false, content);
    }, true);

    const watchedEditors = new WeakSet();
    function watchBitrixEditor(editor) {
        if (watchedEditors.has(editor)) return;
        watchedEditors.add(editor);
        window.BX.addCustomEvent(editor, 'OnIframePaste', () => {
            const body = editor.GetIframeDoc()?.body;
            if (!body) return;

            let changed = false;
            for (const element of body.querySelectorAll('font[face], [style]')) {
                if (element.matches('font[face]')) {
                    element.removeAttribute('face');
                    changed = true;
                }
                if (element.style.fontFamily && element.style.fontFamily !== 'inherit') {
                    element.style.removeProperty('font-family');
                    if (!element.style.cssText) element.removeAttribute('style');
                    changed = true;
                }
            }
            if (changed) editor.synchro.FromIframeToTextarea(true);
        });
    }

    if (window.BX) {
        window.BX.addCustomEvent('OnEditorInitedAfter', watchBitrixEditor);
        for (const editor of Object.values(window.BXHtmlEditor?.editors || {})) {
            watchBitrixEditor(editor);
        }
    }
})();
