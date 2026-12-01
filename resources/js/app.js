import Alpine from 'alpinejs';

/**
 * Progressive enhancement only: every page is complete server-rendered HTML,
 * and these components add in-place tabs, the photo lightbox and click-to-load video.
 */

// Photo viewer for a work page. `images` is a list of { src, srcset, alt }.
Alpine.data('lightbox', (images) => ({
    images,
    index: null,

    get current() {
        return this.index === null ? null : this.images[this.index];
    },

    open(i) {
        this.index = i;
        document.documentElement.style.overflow = 'hidden';
        this.$nextTick(() => this.$refs.dialog?.focus());
    },

    close() {
        this.index = null;
        document.documentElement.style.overflow = '';
    },

    step(delta) {
        this.index = (this.index + delta + this.images.length) % this.images.length;
    },
}));

// External players (YouTube / Vimeo) are only loaded after the visitor presses play.
Alpine.data('videoEmbed', (src) => ({
    src,
    playing: false,
}));

// Running SMPTE timecode (HH:MM:SS:FF at 25fps) for the hero's camera HUD; static when motion is reduced.
Alpine.data('timecode', () => ({
    value: '00:00:00:00',

    init() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const started = performance.now();
        const pad = (n) => String(n).padStart(2, '0');

        this.timer = setInterval(() => {
            const frames = Math.floor(((performance.now() - started) / 1000) * 25);
            const seconds = Math.floor(frames / 25);
            this.value = [Math.floor(seconds / 3600), Math.floor(seconds / 60) % 60, seconds % 60, frames % 25].map(pad).join(':');
        }, 40);
    },

    destroy() {
        clearInterval(this.timer);
    },
}));

window.Alpine = Alpine;
Alpine.start();
