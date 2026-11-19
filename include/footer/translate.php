<style>
    /* Скрываем только верхнюю панель Google Translate */
    .goog-te-banner-frame {
        display: none !important;
    }

    #goog-gt-tt,
    .goog-te-balloon-frame {
        display: none !important;
    }

    body {
        top: 0 !important;
    }

    .goog-text-highlight {
        background: transparent !important;
        box-shadow: none !important;
    }

    /* Контейнер виджета не отображается в интерфейсе */
    #google_translate_element {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip-path: inset(50%);
    }
</style>

<div id="google_translate_element"></div>

<script>
    const googleTranslateConfig = {
        lang: "ru"
    };

    let googleTranslateLoaded = false;
    let googleTranslateLoading = false;

    /*
     * Получение cookie
     */
    function getCookie(name) {
        const escaped = name.replace(
            /([.*+?^${}()|[\]\\])/g,
            "\\$1"
        );

        const match = document.cookie.match(
            new RegExp("(?:^|;\\s*)" + escaped + "=([^;]*)")
        );

        return match
            ? decodeURIComponent(match[1])
            : null;
    }

    /*
     * Получение текущего языка.
     * Если перевод отключён — возвращаем русский.
     */
    function TranslateGetCode() {
        const value = getCookie("googtrans");

        if (!value) {
            return "ru";
        }

        const parts = value.split("/");
        const code = parts[parts.length - 1];

        return code || "ru";
    }

    /*
     * Установка языка через cookie Google Translate.
     */
    function TranslateSetCookie(code) {
        const value = "/ru/" + code;

        // Удаляем старые варианты cookie,
        // которые могли быть созданы предыдущим кодом.
        const hostname = window.location.hostname;
        const parts = hostname.split(".");

        const domains = new Set([
            hostname,
            "." + hostname
        ]);

        if (
            parts.length >= 2 &&
            !hostname.includes("localhost")
        ) {
            domains.add(
                "." + parts.slice(-2).join(".")
            );
        }

        domains.forEach(function (domain) {
            document.cookie =
                "googtrans=; Max-Age=0; path=/; domain=" +
                domain + ";";
        });

        // Создаём одну cookie с исходным языком ru.
        document.cookie =
            "googtrans=" + value +
            "; path=/; SameSite=Lax";

        sessionStorage.removeItem("googtrans");
        localStorage.removeItem("googtrans");
    }

    /*
     * Обновление меню.
     * Ни один язык не скрывается.
     */
    function updateLanguageMenu() {
        const code = TranslateGetCode();

        document.querySelectorAll(
            ".header__lang-dropdown .header__lang-option"
        ).forEach(function (option) {
            option.style.display = "";

            option.classList.toggle(
                "active",
                option.dataset.googleLang === code
            );
        });

        const currentButton = document.querySelector(
            ".header__lang-current"
        );

        if (currentButton) {
            currentButton.textContent = code.toUpperCase();
        }
    }

    /*
     * Инициализация Google Translate.
     */
    function TranslateInit() {
        googleTranslateLoaded = true;
        googleTranslateLoading = false;

        new google.translate.TranslateElement(
            {
                pageLanguage: "ru",
                autoDisplay: false
            },
            "google_translate_element"
        );

        updateLanguageMenu();
    }

    /*
     * Загрузка Google Translate.
     */
    function loadGoogleTranslate() {
        if (googleTranslateLoaded || googleTranslateLoading) {
            return;
        }

        googleTranslateLoading = true;

        window.TranslateInit = TranslateInit;

        const script = document.createElement("script");

        script.src =
            "https://translate.google.com/translate_a/element.js?cb=TranslateInit";

        script.async = true;

        script.onerror = function () {
            googleTranslateLoading = false;

            console.error(
                "Не удалось загрузить Google Translate"
            );
        };

        document.head.appendChild(script);
    }

    /*
     * Обработка выбора языка.
     */
    document.addEventListener("DOMContentLoaded", function () {
        updateLanguageMenu();

        document.querySelectorAll(
            ".header__lang-dropdown .header__lang-option"
        ).forEach(function (option) {
            option.addEventListener("click", function (event) {
                event.preventDefault();

                const lang = this.dataset.googleLang;

                if (!lang) {
                    return;
                }

                // Сохраняем язык и перезагружаем страницу.
                // Для RU устанавливается /ru/ru,
                // для EN — /ru/en, для BE — /ru/be.
                TranslateSetCookie(lang);

                window.location.reload();
            });
        });

        // Если ранее был выбран перевод,
        // загружаем виджет при открытии страницы.
        if (TranslateGetCode() !== "ru") {
            loadGoogleTranslate();
        }
    });
</script>