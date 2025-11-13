import ClassFactory from '@utilities/classFactory';

/**
 * Get buttons wrapper element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Buttons config
 * @param {Object} commonConfig - Common config
 * @return {Object} Buttons attributes object
 */
export function getButtonsAttributes(attributes, config, commonConfig) {
    const classes = new ClassFactory();

    const {
        wrap,
        gap,
        verticalAlign,
        justify
    } = attributes;

    // Base flex container
    if (config.base) {
        classes.apply(config.base);
    }
    
    if (wrap && config.wrap) {
        classes.apply(config.wrap);
    }
    
    if (gap && config.gap && config.gap[gap]) {
        classes.apply(config.gap[gap]);
    }
    
    // Use commonConfig for justify
    if (justify && commonConfig.justify && commonConfig.justify[justify]) {
        classes.apply(commonConfig.justify[justify]);
    }
    
    // Use commonConfig for verticalAlign
    if (verticalAlign && commonConfig.verticalAlign && commonConfig.verticalAlign[verticalAlign]) {
        classes.apply(commonConfig.verticalAlign[verticalAlign]);
    }

    return {
        className: classes.get()
    };
}

