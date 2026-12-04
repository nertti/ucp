(() => {
    function loadImage(image) {
        // The browser needs sizes before it evaluates srcset.
        for (const name of ["sizes", "srcset", "src"]) {
            const value = image.getAttribute("data-media-" + name);
            if (value) {
                image.setAttribute(name, value);
                image.removeAttribute("data-media-" + name);
            }
        }
    }

    const images = document.querySelectorAll("img[data-media-src]");
    if ("IntersectionObserver" in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            for (const { target, isIntersecting } of entries) {
                if (isIntersecting) {
                    imageObserver.unobserve(target);
                    loadImage(target);
                }
            }
        }, { rootMargin: "240px 0px" });
        images.forEach((image) => imageObserver.observe(image));
    } else {
        images.forEach(loadImage);
    }

    if (!("IntersectionObserver" in window)) {
        return;
    }

    document.querySelectorAll("video[data-hero-video]").forEach((video) => {
        const slide = video.closest(".swiper-slide");
        let visible = false;

        video.addEventListener("playing", () => {
            video.classList.add("has-started");
        }, { once: true });

        function updatePlayback() {
            const active = slide.classList.contains("swiper-slide-active") ||
                slide.parentElement.childElementCount === 1;

            if (visible && active) {
                if (video.paused) {
                    video.muted = true;
                    if (!video.getAttribute("src")) {
                        video.src = video.dataset.heroVideo;
                    }
                    video.play().catch(() => {});
                }
            } else if (!video.paused) {
                video.pause();
            }
        }

        const videoObserver = new IntersectionObserver((entries) => {
            visible = entries[entries.length - 1].isIntersecting;
            updatePlayback();
        });
        videoObserver.observe(video);

        // Swiper can change the active slide while it is still visible.
        const slideObserver = new MutationObserver(updatePlayback);
        slideObserver.observe(slide, { attributeFilter: ["class"] });
    });
})();
