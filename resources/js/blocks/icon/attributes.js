import ClassFactory from '@utilities/classFactory';

/**
 * Get icon element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Icon config
 * @param {Object} commonConfig - Common config
 * @return {Object} Icon attributes object
 */
export function getIconAttributes(attributes, config, commonConfig) {
    const classes = new ClassFactory();

    const {
        element = 'div',
        size = 'md',
        type = false,
        theme = false,
        pill = false,
        cursor = false,
        rotate = false,
        link = {},
        class: customClass = ''
    } = attributes;

    // Base icon classes
    if (config.base) {
        classes.apply(config.base);
    }

    // Check if link is provided
    const isLink = (link?.href || link?.url) ? true : false;
    const isButton = element === 'button';

    // Size classes
    if (size && config.size && config.size[size]) {
        if (type === 'boxed') {
            // When boxed, size classes go to inner div, padding goes to wrapper
            if (config.type?.boxed && config.type.boxed[size]) {
                classes.apply(config.type.boxed[size]);
            }
        } else {
            // When not boxed, size classes go to wrapper
            classes.apply(config.size[size]);
        }
    }

    // Type (boxed) styling
    if (type === 'boxed') {
        // Pill styling (only applies when boxed)
        const pillKey = pill ? 'true' : 'false';
        if (config.pill && config.pill[pillKey]) {
            classes.apply(config.pill[pillKey]);
        }

        // Theme colors (only applies when boxed)
        if (theme && config.theme && config.theme[theme]) {
            classes.apply(config.theme[theme]);
        } else if (config.theme && config.theme.default) {
            classes.apply(config.theme.default);
        }
    } else {
        // Default color when not boxed
        if (config.defaultColor) {
            classes.apply(config.defaultColor);
        }
    }

    // Cursor style
    if (cursor && config.cursor && config.cursor[cursor]) {
        classes.apply(config.cursor[cursor]);
    }

    // Interactive styles for buttons and links
    if (isButton || isLink) {
        // Add cursor pointer if not already set
        if (!cursor && config.interactive?.cursor) {
            classes.apply(config.interactive.cursor);
        }

        // Add interactive base classes
        if (config.interactive?.base) {
            classes.apply(config.interactive.base);
        }

        // Add focus ring color
        if (type === 'boxed' && theme && config.focusRing && config.focusRing[theme]) {
            classes.apply(config.focusRing[theme]);
        } else if (config.focusRing && config.focusRing.default) {
            classes.apply(config.focusRing.default);
        }
    }

    // Rotation
    if (rotate) {
        if (config.rotate && config.rotate[rotate]) {
            classes.apply(config.rotate[rotate]);
        } else {
            // For custom rotation values, we'll need inline style
            classes.apply('transform');
        }
    }

    // Custom class
    if (customClass) {
        classes.add(customClass);
    }

    // Create icon attributes object
    const iconAttributes = {
        className: classes.get()
    };

    // Handle link attributes
    if (link?.href) {
        iconAttributes.href = link.href;
        iconAttributes.role = 'button';
    }

    if (link?.url) {
        iconAttributes.href = link.url;
        iconAttributes.role = 'button';
    }

    if (link?.title) {
        iconAttributes.title = link.title;
    }

    if (link?.target) {
        iconAttributes.target = link.target;
    }

    if (link?.rel) {
        iconAttributes.rel = link.rel;
    }

    if (link?.download) {
        iconAttributes.download = link.download;
    }

    // Custom rotation value (if not standard)
    if (rotate && !config.rotate?.[rotate]) {
        iconAttributes.style = `transform: rotate(${rotate}deg);`;
    }

    // Determine element type
    const TagName = 'div'; // isLink ? 'a' : element || 

    // Determine inner div classes
    let innerDivClasses = '';
    if (type === 'boxed') {
        const sizeClass = size && config.size && config.size[size] ? config.size[size] : '';
        const boxedClasses = config.innerDiv?.boxed || 'flex items-center justify-center [&>svg]:w-full [&>svg]:h-full';
        innerDivClasses = `${sizeClass} ${boxedClasses}`.trim();
    } else {
        innerDivClasses = config.innerDiv?.default || 'w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full';
    }

    return {
        TagName,
        iconAttributes,
        innerDivClasses
    };
}

