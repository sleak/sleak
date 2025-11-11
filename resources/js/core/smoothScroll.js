/**
 * Smooth Scroll Component
 * Handles smooth scrolling for all hash links with offset support and shake animation
 */
import { closeAllOffcanvases } from '../components/offcanvas.js';

export function initSmoothScroll() {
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
        
        // Remove shake class after animation completes (0.5s)
        setTimeout(() => {
            element.classList.remove('animate-shake');
        }, 500);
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

        const hash = href.split('#')[1];
        if (!hash) {
            return;
        }

        const targetId = decodeURIComponent(hash);
        const target = document.getElementById(targetId) || document.querySelector(`[name="${targetId}"]`);

        if (!target) {
            return;
        }

        // Prevent default behavior
        e.preventDefault();

        // Check if the link is inside an offcanvas and close all offcanvases if so
        const offcanvasElement = link.closest('[data-component="offcanvas"]');
        if (offcanvasElement) {
            closeAllOffcanvases();
        }

        // Smooth scroll to target
        smoothScrollTo(target, offset);

        // Update URL hash without triggering scroll
        if (history.pushState) {
            history.pushState(null, null, href);
        } else {
            window.location.hash = href;
        }

        // Focus management for accessibility
        target.setAttribute('tabindex', '-1');
        target.focus();
        
        // Remove tabindex after focus to avoid tab navigation issues
        setTimeout(() => {
            target.removeAttribute('tabindex');
        }, 1000);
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

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', attachListeners);
    } else {
        attachListeners();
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
}

