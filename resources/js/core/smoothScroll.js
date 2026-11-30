/**
 * Smooth Scroll Component
 * Handles smooth scrolling for all hash links with offset support and shake animation
 * Works on both click events and page load (for URLs with hash anchors)
 */
import { closeAllDrawers } from '/app/View/Components/Ui/Drawer/drawer.js';
import { defineInit } from '@core/components/registry.js';

export function initSmoothScroll(root = document) {
    if (root !== document && root !== document.documentElement && root !== document.body) {
        return;
    }

    if (document.documentElement.dataset.smoothScrollInitialized === 'true') {
        return;
    }

    document.documentElement.dataset.smoothScrollInitialized = 'true';

    const body = document.body;

    // Get offset from data-scroll-offset attribute (defaults to 80px)
    const offset = parseInt(body.getAttribute('data-scroll-offset') || '80', 10);

    // Disable CSS smooth scroll behavior to avoid conflicts
    document.documentElement.style.scrollBehavior = 'auto';

    // Store active scroll animation to allow cancellation
    let activeScrollAnimation = null;

    /**
     * Smoothly scrolls to target element with offset using custom animation
     */
    function smoothScrollTo(target, offset) {
        const targetElement = typeof target === 'string' 
            ? document.querySelector(target) 
            : target;

        if (!targetElement) {
            return;
        }

        // Cancel any existing scroll animation
        if (activeScrollAnimation) {
            cancelAnimationFrame(activeScrollAnimation.frameId);
            activeScrollAnimation = null;
        }

        // Calculate target position - recalculate to handle layout shifts
        function calculateTargetPosition() {
            const targetRect = targetElement.getBoundingClientRect();
            const currentScrollY = window.pageYOffset || document.documentElement.scrollTop;
            const targetTop = targetRect.top + currentScrollY;
            return Math.max(0, targetTop - offset);
        }

        const startScrollY = window.pageYOffset || document.documentElement.scrollTop;
        const targetY = calculateTargetPosition();
        const distance = targetY - startScrollY;
        
        // If already at target (within 2px), just trigger shake
        if (Math.abs(distance) < 2) {
            setTimeout(() => {
                triggerShakeAnimation(targetElement);
            }, 100);
            return;
        }

        // Calculate duration based on distance (min 300ms, max 800ms)
        const duration = Math.min(Math.max(Math.abs(distance) * 0.8, 300), 800);
        const startTime = performance.now();
        let frameId;

        function animateScroll(currentTime) {
            // Check if animation was cancelled
            if (!activeScrollAnimation || activeScrollAnimation.targetElement !== targetElement) {
                return;
            }

            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function (ease-in-out cubic) - smoother curve
            const easeInOut = progress < 0.5
                ? 4 * progress * progress * progress
                : 1 - Math.pow(-2 * progress + 2, 3) / 2;
            
            // Recalculate target position to handle layout shifts (especially near the end)
            const currentTargetY = calculateTargetPosition();
            const currentScrollY = startScrollY + (currentTargetY - startScrollY) * easeInOut;
            
            // Scroll to calculated position
            window.scrollTo({
                top: currentScrollY,
                left: 0,
                behavior: 'auto' // Explicitly disable smooth behavior
            });
            
            // Check if animation is complete
            if (progress >= 1) {
                // Ensure we're exactly at the target position
                const finalTargetY = calculateTargetPosition();
                window.scrollTo({
                    top: finalTargetY,
                    left: 0,
                    behavior: 'auto'
                });
                
                // Mark animation as complete
                activeScrollAnimation = null;
                
                // Wait for next frame to ensure scroll is complete, then trigger shake
                requestAnimationFrame(() => {
                    // Double-check we're at the target
                    const finalCheck = calculateTargetPosition();
                    const currentPos = window.pageYOffset || document.documentElement.scrollTop;
                    
                    if (Math.abs(currentPos - finalCheck) < 5) {
                        // Small delay before shake animation
                        setTimeout(() => {
                            triggerShakeAnimation(targetElement);
                        }, 100);
                    } else {
                        // If not quite there, scroll one more time and then shake
                        window.scrollTo({
                            top: finalCheck,
                            left: 0,
                            behavior: 'auto'
                        });
                        setTimeout(() => {
                            triggerShakeAnimation(targetElement);
                        }, 150);
                    }
                });
            } else {
                // Continue animation
                frameId = requestAnimationFrame(animateScroll);
                activeScrollAnimation = { frameId, targetElement };
            }
        }

        // Start animation
        frameId = requestAnimationFrame(animateScroll);
        activeScrollAnimation = { frameId, targetElement };
    }

    /**
     * Triggers shake animation on target element
     */
    function triggerShakeAnimation(element) {
        // Remove any existing shake class
        element.classList.remove('animate-shake');
        
        // Force reflow to ensure class removal is processed
        void element.offsetHeight;
        
        // Add shake class
        element.classList.add('animate-shake');
        
        setTimeout(() => {
            element.classList.remove('animate-shake');
        }, 1500);
    }

    /**
     * Scrolls to hash target element with smooth animation and focus management
     * @param {string} hashOrHref - Hash string (e.g., "#section") or full href
     * @param {boolean} updateUrl - Whether to update the URL hash (default: true)
     * @returns {boolean} - Returns true if scroll was successful, false otherwise
     */
    function scrollToHash(hashOrHref, updateUrl = true) {
        if (!hashOrHref) {
            return false;
        }

        // Extract hash value from href or use hash directly
        // Handles: "#section", "https://example.com/page#section", or "section"
        const hashIndex = hashOrHref.lastIndexOf('#');
        const hashValue = hashIndex >= 0 
            ? hashOrHref.substring(hashIndex + 1)
            : hashOrHref;

        if (!hashValue) {
            return false;
        }

        const hash = '#' + hashValue;

        // Find target element
        const targetId = decodeURIComponent(hashValue);
        const escapedName = window.CSS && typeof CSS.escape === 'function' ? CSS.escape(targetId) : targetId.replace(/["\\]/g, '');
        const target = document.getElementById(targetId) || document.querySelector(`[name="${escapedName}"]`);

        if (!target) {
            return false;
        }

        // Update URL hash without triggering scroll
        if (updateUrl) {
            if (history.pushState) {
                history.pushState(null, null, hash);
            } else {
                window.location.hash = hash;
            }
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo(0, Math.max(0, top));
        } else {
            smoothScrollTo(target, offset);
        }

        // Focus management for accessibility
        target.setAttribute('tabindex', '-1');
        target.focus();
        
        // Remove tabindex after focus to avoid tab navigation issues
        setTimeout(() => {
            target.removeAttribute('tabindex');
        }, 1000);

        return true;
    }

    /**
     * Handles click events on hash links
     */
    function handleHashLinkClick(e) {
        const link = e.currentTarget;
        const href = link.getAttribute('href');

        // Only handle hash links that start with #
        if (!href || !href.startsWith('#')) {
            return;
        }

        // Skip if it's an external link with hash
        if (href.includes('://') || href.startsWith('//')) {
            return;
        }

        // Prevent default behavior
        e.preventDefault();

        closeAllDrawers();

        // Use shared scrollToHash function
        scrollToHash(href, true);
    }

    // Attach click listeners to all hash links
    function attachListeners() {
        const hashLinks = document.querySelectorAll('a[href^="#"]');
        
        hashLinks.forEach(link => {
            // Remove existing listener if any (to avoid duplicates)
            link.removeEventListener('click', handleHashLinkClick);
            link.addEventListener('click', handleHashLinkClick);
        });
    }

    /**
     * Handles hash anchor on page load
     */
    function handleInitialHash() {
        const hash = window.location.hash;
        
        if (!hash || hash.length <= 1) {
            return;
        }
        
        // Check if browser has already jumped to the hash
        // If we're not at the top, the browser likely already jumped
        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
        if (currentScroll > 0) {
            // Browser already jumped, scroll back to top first
            window.scrollTo(0, 0);
        }

        // Function to perform smooth scroll after page is ready
        function performScroll() {
            // Small delay to ensure layout is stable, then use shared scrollToHash function
            requestAnimationFrame(() => {
                setTimeout(() => {
                    scrollToHash(hash, false);
                }, 100);
            });
        }

        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                // Wait a bit more for any dynamic content to load
                setTimeout(performScroll, 200);
            });
        } else {
            // DOM is already ready, but wait a bit for any dynamic content
            setTimeout(performScroll, 200);
        }
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            attachListeners();
            handleInitialHash();
        });
    } else {
        attachListeners();
        handleInitialHash();
    }

    // Re-attach listeners when new content is added (e.g., Alpine.js components)
    // Use MutationObserver to watch for new hash links
    const observer = new MutationObserver(() => {
        attachListeners();
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    return () => {
        observer.disconnect();
        delete document.documentElement.dataset.smoothScrollInitialized;
        document.documentElement.style.scrollBehavior = '';
    };
}

export const descriptor = defineInit('smoothScroll', initSmoothScroll);
