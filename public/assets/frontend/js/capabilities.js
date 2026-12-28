document.querySelectorAll('.bk-gallery').forEach(gallery => {
    const controls = gallery.querySelector('.bk-gallery__controls');
    if (!controls) return;
    const toggle = controls.querySelector('[data-toggle]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const slider = new Swiper(gallery, {
        rewind: true,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: reducedMotion.matches ? 0 : 400,
        navigation: {
            prevEl: controls.querySelector('[data-prev]'),
            nextEl: controls.querySelector('[data-next]'),
        },
    });

    let paused = reducedMotion.matches;
    let visible = !('IntersectionObserver' in window);
    let timer;

    function schedule() {
        clearTimeout(timer);
        if (visible && !paused && !document.hidden) {
            timer = setTimeout(() => slider.slideNext(), 2500);
        }
    }

    function setPaused(value) {
        paused = value;
        toggle.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        toggle.firstElementChild.className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
        schedule();
    }

    toggle.addEventListener('click', () => setPaused(!paused));
    slider.on('touchStart', () => clearTimeout(timer));
    slider.on('touchEnd', schedule);
    slider.on('slideChange', schedule);
    document.addEventListener('visibilitychange', schedule);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            schedule();
        }).observe(gallery);
    }
    setPaused(paused);
    controls.hidden = false;
});
