(() => {
    const observed = new WeakSet();
    const resizeObserver = new ResizeObserver((entries) => {
        for (const { target } of entries) {
            const container = target.matches("table") ? target.parentElement : target;
            if (!container?.classList.contains("table-scroll")) {
                continue;
            }

            if (container.clientWidth > 0 && container.scrollWidth > container.clientWidth) {
                container.tabIndex = 0;
            } else {
                container.removeAttribute("tabindex");
            }
        }
    });

    function prepareTables() {
        for (const table of document.querySelectorAll(".wrapper table")) {
            if (observed.has(table) ||
                table.matches('[role="presentation"], [role="none"]') ||
                table.parentElement.closest("table, header, footer, nav")) {
                continue;
            }

            let container = table.parentElement;
            if (!container.classList.contains("table-scroll")) {
                container = document.createElement("div");
                container.className = "table-scroll";
                table.before(container);
                container.append(table);
            }

            observed.add(table);
            resizeObserver.observe(container);
            resizeObserver.observe(table);
        }
    }

    prepareTables();
    window.BX?.addCustomEvent?.("onFrameDataReceived", prepareTables);
})();
