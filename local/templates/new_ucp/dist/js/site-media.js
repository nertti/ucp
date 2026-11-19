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

    function playVideo(video) {
        if (!video.getAttribute("src")) {
            video.src = video.dataset.heroVideo;
        }
        video.play().catch(() => {});
    }

    const videoObserver = "IntersectionObserver" in window && new IntersectionObserver((entries) => {
        for (const { target, intersectionRatio } of entries) {
            if (intersectionRatio < 0.5 && !target.paused) {
                target.pause();
            }
        }
    }, { threshold: 0.5 });

    document.querySelectorAll("video[data-hero-video]").forEach((video) => {
        const slide = video.closest(".swiper-slide");
        const play = slide.querySelector("[data-hero-play]");
        const sound = slide.querySelector("[data-hero-sound]");
        const icon = sound.querySelector("use");
        const iconSource = icon.getAttribute("href").split("#")[0];

        play.addEventListener("click", () => playVideo(video));
        sound.addEventListener("click", () => {
            video.muted = !video.muted;
        });
        video.addEventListener("volumechange", () => {
            icon.setAttribute("href", iconSource + (video.muted ? "#mdi:mute" : "#octicon:unmute-16"));
            sound.setAttribute("aria-label", video.muted ? "Включить звук" : "Выключить звук");
        });
        video.addEventListener("playing", () => {
            video.classList.add("has-started");
            play.hidden = true;
            sound.hidden = false;
        });
        video.addEventListener("pause", () => {
            play.hidden = false;
            sound.hidden = true;
        });
        if (videoObserver) {
            videoObserver.observe(video);
        }
    });
})();
