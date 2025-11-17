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
        
        // Extract hash value (improved logic similar to smoothScroll)
        const hashIndex = href.lastIndexOf('#');
        const hashValue = hashIndex >= 0 ? href.substring(hashIndex + 1) : null;
        
        if (!hashValue) {
            return null;
        }

        const targetId = decodeURIComponent(hashValue);
        const target = document.getElementById(targetId) || document.querySelector(`[name="${targetId}"]`);
        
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
        const scrollY = window.scrollY || window.pageYOffset || document.documentElement.scrollTop;
        const viewportHeight = window.innerHeight;
        const scrollPosition = scrollY + offset + 30;

        // Find the last section that has passed the scroll position (accounting for offset)
        // This ensures the active section is the one currently in view
        let currentActive = null;

        // Iterate from bottom to top to find the last section that has scrolled past
        for (let i = targets.length - 1; i >= 0; i--) {
            const { target, link } = targets[i];
            const rect = target.getBoundingClientRect();
            const targetTop = rect.top + scrollY;
            
            // Check if this section has passed the scroll position (with offset)
            if (targetTop <= scrollPosition) {
                currentActive = link;
                break;
            }
        }

        // If we're near the top and no section is active, use the first one
        if (!currentActive && scrollY < offset) {
            currentActive = targets[0]?.link || null;
        }

        // If we're at the bottom and no section is active, use the last one
        if (!currentActive && scrollY + viewportHeight >= document.documentElement.scrollHeight - 50) {
            currentActive = targets[targets.length - 1]?.link || null;
        }

        // Only update if the active link has changed
        if (currentActive !== activeLink) {
            setActiveLink(currentActive);
        }
    }

    // Use scroll-based detection as primary method (more reliable)
    let scrollTimeout;
    let isScrolling = false;
    
    function handleScroll() {
        if (!isScrolling) {
            isScrolling = true;
            requestAnimationFrame(() => {
                findActiveSection();
                isScrolling = false;
            });
        }
        
        // Also use throttled version for smoother updates during fast scrolling
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            findActiveSection();
        }, 150);
    }

    window.addEventListener('scroll', handleScroll, { passive: true });

    // Initial check after a short delay to ensure DOM is ready
    setTimeout(() => {
        findActiveSection();
    }, 100);

    // Cleanup function (returned for potential cleanup needs)
    return () => {
        window.removeEventListener('scroll', handleScroll);
        if (scrollTimeout) {
            clearTimeout(scrollTimeout);
        }
    };
}

