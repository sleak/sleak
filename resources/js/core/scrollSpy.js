/**
 * ScrollSpy Component
 * Bootstrap-like scroll spy that highlights active navigation items based on scroll position
 */
export function initScrollSpy() {
    const body = document.body;
    
    // Only initialize if data-spy="scroll" exists on body
    if (!body.hasAttribute('data-spy') || body.getAttribute('data-spy') !== 'scroll') {
        return;
    }

    const navigation = document.getElementById('on-page-navigation');
    if (!navigation) {
        return;
    }

    // Get offset from data-offset attribute (defaults to 80px)
    const offset = parseInt(body.getAttribute('data-offset') || '80', 10);

    // Get active class from data-class attribute (defaults to 'active')
    const activeClass = body.getAttribute('data-class') || 'active';

    // Get all navigation links
    const navLinks = navigation.querySelectorAll('a[href^="#"]');
    
    if (navLinks.length === 0) {
        return;
    }

    // Get all target elements (headings with IDs)
    const targets = Array.from(navLinks).map(link => {
        const href = link.getAttribute('href');
        if (!href || !href.startsWith('#')) {
            return null;
        }
        
        const hash = href.split('#')[1];
        if (!hash) {
            return null;
        }

        const targetId = decodeURIComponent(hash);
        const target = document.getElementById(targetId);
        
        return target ? { link, target, id: targetId } : null;
    }).filter(Boolean);

    if (targets.length === 0) {
        return;
    }

    // Active link state
    let activeLink = null;

    /**
     * Updates active state on navigation links
     */
    function setActiveLink(link) {
        // Remove active state from all links and their parents
        navLinks.forEach(navLink => {
            const listItem = navLink.closest('li');
            if (listItem) {
                const contentDiv = listItem.querySelector('div');
                if (contentDiv) {
                    // Remove active class
                    contentDiv.classList.remove(activeClass);
                }
            }
        });

        // Set active state on current link
        if (link) {
            const listItem = link.closest('li');
            if (listItem) {
                const contentDiv = listItem.querySelector('div');
                if (contentDiv) {
                    // Add active class
                    contentDiv.classList.add(activeClass);
                }
            }
        }

        activeLink = link;
    }

    /**
     * Finds the active section based on scroll position
     */
    function findActiveSection() {
        const scrollPosition = window.scrollY + offset + 10; // Add small buffer

        // Find the last target that is above or at the scroll position
        let currentActive = null;
        
        for (let i = targets.length - 1; i >= 0; i--) {
            const { target, link } = targets[i];
            const targetTop = target.getBoundingClientRect().top + window.pageYOffset;
            
            if (targetTop <= scrollPosition) {
                currentActive = link;
                break;
            }
        }

        // If no section is found, use the first one if we're at the top
        if (!currentActive && window.scrollY < 100) {
            currentActive = targets[0]?.link || null;
        }

        // Only update if the active link has changed
        if (currentActive !== activeLink) {
            setActiveLink(currentActive);
        }
    }

    /**
     * Intersection Observer callback
     */
    function handleIntersection(entries) {
        // Find the entry that is most visible
        let mostVisible = null;
        let maxRatio = 0;

        entries.forEach(entry => {
            if (entry.isIntersecting && entry.intersectionRatio > maxRatio) {
                maxRatio = entry.intersectionRatio;
                mostVisible = entry.target;
            }
        });

        if (mostVisible) {
            const target = targets.find(t => t.target === mostVisible);
            if (target && target.link !== activeLink) {
                setActiveLink(target.link);
            }
        } else {
            // Fallback to scroll position if no intersection
            findActiveSection();
        }
    }

    // Create Intersection Observer
    const observerOptions = {
        root: null,
        rootMargin: `-${offset}px 0px -50% 0px`, // Account for offset
        threshold: [0, 0.1, 0.5, 1]
    };

    const observer = new IntersectionObserver(handleIntersection, observerOptions);

    // Observe all target elements
    targets.forEach(({ target }) => {
        observer.observe(target);
    });

    // Also listen to scroll events as fallback
    let scrollTimeout;
    function handleScroll() {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            findActiveSection();
        }, 100);
    }

    window.addEventListener('scroll', handleScroll, { passive: true });

    // Initial check
    findActiveSection();

    // Cleanup function (returned for potential cleanup needs)
    return () => {
        observer.disconnect();
        window.removeEventListener('scroll', handleScroll);
    };
}

