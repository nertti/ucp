<div id="google_translate_element" aria-hidden="true" inert></div>

<script>
    (() => {
        const switcher = document.querySelector(".language-switcher");
        if (!switcher) {
            return;
        }

        const currentButton = switcher.querySelector(".language-switcher__current");
        const options = switcher.querySelector(".language-switcher__options");
        const languageButtons = options.querySelectorAll("[data-google-lang]");

        function getSelectedLanguage() {
            const match = document.cookie.match(
                /(?:^|;\s*)googtrans=(?:\/|%2F)(?:ru|auto)(?:\/|%2F)(ru|en|be)(?=;|$)/i
            );
            return match ? match[1].toLowerCase() : "ru";
        }

        function saveSelectedLanguage(language) {
            // Старый виджет мог записать cookie для хоста и родительского домена.
            const expired = "googtrans=; Max-Age=0; Path=/";
            document.cookie = expired;
            const hostnameParts = window.location.hostname.split(".");
            for (let i = 0; i < hostnameParts.length - 1; i++) {
                document.cookie = expired + "; Domain=" + hostnameParts.slice(i).join(".");
            }

            if (language !== "ru") {
                document.cookie = "googtrans=/ru/" + language + "; Path=/; SameSite=Lax";
            }
        }

        let openedByHover = false;
        function setOpen(isOpen, fromHover = false) {
            openedByHover = fromHover;
            options.hidden = !isOpen;
            currentButton.setAttribute("aria-expanded", String(isOpen));
        }

        const currentLanguage = getSelectedLanguage();
        const currentLabel = currentLanguage.toUpperCase();
        currentButton.textContent = currentLabel;
        currentButton.setAttribute("aria-label", "Язык / Language: " + currentLabel);
        languageButtons.forEach((button) => {
            button.hidden = button.dataset.googleLang === currentLanguage;
            button.addEventListener("click", () => {
                saveSelectedLanguage(button.dataset.googleLang);
                window.location.reload();
            });
        });

        currentButton.addEventListener("click", () => setOpen(options.hidden || openedByHover));
        switcher.addEventListener("pointerenter", (event) => {
            if (event.pointerType === "mouse" && options.hidden) {
                setOpen(true, true);
            }
        });
        switcher.addEventListener("pointerleave", () => {
            if (openedByHover && !options.contains(document.activeElement)) {
                setOpen(false);
            }
        });
        document.addEventListener("click", (event) => {
            if (!options.hidden && !switcher.contains(event.target)) {
                setOpen(false);
            }
        });
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && !options.hidden) {
                setOpen(false);
                currentButton.focus();
            }
        });

        window.addEventListener("pageshow", (event) => {
            if (event.persisted && getSelectedLanguage() !== currentLanguage) {
                window.location.reload();
            }
        });

        window.ucpGoogleTranslateInit = () => {
            new window.google.translate.TranslateElement({
                pageLanguage: "ru",
                includedLanguages: "en,be",
                autoDisplay: false
            }, "google_translate_element");
        };

        function loadGoogleTranslate() {
            const script = document.createElement("script");
            script.async = true;
            script.src = "https://translate.google.com/translate_a/element.js?cb=ucpGoogleTranslateInit";
            document.head.appendChild(script);
        }

        if (document.readyState === "complete") {
            loadGoogleTranslate();
        } else {
            window.addEventListener("load", loadGoogleTranslate, { once: true });
        }
    })();
</script>
