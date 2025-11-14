import ClassFactory from '@utilities/classFactory';

/**
 * Get grid column element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Grid column config
 * @param {Object} commonConfig - Common config
 * @param {Object} blockProps - Block props from useBlockProps
 * @return {Object} Grid column attributes object
 */
export function getGridColumnAttributes(attributes, config, commonConfig, blockProps) {
    const classes = new ClassFactory();

    const {
        size,
        sizeSm,
        sizeMd,
        sizeLg,
        sizeXl,
        start,
        startSm,
        startMd,
        startLg,
        startXl,
        order,
        orderSm,
        orderMd,
        orderLg,
        orderXl,
        verticalSpacing,
        noVerticalSpacing,
        verticalAlign,
        justify,
        textAlign
    } = attributes;

    // Size
    if (size !== null && size !== undefined) {
        if (config.size && config.size.base && config.size.base[size] !== undefined) {
            classes.apply(config.size.base[size]);
        }
    }

    // Responsive sizes
    if (config.size && config.size.responsive) {
        Object.keys(config.size.responsive).forEach((prop) => {
            const value = attributes[prop];
            const breakpoint = config.size.responsive[prop];
            if (value !== null && value !== undefined) {
                if (config.size[breakpoint] && config.size[breakpoint][value] !== undefined) {
                    classes.apply(config.size[breakpoint][value]);
                }
            }
        });
    }

    // Start
    if (start !== null && start !== undefined) {
        if (config.start && config.start.base && config.start.base[start] !== undefined) {
            classes.apply(config.start.base[start]);
        }
    }

    // Responsive starts
    if (config.start && config.start.responsive) {
        Object.keys(config.start.responsive).forEach((prop) => {
            const value = attributes[prop];
            const breakpoint = config.start.responsive[prop];
            if (value !== null && value !== undefined) {
                if (config.start[breakpoint] && config.start[breakpoint][value] !== undefined) {
                    classes.apply(config.start[breakpoint][value]);
                }
            }
        });
    }

    // Order
    if (order && config.order && config.order.base && config.order.base[order] !== undefined) {
        classes.apply(config.order.base[order]);
    }

    // Responsive orders
    if (config.order && config.order.responsive) {
        Object.keys(config.order.responsive).forEach((prop) => {
            const value = attributes[prop];
            const breakpoint = config.order.responsive[prop];
            if (value && config.order[breakpoint] && config.order[breakpoint][value] !== undefined) {
                classes.apply(config.order[breakpoint][value]);
            }
        });
    }

    // Vertical spacing with space-nested-y- classes (for Gutenberg editor wrapper divs)
    if (!noVerticalSpacing && verticalSpacing !== null && verticalSpacing !== undefined) {
        if (commonConfig.verticalSpacingNested && commonConfig.verticalSpacingNested[verticalSpacing] !== undefined) {
            classes.apply(commonConfig.verticalSpacingNested[verticalSpacing]);
        }
    }

    // Align
    if (verticalAlign && commonConfig.align && commonConfig.align[verticalAlign]) {
        classes.apply(commonConfig.justify[verticalAlign]);
    }

    // Justify
    if (justify && commonConfig.justify && commonConfig.justify[justify]) {
        classes.apply(commonConfig.verticalAlign[justify]);
    }

    if (verticalAlign || justify) {
        classes.apply('flex flex-col');
    }

    // Text align
    if (textAlign && commonConfig.textAlign && commonConfig.textAlign[textAlign]) {
        classes.apply(commonConfig.textAlign[textAlign]);
    }

    // Add block className if present
    if (blockProps.className) {
        classes.apply(blockProps.className);
    }

    return {
        className: classes.get()
    };
}

