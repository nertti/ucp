document.addEventListener("DOMContentLoaded", () => {
    const home = document.querySelector(".home__services");
    const tabs = home?.querySelector(".tabs");
    const list = home?.querySelector(".services__main-list");
    const skeleton = home?.querySelector(".services__skeleton-list");
    const error = home?.querySelector("[data-service-error]");
    if (!tabs || !list || !skeleton || !error) {
        return;
    }

    function sortCards(cards) {
        const groups = [[], [], [], []];
        const priorities = ["популярная услуга", "рекомендуем"];
        for (const card of cards) {
            const tag = card.querySelector(".services__list-item-badge .label span")?.textContent.trim().toLowerCase();
            const priority = priorities.indexOf(tag);
            groups[priority !== -1 ? priority : tag ? 2 : 3].push(card);
        }
        for (const group of groups) {
            for (let i = group.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [group[i], group[j]] = [group[j], group[i]];
            }
        }
        return groups.flat();
    }

    const initialCards = sortCards([...list.children]);
    list.replaceChildren(...initialCards);
    const fetchedCards = new Map();
    let activeTab = tabs.querySelector("._active");
    let request;

    function render(tab, cards) {
        activeTab.classList.remove("_active");
        tab.classList.add("_active");
        activeTab = tab;
        list.replaceChildren(...cards);
        skeleton.classList.toggle("_empty-active", cards.length === 0);
    }

    tabs.addEventListener("click", async (event) => {
        const tab = event.target.closest(".tabs__item");
        if (!tab || (tab === activeTab && !request)) {
            return;
        }
        request?.abort();
        request = undefined;
        error.hidden = true;
        home.removeAttribute("aria-busy");

        const section = tab.dataset.section;
        if (!section || fetchedCards.has(section)) {
            render(tab, section ? fetchedCards.get(section) : initialCards);
            return;
        }

        const pending = new AbortController();
        request = pending;
        home.setAttribute("aria-busy", "true");
        try {
            const response = await fetch("/ajax/services.php", {
                method: "POST",
                body: new URLSearchParams({ scope: "home", section }),
                signal: pending.signal
            });
            if (!response.ok) {
                throw new Error("Services unavailable");
            }

            const fragment = document.createElement("template");
            fragment.innerHTML = await response.text();
            const results = fragment.content.querySelector(".services__main-list");
            if (!results) {
                throw new Error("Services list missing");
            }

            if (request === pending) {
                const cards = sortCards([...results.children]);
                fetchedCards.set(section, cards);
                render(tab, cards);
            }
        } catch (exception) {
            if (request === pending && exception.name !== "AbortError") {
                error.hidden = false;
            }
        } finally {
            if (request === pending) {
                request = undefined;
                home.removeAttribute("aria-busy");
            }
        }
    });
});
