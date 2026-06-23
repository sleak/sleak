/**
 * Icon utility for Gutenberg blocks
 */

import { useState, useEffect, createElement } from '@wordpress/element';

/**
 * Convert SVG attribute names to React DOM property names.
 *
 * @param {string} name
 * @returns {string}
 */
function svgAttrName(name) {
    if (name === 'class') {
        return 'className';
    }

    if (name.startsWith('aria-') || name.startsWith('data-')) {
        return name;
    }

    if (!name.includes('-')) {
        return name;
    }

    return name.replace(/-([a-z])/g, (_, char) => char.toUpperCase());
}

/**
 * Parse SVG markup into React-friendly svg props and inner HTML.
 *
 * @param {string} svgMarkup
 * @returns {{ attributes: Record<string, string>, innerHtml: string }|null}
 */
function parseSvgMarkup(svgMarkup) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(svgMarkup, 'image/svg+xml');
    const svg = doc.querySelector('svg');

    if (!svg || doc.querySelector('parsererror')) {
        return null;
    }

    const attributes = {};

    Array.from(svg.attributes).forEach((attr) => {
        if (['xmlns', 'xmlns:xlink', 'width', 'height'].includes(attr.name)) {
            return;
        }

        attributes[svgAttrName(attr.name)] = attr.value;
    });

    if (!attributes.viewBox) {
        attributes.viewBox = '0 0 24 24';
    }

    return {
        attributes,
        innerHtml: svg.innerHTML,
    };
}

/**
 * Render icon SVG inline (avoids cross-document sprite issues in the editor iframe).
 *
 * @param {string} svgMarkup
 * @param {string} className
 * @param {Record<string, unknown>} props
 * @returns {import('react').ReactElement|null}
 */
export function renderInlineIcon(svgMarkup, className = '', props = {}) {
    const parsed = parseSvgMarkup(svgMarkup);

    if (!parsed) {
        return null;
    }

    const { class: svgClass, className: svgClassName, ...svgAttributes } = parsed.attributes;
    const mergedClassName = [className, svgClassName, svgClass].filter(Boolean).join(' ');

    return createElement('svg', {
        ...svgAttributes,
        ...props,
        className: mergedClassName || undefined,
        xmlns: 'http://www.w3.org/2000/svg',
        dangerouslySetInnerHTML: { __html: parsed.innerHtml },
    });
}

/**
 * Generate a unique hash for an icon identifier
 *
 * @param {string} identifier Icon identifier
 * @returns {string} Unique hash ID
 */
function iconHash(identifier) {
    // Simple hash function - creates a consistent hash from the identifier
    let hash = 0;
    for (let i = 0; i < identifier.length; i++) {
        const char = identifier.charCodeAt(i);
        hash = ((hash << 5) - hash) + char;
        hash = hash & hash; // Convert to 32bit integer
    }
    // Create a safe ID by sanitizing the identifier
    const sanitized = identifier.replace(/[^a-z0-9]/gi, '-').toLowerCase();
    return `icon-${Math.abs(hash)}-${sanitized}`;
}

/**
 * Ensure icon sprite container exists in DOM
 *
 * @returns {HTMLElement} Sprite container element
 */
function ensureSpriteContainer() {
    let sprite = document.getElementById('blade-icons-sprite');
    if (!sprite) {
        sprite = document.createElement('svg');
        sprite.setAttribute('hidden', '');
        sprite.setAttribute('class', 'hidden');
        sprite.setAttribute('id', 'blade-icons-sprite');
        document.body.appendChild(sprite);
    }
    return sprite;
}

/**
 * Add icon to sprite if not already present
 *
 * @param {string} identifier Icon identifier
 * @param {string} svgMarkup SVG markup string
 * @param {string} iconSet Icon set name (e.g., 'icons', 'default')
 * @returns {string|null} Hash ID of the icon symbol, or null if failed
 */
function addIconToSprite(identifier, svgMarkup, iconSet = null) {
    const sprite = ensureSpriteContainer();
    const hash = iconHash(identifier);

    // Check if symbol already exists
    if (sprite.querySelector(`#${hash}`)) {
        return hash;
    }

    // Parse SVG and extract content
    const parser = new DOMParser();
    const svgDoc = parser.parseFromString(svgMarkup, 'image/svg+xml');
    const svgElement = svgDoc.querySelector('svg');

    if (!svgElement) {
        return null;
    }

    // Create symbol element
    const symbol = document.createElementNS('http://www.w3.org/2000/svg', 'symbol');
    symbol.setAttribute('id', hash);

    // Copy viewBox and other attributes from original SVG
    if (svgElement.getAttribute('viewBox')) {
        symbol.setAttribute('viewBox', svgElement.getAttribute('viewBox'));
    } else {
        // Default viewBox if not present
        symbol.setAttribute('viewBox', '0 0 24 24');
    }

    // Copy all other attributes from the original SVG element
    Array.from(svgElement.attributes).forEach(attr => {
        if (attr.name !== 'viewBox' && attr.name !== 'xmlns' && attr.name !== 'xmlns:xlink') {
            symbol.setAttribute(attr.name, attr.value);
        }
    });

    // Copy all children and preserve their attributes
    Array.from(svgElement.children).forEach(child => {
        const clonedChild = child.cloneNode(true);
        symbol.appendChild(clonedChild);
    });

    sprite.appendChild(symbol);
    return hash;
}

/**
 * Initialize icons from componentConfig
 * Populates the sprite container with all available icons
 * Only initializes icons that have SVG markup available
 *
 * @returns {void}
 */
export function initializeIcons() {
    if (!window.componentConfig?.icons) {
        return;
    }

    window.componentConfig.icons.forEach(icon => {
        // Only add to sprite if SVG markup is available
        if (icon.svg) {
            addIconToSprite(icon.name, icon.svg, icon.set);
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
    if (!window.componentConfig?.icons) {
        return null;
    }
    return window.componentConfig.icons.find(i => i.name === name) || null;
}

/**
 * Get all icons
 *
 * @returns {array} Array of all icon data objects
 */
export function getAllIcons() {
    return window.componentConfig?.icons || [];
}

/**
 * Get icons grouped by set
 *
 * @returns {array} Array of icon groups with icons array
 */
export function getIconsByGroup() {
    if (!window.componentConfig?.icons) {
        return [];
    }

    const icons = window.componentConfig.icons;
    const groups = {};

    // Group icons by set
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

    // Convert to array and sort so custom icons (icons, default) are last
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
    // Convert kebab-case to Title Case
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
    if (!window.componentConfig?.iconAjaxUrl || !window.componentConfig?.iconAjaxNonce) {
        return Promise.resolve(null);
    }

    const formData = new FormData();
    formData.append('action', 'get_icon_svg');
    formData.append('nonce', window.componentConfig.iconAjaxNonce);
    formData.append('identifier', name);

    return fetch(window.componentConfig.iconAjaxUrl, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data?.svg) {
            // Update icon in componentConfig
            if (window.componentConfig?.icons) {
                const icon = window.componentConfig.icons.find(i => i.name === name);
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
 * @param {object} props.props Additional props to pass to SVG element
 * @returns {JSX.Element|null} Icon SVG element or null if icon not found
 */
export function Icon({ name, className = '', ...props }) {
    const [loadState, setLoadState] = useState({ name: null, svg: null, loading: false });

    const iconData = name && window.componentConfig?.icons ? getIcon(name) : null;
    const configSvg = iconData?.svg ?? null;
    const resolvedSvg = configSvg || (loadState.name === name ? loadState.svg : null);

    useEffect(() => {
        if (!name || !iconData || configSvg) {
            return;
        }

        if (!window.componentConfig?.iconAjaxUrl) {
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

    if (!iconData || !resolvedSvg) {
        return null;
    }

    return renderInlineIcon(resolvedSvg, className, props);
}