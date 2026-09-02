/**
 * Icon sprite initialization for block preview (no React/WordPress deps)
 *
 * Used by editorPreview.js inside the canvas iframe. Sprite helpers take a
 * Document so symbols live in the same document as <use href="#id">.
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

function addIconToSprite(identifier, svgMarkup, doc = document) {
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
 * Populate the sprite container from window.sleak.icons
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
            addIconToSprite(icon.name, icon.svg, doc);
        }
    });
}
