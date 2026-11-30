import lightGallery from 'lightgallery';
import lgZoom from 'lightgallery/plugins/zoom';
import lgThumbnail from 'lightgallery/plugins/thumbnail';
import { queryWithin } from '@core/components/query.js';
import { defineInit } from '@core/components/registry.js';

let EmblaCarousel;
let emblaCarouselFade;
let emblaCarouselAutoHeight;
let libraries;

function loadEmbla() {
    if (!libraries) {
        libraries = Promise.all([
            import('embla-carousel'),
            import('embla-carousel-fade'),
            import('embla-carousel-auto-height'),
        ]).then(([embla, fade, autoHeight]) => {
            EmblaCarousel = embla.default;
            emblaCarouselFade = fade.default;
            emblaCarouselAutoHeight = autoHeight.default;
        });
    }

    return libraries;
}

export function initImageSliders(root = document) {
    if (queryWithin(root, '[data-component="image-slider"]').length === 0) {
        return;
    }

    let cleanup = () => {};
    let cancelled = false;

    loadEmbla().then(() => {
        if (cancelled) {
            return;
        }

        const result = mountImageSliders(root);

        if (typeof result === 'function') {
            cleanup = result;
        }
    });

    return () => {
        cancelled = true;
        cleanup();
    };
}

function mountImageSliders(root = document) {
    const instances = [];
    const sliderElements = queryWithin(root, '[data-component="image-slider"]');

    sliderElements.forEach((sliderElement) => {
        if (sliderElement.dataset.emblaInitialized) return;

        const container = sliderElement.querySelector('[data-embla-container]');
        if (!container) return;

        sliderElement.dataset.emblaInitialized = 'true';

        const uniqueId = sliderElement.dataset.emblaId;
        const showArrows = sliderElement.dataset.showArrows === 'true';
        const showProgress = sliderElement.dataset.showProgress === 'true';
        const effect = sliderElement.dataset.emblaEffect || 'fade';
        const aspectRatio = sliderElement.dataset.aspectRatio || '';
        const lightboxEnabled = sliderElement.dataset.lightbox === 'true';
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let options = {};
        if (sliderElement.hasAttribute('data-embla-options')) {
            const optionsValue = sliderElement.dataset.emblaOptions;
            if (optionsValue) {
                try {
                    options = JSON.parse(optionsValue);
                } catch (e) {
                    const rawAttr = sliderElement.getAttribute('data-embla-options');
                    if (rawAttr) {
                        try {
                            const textarea = document.createElement('textarea');
                            textarea.innerHTML = rawAttr;
                            options = JSON.parse(textarea.value);
                        } catch (e2) {
                            console.warn('Failed to parse embla options for image slider:', e2);
                            options = {};
                        }
                    }
                }
            }
        }

        if (prefersReducedMotion) {
            options = { ...options, duration: 0 };
        }

        const plugins = [];
        if (effect === 'fade') {
            plugins.push(emblaCarouselFade());
        }
        if (aspectRatio === 'auto') {
            plugins.push(emblaCarouselAutoHeight());
        }
        const embla = EmblaCarousel(sliderElement, options, plugins);
        let gallery = null;

        // Fix 0-height when images load after init: reInit when images load (auto-height only)
        if (aspectRatio === 'auto') {
            let reInitScheduled = false;
            const scheduleReInit = () => {
                if (reInitScheduled) return;
                reInitScheduled = true;
                requestAnimationFrame(() => {
                    embla.reInit();
                    reInitScheduled = false;
                });
            };
            container.querySelectorAll('img').forEach((img) => {
                if (img.complete) {
                    scheduleReInit();
                } else {
                    img.addEventListener('load', scheduleReInit);
                    img.addEventListener('error', scheduleReInit);
                }
            });
            window.addEventListener('load', scheduleReInit, { once: true });
        }

        if (showArrows) {
            const prevButton = sliderElement.querySelector(`[data-embla-prev="${uniqueId}"]`);
            const nextButton = sliderElement.querySelector(`[data-embla-next="${uniqueId}"]`);

            if (prevButton) {
                prevButton.addEventListener('click', () => embla.scrollPrev(prefersReducedMotion));
            }

            if (nextButton) {
                nextButton.addEventListener('click', () => embla.scrollNext(prefersReducedMotion));
            }

            const updateButtonStates = () => {
                if (prevButton) {
                    prevButton.disabled = !embla.canScrollPrev();
                }
                if (nextButton) {
                    nextButton.disabled = !embla.canScrollNext();
                }
            };

            embla.on('select', updateButtonStates);
            updateButtonStates();
        }

        if (showProgress) {
            const progressBar = sliderElement.querySelector(`[data-embla-progress="${uniqueId}"] > div`);
            if (progressBar) {
                const updateProgress = () => {
                    progressBar.style.width = `${embla.scrollProgress() * 100}%`;
                };

                embla.on('scroll', updateProgress);
                embla.on('reInit', updateProgress);
                updateProgress();
            }
        }

        if (lightboxEnabled) {
            gallery = lightGallery(sliderElement, {
                selector: '[data-lightbox-item]',
                plugins: [lgZoom, lgThumbnail],
            });
        }

        instances.push({ element: sliderElement, embla, gallery });
    });

    return () => {
        instances.forEach(({ element, embla, gallery }) => {
            if (gallery && typeof gallery.destroy === 'function') {
                gallery.destroy();
            }

            embla.destroy();
            delete element.dataset.emblaInitialized;
        });
    };
}

export const descriptor = defineInit('imageSlider', initImageSliders);
