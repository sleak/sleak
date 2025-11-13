import ClassFactory from '@utilities/classFactory';

/**
 * Get alert element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Alert config
 * @param {Object} commonConfig - Common config
 * @return {Object} Alert attributes object
 */
export function getAlertAttributes(attributes, config, commonConfig) {
    const classes = new ClassFactory();

    const {
        themeColor = 'info',
        className
    } = attributes;

    // Base alert classes
    if (config.base) {
        classes.apply(config.base);
    }

    // Vertical spacing for nested content (blocks)
    if (config.verticalSpacingNested) {
        classes.apply(config.verticalSpacingNested);
    }

    // Type-based styling (themeColor maps to type in Laravel component)
    if (themeColor && config.themeColor && config.themeColor[themeColor]) {
        classes.apply(config.themeColor[themeColor]);
    }

    // Add custom class if provided
    if (className) {
        classes.apply(className);
    }

    // Create alert attributes object
    const alertAttributes = {
        className: classes.get(),
        role: 'alert'
    };

    return {
        alertAttributes
    };
}

