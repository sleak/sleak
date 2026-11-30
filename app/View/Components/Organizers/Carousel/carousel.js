import { queryWithin } from '@core/components/query.js';
import { defineInit } from '@core/components/registry.js';

let EmblaCarousel;
let libraries;

function loadEmbla() {
    if (!libraries) {
        libraries = import('embla-carousel').then((module) => {
            EmblaCarousel = module.default;
        });
    }

    return libraries;
}

export function initCarousels(root = document) {
    if (queryWithin(root, '[data-component="carousel"]').length === 0) {
        return;
    }

    let cleanup = () => {};
    let cancelled = false;

    loadEmbla().then(() => {
        if (cancelled) {
            return;
        }

        const result = mountCarousels(root);

        if (typeof result === 'function') {
            cleanup = result;
        }
    });

    return () => {
        cancelled = true;
        cleanup();
    };
}

function mountCarousels(root = document) {
    const instances = [];
    const carouselElements = queryWithin(root, '[data-component="carousel"]');

    carouselElements.forEach((carouselElement) => {
        if (carouselElement.dataset.emblaInitialized) return;

        const container = carouselElement.querySelector('[data-embla-container]');
        if (!container) return;

        carouselElement.dataset.emblaInitialized = 'true';

        const uniqueId = carouselElement.dataset.emblaId;
        const showArrows = carouselElement.dataset.showArrows === 'true';
        const showDots = carouselElement.dataset.showDots === 'true';
        const showProgress = carouselElement.dataset.showProgress === 'true';
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Parse options from data attribute
        // Note: dataset automatically converts kebab-case to camelCase and decodes HTML entities
        let options = {};
        if (carouselElement.hasAttribute('data-embla-options')) {
            const optionsValue = carouselElement.dataset.emblaOptions;
            if (optionsValue) {
                try {
                    options = JSON.parse(optionsValue);
                } catch (e) {
                    // Fallback: read raw attribute and decode manually
                    const rawAttr = carouselElement.getAttribute('data-embla-options');
                    if (rawAttr) {
                        try {
                            // Create a textarea to decode HTML entities properly
                            const textarea = document.createElement('textarea');
                            textarea.innerHTML = rawAttr;
                            const decoded = textarea.value;
                            options = JSON.parse(decoded);
                        } catch (e2) {
                            console.warn('Failed to parse embla options. Raw:', rawAttr, 'Dataset:', optionsValue, 'Error:', e2);
                            options = {};
                        }
                    }
                }
            }
        }

        if (prefersReducedMotion) {
            options = { ...options, duration: 0 };
        }

        // Initialize Embla - pass the viewport (carouselElement) not the container
        // Embla expects the viewport element (overflow container) as first argument
        const embla = EmblaCarousel(carouselElement, options);
        instances.push({ element: carouselElement, embla });

        // Setup navigation arrows
        if (showArrows) {
            const prevButton = carouselElement.querySelector(`[data-embla-prev="${uniqueId}"]`);
            const nextButton = carouselElement.querySelector(`[data-embla-next="${uniqueId}"]`);

            if (prevButton) {
                prevButton.addEventListener('click', () => embla.scrollPrev(prefersReducedMotion));
            }

            if (nextButton) {
                nextButton.addEventListener('click', () => embla.scrollNext(prefersReducedMotion));
            }

            // Update button states
            const updateButtonStates = () => {
                if (prevButton) {
                    const isDisabled = !embla.canScrollPrev();
                    prevButton.disabled = isDisabled;
                    
                    // Hide wrapper for inline arrows when disabled
                    const prevWrapper = carouselElement.querySelector('[data-embla-arrow-wrapper="prev"]');
                    if (prevWrapper) {
                        prevWrapper.classList.toggle('hidden', isDisabled);
                    }
                }
                if (nextButton) {
                    const isDisabled = !embla.canScrollNext();
                    nextButton.disabled = isDisabled;
                    
                    // Hide wrapper for inline arrows when disabled
                    const nextWrapper = carouselElement.querySelector('[data-embla-arrow-wrapper="next"]');
                    if (nextWrapper) {
                        nextWrapper.classList.toggle('hidden', isDisabled);
                    }
                }
            };

            embla.on('select', updateButtonStates);
            updateButtonStates();
        }

        // Setup dot indicators
        if (showDots) {
            const dotsContainer = carouselElement.querySelector(`[data-embla-dots="${uniqueId}"]`);
            if (dotsContainer) {
                let dots = [];
                const baseDotClass = prefersReducedMotion
                    ? 'w-3 h-3 rounded-pill border-2 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-page focus:ring-border-subtle'
                    : 'w-3 h-3 rounded-pill border-2 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-page focus:ring-border-subtle';
                const inactiveDotClass = 'border-border-subtle bg-page hover:border-border-strong';
                const activeDotClass = 'border-accent bg-accent';

                const applyDotState = (dot, isActive) => {
                    dot.className = `${baseDotClass} ${isActive ? activeDotClass : inactiveDotClass}`;
                    dot.setAttribute('aria-current', isActive ? 'true' : 'false');
                };

                // Function to create/update dots based on scroll snap points
                const createDots = () => {
                    // Clear existing dots
                    dotsContainer.innerHTML = '';
                    dots = [];

                    // Get scroll snap list - this gives us the actual number of pages/snaps
                    const scrollSnapList = embla.scrollSnapList();
                    
                    // Create dots based on scroll snap points, not slide count
                    for (let i = 0; i < scrollSnapList.length; i++) {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                        dot.addEventListener('click', () => embla.scrollTo(i, prefersReducedMotion));
                        applyDotState(dot, false);
                        dotsContainer.appendChild(dot);
                        dots.push(dot);
                    }
                };

                // Update dot states
                const updateDots = () => {
                    const selectedIndex = embla.selectedScrollSnap();
                    dots.forEach((dot, index) => {
                        applyDotState(dot, index === selectedIndex);
                    });
                };

                // Create dots initially
                createDots();

                // Update dots when selection changes
                embla.on('select', updateDots);
                
                // Recreate dots when breakpoints change (reInit event)
                embla.on('reInit', () => {
                    createDots();
                    updateDots();
                });

                // Initial update
                updateDots();
            }
        }

        // Setup progress indicator
        if (showProgress) {
            const progressBar = carouselElement.querySelector(`[data-embla-progress="${uniqueId}"] > div`);
            if (progressBar) {
                const updateProgress = () => {
                    const progress = embla.scrollProgress();
                    progressBar.style.width = `${progress * 100}%`;
                };

                // Update progress on scroll
                embla.on('scroll', updateProgress);
                
                // Update progress when breakpoints change
                embla.on('reInit', updateProgress);
                
                // Initial update
                updateProgress();
            }
        }
    });

    return () => {
        instances.forEach(({ element, embla }) => {
            embla.destroy();
            delete element.dataset.emblaInitialized;
        });
    };
}

export const descriptor = defineInit('carousel', initCarousels);
