import ClassFactory from '@utilities/classFactory';

/**
 * Get button element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Button config
 * @param {Object} commonConfig - Common config
 * @return {Object} Button attributes object
 */
export function getButtonAttributes(attributes, config, commonConfig) {
    const classes = new ClassFactory();

    const {
        element,
        themeType = 'solid',
        themeColor,
        size = 'md',
        chevron,
        pill,
        type,
        display,
        link
    } = attributes;

    // Base button classes
    if (config.base) {
        classes.apply(config.base);
    }

    // Map WordPress color slugs to button color system
    // Map both the -500 slugs and the button color values for backward compatibility
    const colorMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'red-500': 'danger',
        'yellow-500': 'warning',
        // Also support direct button color values
        'primary': 'primary',
        'secondary': 'secondary',
        'success': 'success',
        'danger': 'danger',
        'warning': 'warning',
    };

    // Get mapped color value (defaults to original if no mapping exists)
    const mappedColor = themeColor ? (colorMapping[themeColor] || themeColor) : null;

    // Theme type and color combinations
    const colorKey = mappedColor || 'default';
    if (config.themeColor && config.themeColor[colorKey] && config.themeColor[colorKey][themeType]) {
        classes.apply(config.themeColor[colorKey][themeType]);
    }

    // Pill styling
    const pillKey = pill ? 'true' : 'false';
    if (config.pill && config.pill[pillKey]) {
        classes.apply(config.pill[pillKey]);
    }

    // Size mapping
    if (size && config.size && config.size[size]) {
        classes.apply(config.size[size]);
    }

    // Chevron styling
    if (chevron && config.chevron) {
        classes.apply(config.chevron);
    }

    // Create button attributes object
    const buttonAttributes = {
        className: classes.get()
    };

    buttonAttributes['data-component'] = 'button';

    // Add type attribute
    if (type) {
        buttonAttributes.type = type;
    }

    // Handle link attributes
    // if (link?.href) {
    //     buttonAttributes.href = link.href;
    //     buttonAttributes.role = 'button';
    //     delete buttonAttributes.type;
    // }

    if (link?.title) {
        buttonAttributes.title = link.title;
    }
    if (link?.target) {
        buttonAttributes.target = link.target;
    }
    if (link?.rel) {
        buttonAttributes.rel = link.rel;
    }
    if (link?.download) {
        buttonAttributes.download = link.download;
    }

    // Add display attribute
    if (display) {
        buttonAttributes['data-display'] = display;
    }

    if (chevron) {
        buttonAttributes['data-chevron'] = true;
    }

    return {
        TagName: link?.href ? 'a' : element || 'button',
        buttonAttributes
    };
}

