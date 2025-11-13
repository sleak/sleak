import ClassFactory from '@utilities/classFactory';

/**
 * Get grid element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Grid config
 * @param {Object} commonConfig - Common config
 * @param {Object} blockProps - Block props from useBlockProps
 * @return {Object} Grid attributes object
 */
export function getGridAttributes(attributes, config, commonConfig, blockProps) {
    const classes = new ClassFactory();

    const {
        gap,
        gapSm,
        gapMd,
        gapLg,
        gapXl,
        verticalAlign
    } = attributes;

    // Base grid class
    classes.apply('grid');

    // Column count (default to 12 if not specified)
    if (config.cols && config.cols.base && config.cols.base[12]) {
        classes.apply(config.cols.base[12]);
    }

    // Base gap
    if (gap !== false && gap !== null && gap !== undefined) {
        if (config.gap && config.gap.base && config.gap.base[gap] !== undefined) {
            classes.apply(config.gap.base[gap]);
        }
    }

    // Loop through responsive gaps
    if (config.gap && config.gap.responsive) {
        Object.keys(config.gap.responsive).forEach((prop) => {
            const value = attributes[prop];
            const breakpoint = config.gap.responsive[prop];
            if (value !== false && value !== null && value !== undefined) {
                if (config.gap[breakpoint] && config.gap[breakpoint][value] !== undefined) {
                    classes.apply(config.gap[breakpoint][value]);
                }
            }
        });
    }

    // Align classes
    if (verticalAlign && commonConfig.align && commonConfig.align[verticalAlign]) {
        classes.apply(commonConfig.align[verticalAlign]);
    }

    // Add block className if present
    if (blockProps.className) {
        classes.apply(blockProps.className);
    }

    return {
        className: classes.get()
    };
}

