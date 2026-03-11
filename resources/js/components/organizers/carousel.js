import EmblaCarousel from 'embla-carousel';

export function initCarousels() {
    const carouselElements = document.querySelectorAll('[data-component="carousel"]');

    carouselElements.forEach((carouselElement) => {
        const container = carouselElement.querySelector('[data-embla-container]');
        if (!container) return;

        const uniqueId = carouselElement.dataset.emblaId;
        const showArrows = carouselElement.dataset.showArrows === 'true';
        const showDots = carouselElement.dataset.showDots === 'true';
        const showProgress = carouselElement.dataset.showProgress === 'true';
        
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

        // Initialize Embla - pass the viewport (carouselElement) not the container
        // Embla expects the viewport element (overflow container) as first argument
        const embla = EmblaCarousel(carouselElement, options);

        // Setup navigation arrows
        if (showArrows) {
            const prevButton = carouselElement.querySelector(`[data-embla-prev="${uniqueId}"]`);
            const nextButton = carouselElement.querySelector(`[data-embla-next="${uniqueId}"]`);

            if (prevButton) {
                prevButton.addEventListener('click', () => embla.scrollPrev());
            }

            if (nextButton) {
                nextButton.addEventListener('click', () => embla.scrollNext());
            }

            // Update button states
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

        // Setup dot indicators
        if (showDots) {
            const dotsContainer = carouselElement.querySelector(`[data-embla-dots="${uniqueId}"]`);
            if (dotsContainer) {
                let dots = [];
                const baseDotClass = 'w-3 h-3 rounded-full border-2 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900/30';
                const inactiveDotClass = 'border-gray-200 bg-white hover:border-gray-400';
                const activeDotClass = 'border-primary-500 bg-primary-500';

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
                        dot.addEventListener('click', () => embla.scrollTo(i));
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
}

