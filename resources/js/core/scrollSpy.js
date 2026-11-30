import { defineInit } from '@core/components/registry.js';

function navsIn(root) {
    const scope = root instanceof Document || root instanceof Element ? root : document;
    const navs = [...scope.querySelectorAll('nav[data-scroll-spy]')];

    if (root instanceof Element && root.matches('nav[data-scroll-spy]')) {
        navs.unshift(root);
    }

    return navs;
}

function bind(navigation) {
    if (navigation.dataset.scrollSpyInitialized === 'true') {
        return null;
    }

    navigation.dataset.scrollSpyInitialized = 'true';

    const offset = parseInt(navigation.getAttribute('data-scroll-spy-offset') || '80', 10);
    const activeClasses = (navigation.getAttribute('data-scroll-spy-class') || '').split(/\s+/).filter(Boolean);
    const navLinks = [...navigation.querySelectorAll('a[href^="#"]')];

    const targets = navLinks.map((link) => {
        const href = link.getAttribute('href') || '';
        const hashIndex = href.lastIndexOf('#');
        const hashValue = hashIndex >= 0 ? href.substring(hashIndex + 1) : '';

        if (!hashValue) {
            return null;
        }

        const id = decodeURIComponent(hashValue);
        const target = document.getElementById(id);

        return target ? { link, target, id } : null;
    }).filter(Boolean);

    if (targets.length === 0) {
        return null;
    }

    let activeLink = null;

    function setActiveLink(link) {
        navLinks.forEach((navLink) => {
            activeClasses.forEach((className) => navLink.classList.remove(className));
            navLink.removeAttribute('aria-current');
        });

        navigation.querySelectorAll('[data-active-trail]').forEach((item) => {
            item.removeAttribute('data-active-trail');
        });

        if (link) {
            if (activeClasses.length) {
                activeClasses.forEach((className) => link.classList.add(className));
            }

            link.setAttribute('aria-current', 'true');

            let item = link.closest('li');

            while (item && navigation.contains(item)) {
                item.setAttribute('data-active-trail', '');
                item = item.parentElement ? item.parentElement.closest('li') : null;
            }
        }

        updateProgressBar(link);
        activeLink = link;
    }

    function updateProgressBar(link) {
        if (navigation.getAttribute('data-component') !== 'table-of-contents') {
            return;
        }

        if (!link) {
            navigation.style.setProperty('--toc-progress-top', '0px');
            navigation.style.setProperty('--toc-progress-height', '0px');

            return;
        }

        const navRect = navigation.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();
        const trackTopOffset = 8;
        const topOffset = linkRect.top - navRect.top - trackTopOffset;

        navigation.style.setProperty('--toc-progress-top', `${topOffset}px`);
        navigation.style.setProperty('--toc-progress-height', `${linkRect.height}px`);
    }

    function documentTop(element) {
        const rect = element.getBoundingClientRect();

        if (rect.width === 0 && rect.height === 0) {
            return null;
        }

        let node = element;

        while (node && node !== document.body) {
            if (window.getComputedStyle(node).position === 'fixed') {
                return null;
            }

            node = node.parentElement;
        }

        return rect.top + (window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0);
    }

    function findActiveSection() {
        const scrollY = window.scrollY || window.pageYOffset || document.documentElement.scrollTop;
        const viewportHeight = window.innerHeight;
        const scrollPosition = scrollY + offset + 30;
        let currentActive = null;

        for (let i = targets.length - 1; i >= 0; i--) {
            const { target, link } = targets[i];
            const targetTop = documentTop(target);

            if (targetTop === null) {
                continue;
            }

            if (targetTop <= scrollPosition) {
                currentActive = link;
                break;
            }
        }

        if (!currentActive && scrollY < offset) {
            currentActive = targets[0]?.link || null;
        }

        if (!currentActive && scrollY + viewportHeight >= document.documentElement.scrollHeight - 50) {
            currentActive = targets[targets.length - 1]?.link || null;
        }

        if (currentActive !== activeLink) {
            setActiveLink(currentActive);
        }
    }

    let frame = 0;

    function handleScroll() {
        if (frame) {
            return;
        }

        frame = window.requestAnimationFrame(() => {
            frame = 0;
            findActiveSection();
        });
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    findActiveSection();

    return () => {
        window.removeEventListener('scroll', handleScroll);
        delete navigation.dataset.scrollSpyInitialized;

        if (frame) {
            window.cancelAnimationFrame(frame);
        }
    };
}

export function initScrollSpy(root = document) {
    const cleanups = navsIn(root).map(bind).filter(Boolean);

    if (cleanups.length === 0) {
        return;
    }

    return () => {
        cleanups.forEach((cleanup) => cleanup());
    };
}

export const descriptor = defineInit('scrollSpy', initScrollSpy);
