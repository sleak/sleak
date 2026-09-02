/**
 * Icon utility for Gutenberg blocks
 */

import { useState, useEffect } from '@wordpress/element';
import { useRefEffect } from '@wordpress/compose';

/**
 * Generate a unique hash for an icon identifier
 *
 * @param {string} identifier Icon identifier
 * @returns {string} Unique hash ID
 */
function iconHash(identifier) {
    let hash = 0;
    for (let i = 0; i < identifier.length; i++) {
        const char = identifier.charCodeAt(i);
        hash = ((hash << 5) - hash) + char;
        hash = hash & hash;
    }
    const sanitized = identifier.replace(/[^a-z0-9]/gi, '-').toLowerCase();
    return `icon-${Math.abs(hash)}-${sanitized}`;
}

/**
 * Ensure icon sprite container exists in the given document
 *
 * @param {Document} [doc=document]
 * @returns {SVGSVGElement} Sprite container element
 */
function ensureSpriteContainer(doc = document) {
    let sprite = doc.getElementById('blade-icons-sprite');
    if (!sprite) {
        sprite = doc.createElementNS('http://www.w3.org/2000/svg', 'svg');
        sprite.setAttribute('hidden', '');
        sprite.setAttribute('class', 'hidden');
        sprite.setAttribute('id', 'blade-icons-sprite');
        (doc.body || doc.documentElement).appendChild(sprite);
    }
    return sprite;
}

/**
 * Add icon to sprite if not already present
 *
 * @param {string} identifier Icon identifier
 * @param {string} svgMarkup SVG markup string
 * @param {string|null} iconSet Icon set name (e.g., 'icons', 'default')
 * @param {Document} [doc=document]
 * @returns {string|null} Hash ID of the icon symbol, or null if failed
 */
function addIconToSprite(identifier, svgMarkup, iconSet = null, doc = document) {
    const sprite = ensureSpriteContainer(doc);
    const hash = iconHash(identifier);

    if (sprite.querySelector(`#${hash}`)) {
        return hash;
    }

    const parser = new DOMParser();
    const svgDoc = parser.parseFromString(svgMarkup, 'image/svg+xml');
    const svgElement = svgDoc.querySelector('svg');

    if (!svgElement) {
        return null;
    }

    const symbol = doc.createElementNS('http://www.w3.org/2000/svg', 'symbol');
    symbol.setAttribute('id', hash);

    if (svgElement.getAttribute('viewBox')) {
        symbol.setAttribute('viewBox', svgElement.getAttribute('viewBox'));
    } else {
        symbol.setAttribute('viewBox', '0 0 24 24');
    }

    Array.from(svgElement.attributes).forEach(attr => {
        if (attr.name !== 'viewBox' && attr.name !== 'xmlns' && attr.name !== 'xmlns:xlink') {
            symbol.setAttribute(attr.name, attr.value);
        }
    });

    Array.from(svgElement.children).forEach(child => {
        symbol.appendChild(doc.importNode(child, true));
    });

    sprite.appendChild(symbol);
    return hash;
}

/**
 * Initialize icons from window.sleak
 *
 * @param {Document} [doc=document]
 * @returns {void}
 */
export function initializeIcons(doc = document) {
    if (!window.sleak?.icons) {
        return;
    }

    window.sleak.icons.forEach(icon => {
        if (icon.svg) {
            addIconToSprite(icon.name, icon.svg, icon.set, doc);
        }
    });
}

/**
 * Get icon data by name
 *
 * @param {string} name Icon identifier
 * @returns {object|null} Icon data object or null if not found
 */
export function getIcon(name) {
    if (!window.sleak?.icons) {
        return null;
    }
    return window.sleak.icons.find(i => i.name === name) || null;
}

/**
 * Get all icons
 *
 * @returns {array} Array of all icon data objects
 */
export function getAllIcons() {
    return window.sleak?.icons || [];
}

/**
 * Get icons grouped by set
 *
 * @returns {array} Array of icon groups with icons array
 */
export function getIconsByGroup() {
    if (!window.sleak?.icons) {
        return [];
    }

    const icons = window.sleak.icons;
    const groups = {};

    icons.forEach(icon => {
        const set = icon.set || 'default';
        if (!groups[set]) {
            groups[set] = {
                id: set,
                label: formatSetLabel(set),
                icons: []
            };
        }
        groups[set].icons.push(icon);
    });

    const groupArray = Object.values(groups);
    groupArray.sort((a, b) => {
        const aIsCustom = ['icons', 'default'].includes(a.id);
        const bIsCustom = ['icons', 'default'].includes(b.id);

        if (aIsCustom && !bIsCustom) return 1;
        if (!aIsCustom && bIsCustom) return -1;

        return 0;
    });

    return groupArray;
}

/**
 * Format set label for display
 *
 * @param {string} set Set identifier
 * @returns {string} Formatted label
 */
function formatSetLabel(set) {
    if (set === 'default' || set === 'icons') {
        return 'Custom Icons';
    }
    return set
        .replace(/[-_]/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
}

/**
 * Load SVG markup for an icon via AJAX if not available
 *
 * @param {string} name Icon identifier
 * @returns {Promise<string|null>} Promise that resolves to SVG markup or null
 */
function loadIconSvg(name) {
    if (!window.sleak?.iconAjaxUrl || !window.sleak?.iconAjaxNonce) {
        return Promise.resolve(null);
    }

    const formData = new FormData();
    formData.append('action', 'get_icon_svg');
    formData.append('nonce', window.sleak.iconAjaxNonce);
    formData.append('identifier', name);

    return fetch(window.sleak.iconAjaxUrl, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data?.svg) {
            if (window.sleak?.icons) {
                const icon = window.sleak.icons.find(i => i.name === name);
                if (icon) {
                    icon.svg = data.data.svg;
                }
            }
            return data.data.svg;
        }
        return null;
    })
    .catch(() => null);
}

/**
 * React component for rendering an icon
 *
 * @param {object} props Component props
 * @param {string} props.name Icon identifier (required)
 * @param {string} props.className Additional CSS classes
 * @returns {JSX.Element|null} Icon SVG element or null if icon not found
 */
export function Icon({ name, className = '', ...props }) {
    const [loadState, setLoadState] = useState({ name: null, svg: null, loading: false });

    const iconData = name && window.sleak?.icons ? getIcon(name) : null;
    const configSvg = iconData?.svg ?? null;
    const resolvedSvg = configSvg || (loadState.name === name ? loadState.svg : null);
    const hash = name ? iconHash(name) : '';

    useEffect(() => {
        if (!name || !iconData || configSvg) {
            return;
        }

        if (!window.sleak?.iconAjaxUrl) {
            return;
        }

        let cancelled = false;

        setLoadState({ name, svg: null, loading: true });

        loadIconSvg(name).then((svg) => {
            if (!cancelled) {
                setLoadState({ name, svg: svg || null, loading: false });
            }
        });

        return () => {
            cancelled = true;
        };
    }, [name, iconData, configSvg]);

    const ref = useRefEffect((element) => {
        if (!resolvedSvg) {
            return;
        }

        addIconToSprite(name, resolvedSvg, iconData?.set, element.ownerDocument);
    }, [name, resolvedSvg, iconData?.set]);

    if (!iconData || !resolvedSvg) {
        return null;
    }

    return (
        <svg
            ref={ref}
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            {...props}
            className={className || undefined}
        >
            <use href={`#${hash}`} />
        </svg>
    );
}
