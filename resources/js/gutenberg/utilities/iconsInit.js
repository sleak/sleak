/**
 * Icon sprite initialization for block preview (no React/WordPress deps)
 *
 * Used by editorPreview.js in both parent and iframe. The main icons.jsx
 * has React dependencies that require the wp global — this file does not.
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

function addIconToSprite(identifier, svgMarkup) {
    const sprite = ensureSpriteContainer();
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

    const symbol = document.createElementNS('http://www.w3.org/2000/svg', 'symbol');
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
        symbol.appendChild(child.cloneNode(true));
    });

    sprite.appendChild(symbol);
    return hash;
}

/**
 * Populate the sprite container from componentConfig.icons
 *
 * @returns {void}
 */
export function initializeIcons() {
    if (!window.componentConfig?.icons) {
        return;
    }

    window.componentConfig.icons.forEach(icon => {
        if (icon.svg) {
            addIconToSprite(icon.name, icon.svg);
        }
    });
}
