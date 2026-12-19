document.addEventListener('DOMContentLoaded', () => {
    let dialog;
    let content;
    let request;
    let trigger;

    function bindPhoneMask(input) {
        const mask = input.placeholder;
        if (!mask.startsWith('+375') || mask.split('_').length !== 10) return;
        function render(digits, cursor = digits.length) {
            let index = 0;
            let caret = mask.length;
            input.value = digits ? mask.replace(/_/g, (_, offset) => {
                if (index === cursor) caret = offset;
                return digits[index++] ?? '_';
            }) : '';
            input.setSelectionRange(caret, caret);
        }
        input.addEventListener('input', () => {
            const value = input.value.trim();
            const number = value.replace(/\D/g, '');
            if (value.startsWith('+') && (!number.startsWith('375') || value === '+375')) return;
            const full = value.startsWith('+375') || (number.length === 12 && number.startsWith('375'));
            const digits = full ? number.slice(3) : number;
            if (digits.length > 9) return;
            const before = input.value.slice(0, input.selectionStart).replace(/\D/g, '').length;
            render(digits, Math.max(0, before - (full ? 3 : 0)));
        });
        input.addEventListener('beforeinput', event => {
            if (event.inputType !== 'deleteContentBackward' || !input.value.startsWith('+375 (') || input.selectionStart !== input.selectionEnd) return;
            event.preventDefault();
            const digits = input.value.slice(4).replace(/\D/g, '');
            const end = input.value.slice(4, input.selectionStart).replace(/\D/g, '').length;
            if (end) render(digits.slice(0, end - 1) + digits.slice(end), end - 1);
        });
    }

    function showMessage(message, heading = 'Заявка на услугу') {
        const title = document.createElement('h2');
        title.className = 'title-three';
        title.id = 'service-request-title';
        title.tabIndex = -1;
        title.textContent = heading;
        const text = document.createElement('p');
        text.setAttribute('role', 'status');
        text.textContent = message;
        content.replaceChildren(title, text);
        title.focus();
    }

    function showErrors(form, result) {
        const message = form.querySelector('[data-service-request-message]');
        message.textContent = result.message;
        message.hidden = false;
        let firstError;
        for (const [code, error] of Object.entries(result.errors || {})) {
            const field = form.querySelector(`[data-request-field="${CSS.escape(code)}"]`);
            if (!field) continue;
            const warning = field.querySelector('[data-request-error]');
            warning.textContent = error;
            warning.hidden = false;
            const input = field.querySelector('input[id], textarea, select');
            input.setAttribute('aria-invalid', 'true');
            firstError ??= input;
        }
        firstError?.focus();
    }

    async function submit(event) {
        const form = event.target;
        if (!form.matches('.service-request-form')) return;
        event.preventDefault();
        const button = form.querySelector('button[type="submit"]');
        if (button.disabled) return;
        form.querySelectorAll('[data-request-error], [data-service-request-message]').forEach(node => { node.hidden = true; });
        form.querySelectorAll('[aria-invalid]').forEach(input => input.removeAttribute('aria-invalid'));
        button.disabled = true;
        form.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            const result = await response.json();
            if (!form.isConnected || !dialog.open) return;
            if (response.ok && result.success) {
                showMessage(result.message, result.title || 'Заявка отправлена');
            } else {
                showErrors(form, result);
            }
        } catch {
            if (form.isConnected) showErrors(form, { message: 'Не удалось отправить форму. Попробуйте ещё раз.' });
        } finally {
            button.disabled = false;
            form.removeAttribute('aria-busy');
        }
    }

    function createDialog() {
        dialog = document.createElement('dialog');
        dialog.className = 'service-request';
        dialog.setAttribute('aria-labelledby', 'service-request-title');
        dialog.innerHTML = '<div class="service-request-frame"><button type="button" class="service-request-close" aria-label="Закрыть форму">×</button><div class="service-request-content"></div></div>';
        content = dialog.querySelector('.service-request-content');
        dialog.querySelector('.service-request-close').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
        dialog.addEventListener('close', () => {
            request?.abort();
            if (trigger?.isConnected) trigger.focus({ preventScroll: true });
        });
        dialog.addEventListener('submit', submit);
        document.body.append(dialog);
    }

    async function open(button) {
        if (!dialog) createDialog();
        if (dialog.open && dialog.querySelector('form[aria-busy="true"]')) return;
        request?.abort();
        const controller = new AbortController();
        request = controller;
        const question = button.hasAttribute('data-service-question');
        const params = new URLSearchParams({ service_id: button.dataset.serviceQuestion ?? button.dataset.serviceForm });
        if (question) params.set('form_kind', 'question');
        const heading = question ? button.textContent.trim() : 'Заявка на услугу';
        if (!dialog.contains(button)) trigger = button;
        if (!dialog.open) dialog.showModal();
        showMessage('Загрузка формы…', heading);
        content.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch('/ajax/send-course-form.php?' + params, {
                signal: controller.signal,
            });
            if (!response.ok) {
                const error = await response.json();
                if (!controller.signal.aborted) showMessage(error.message || 'Форма сейчас недоступна.', heading);
                return;
            }
            const template = document.createElement('template');
            template.innerHTML = await response.text();
            const formContent = template.content.querySelector('[data-service-request-content]');
            if (!formContent) throw new Error('Form is missing');
            if (controller.signal.aborted) return;
            content.replaceChildren(formContent);
            formContent.querySelectorAll('.service-question input[type="tel"]').forEach(bindPhoneMask);
            content.scrollTop = 0;
            dialog.querySelector('.service-request-close').focus();
        } catch {
            if (!controller.signal.aborted) showMessage('Не удалось открыть форму. Попробуйте ещё раз.', heading);
        } finally {
            if (request === controller) content.removeAttribute('aria-busy');
        }
    }

    document.addEventListener('click', event => {
        const button = event.target.closest('[data-service-form], [data-service-question]');
        if (button) {
            event.preventDefault();
            open(button);
        }
    });

    if (['#popup', '#signup', '#question'].includes(location.hash)) {
        const button = document.querySelector(location.hash === '#question' ? '[data-service-question]' : '[data-service-form]');
        if (button) open(button);
    }
});
