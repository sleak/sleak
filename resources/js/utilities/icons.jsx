/**
 * Icon utility for Gutenberg blocks
 */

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
 * @param {string} iconSet Icon set name (e.g., 'heroicons', 'icons', 'default')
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
        
        // For heroicons and other packages (not custom icons), add stroke attributes if missing
        // Custom icons are in 'icons' or 'default' set
        const isCustomIcon = iconSet === 'icons' || iconSet === 'default' || !iconSet;
        
        if (!isCustomIcon) {
            // Check if this is a heroicon outline variant (-o-)
            // Only add stroke attributes for outline variants, not mini (-m-) or solid (-c-)
            const isOutlineVariant = identifier.includes('-o-') || identifier.startsWith('heroicon-o-');
            
            if (isOutlineVariant) {
                // For heroicons outline variants, ensure stroke attributes are present
                // Check all child elements (path, circle, rect, etc.)
                const childElements = clonedChild.tagName === 'g' 
                    ? clonedChild.querySelectorAll('path, circle, rect, line, polyline, polygon, ellipse')
                    : [clonedChild];
                
                childElements.forEach(element => {
                    if (element.tagName === 'path' || element.tagName === 'circle' || 
                        element.tagName === 'rect' || element.tagName === 'line' ||
                        element.tagName === 'polyline' || element.tagName === 'polygon' ||
                        element.tagName === 'ellipse') {
                        // Only add stroke attributes if they don't already exist
                        if (!element.hasAttribute('stroke')) {
                            element.setAttribute('stroke-width', '1.5');
                            element.setAttribute('stroke', 'currentColor');
                        }
                        // Set fill to transparent if not already set
                        if (!element.hasAttribute('fill')) {
                            element.setAttribute('fill', 'transparent');
                        }
                    }
                });
            }
            // For non-outline heroicons (mini, solid) and other packages, preserve original attributes
        }
        // For custom icons, preserve all original attributes as-is
        
        symbol.appendChild(clonedChild);
    });

    sprite.appendChild(symbol);
    return hash;
}

/**
 * Initialize icons from componentConfig
 * Populates the sprite container with all available icons
 *
 * @returns {void}
 */
export function initializeIcons() {
    if (!window.componentConfig?.icons) {
        return;
    }

    window.componentConfig.icons.forEach(icon => {
        addIconToSprite(icon.name, icon.svg, icon.set);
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

    // Convert to array and format labels
    return Object.values(groups);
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
    if (set === 'heroicons') {
        return 'Hero icons';
    }
    // Convert kebab-case to Title Case
    return set
        .replace(/[-_]/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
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
    if (!window.componentConfig?.icons) {
        return null;
    }

    const iconData = getIcon(name);
    if (!iconData) {
        return null;
    }

    const hash = addIconToSprite(name, iconData.svg, iconData.set);
    if (!hash) {
        return null;
    }

    // Get viewBox and other attributes from SVG
    const parser = new DOMParser();
    const svgDoc = parser.parseFromString(iconData.svg, 'image/svg+xml');
    const svgElement = svgDoc.querySelector('svg');
    const viewBox = svgElement?.getAttribute('viewBox') || '0 0 24 24';
    
    // Determine if this is a custom icon (should preserve original fill behavior)
    const isCustomIcon = iconData.set === 'icons' || iconData.set === 'default' || !iconData.set;
    
    // Build SVG attributes - preserve original fill for custom icons, use currentColor for others
    const svgProps = {
        className,
        viewBox,
        ...props
    };
    
    // For non-custom icons (heroicons, etc), add fill="currentColor" if not already set
    // Custom icons will use their original fill attribute from the symbol
    if (!isCustomIcon && !props.fill) {
        svgProps.fill = 'currentColor';
    }

    return (
        <svg {...svgProps}>
            <use href={`#${hash}`} />
        </svg>
    );
}

