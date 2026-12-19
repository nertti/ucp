document.addEventListener('DOMContentLoaded', () => {
    const projects = document.querySelector('[data-home-projects]');
    if (!projects) return;

    const preview = projects.querySelector('.home-projects__preview');
    const mobile = window.matchMedia('(max-width: 900px)');
    const links = [...projects.querySelectorAll('[data-home-project-index]')];
    let pendingIndex;

    function updateLinks() {
        const current = preview.swiper?.realIndex ?? 0;
        for (const [index, link] of links.entries()) {
            if (mobile.matches) link.removeAttribute('aria-controls');
            else link.setAttribute('aria-controls', preview.id);

            if (!mobile.matches && index === current) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        }
    }

    mobile.addEventListener('change', updateLinks);
    updateLinks();

    function selectProject(swiper, index) {
        // Loop mode can reorder slides. Update synchronously so a layout refresh sees the selected project.
        const slideIndex = swiper.slides.findIndex(slide => slide.dataset.homeProjectSlide === index);
        if (slideIndex !== -1) swiper.slideTo(slideIndex, 0);
    }

    function connectSlider() {
        const swiper = preview.swiper;
        if (!swiper?.initialized) return false;

        swiper.on('realIndexChange', updateLinks);
        updateLinks();
        if (pendingIndex !== undefined) {
            selectProject(swiper, pendingIndex);
            pendingIndex = undefined;
        }
        return true;
    }

    if (links.length > 1 && 'IntersectionObserver' in window && !connectSlider()) {
        // The shared slider initializes when its slide area enters the viewport.
        const observer = new MutationObserver(() => {
            if (connectSlider()) observer.disconnect();
        });
        observer.observe(preview, { attributeFilter: ['class'] });
    }

    projects.querySelector('.home-projects__list').addEventListener('click', event => {
        if (mobile.matches) return;

        const link = event.target.closest('[data-home-project-index]');
        if (!link || event.defaultPrevented || event.button !== 0
            || event.metaKey || event.ctrlKey || event.altKey || event.shiftKey) return;
        if (links.length > 1 && !('IntersectionObserver' in window)) return;

        event.preventDefault();
        if (links.length > 1) {
            const index = link.dataset.homeProjectIndex;
            const swiper = preview.swiper;
            if (swiper?.initialized) selectProject(swiper, index);
            else pendingIndex = index;
        }
        if (preview.getBoundingClientRect().top < 0) {
            preview.scrollIntoView({ block: 'start' });
        }
    });
});
