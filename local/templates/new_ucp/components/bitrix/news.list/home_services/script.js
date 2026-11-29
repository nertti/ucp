(() => {
    function initCarousels() {
        document.querySelectorAll('[data-home-services-carousel]').forEach(carousel => {
            const track = carousel.querySelector('[data-carousel-track]');
            const controls = carousel.querySelector('[data-carousel-controls]');
            const previous = carousel.querySelector('[data-carousel-prev]');
            const next = carousel.querySelector('[data-carousel-next]');

            function updateControls() {
                const maximum = track.scrollWidth - track.clientWidth;
                controls.hidden = maximum <= 1;
                previous.disabled = track.scrollLeft <= 1;
                next.disabled = track.scrollLeft >= maximum - 1;
            }

            function move(direction) {
                const [first, second] = track.children;
                if (!second) {
                    return;
                }
                const step = second.offsetLeft - first.offsetLeft;
                const target = Math.round(track.scrollLeft / step) + direction;
                track.scrollTo({
                    left: target * step,
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                });
            }

            track.dataset.carouselReady = '';
            previous.addEventListener('click', () => move(-1));
            next.addEventListener('click', () => move(1));
            track.addEventListener('scroll', updateControls, { passive: true });
            new ResizeObserver(updateControls).observe(track);
            updateControls();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCarousels, { once: true });
    } else {
        initCarousels();
    }
})();
