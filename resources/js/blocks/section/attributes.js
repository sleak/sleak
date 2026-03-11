import ClassFactory from '@utilities/classFactory';

/**
 * Map text align values for compatibility
 *
 * @param {string} textAlign
 * @return {string}
 */
function mapTextAlign(textAlign) {
    const mapping = {
        'left': 'start',
        'right': 'end'
    };

    return mapping[textAlign] || textAlign;
}

/**
 * Get section container attributes (classes for inner container div)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Section config
 * @param {Object} commonConfig - Common config
 * @return {Object} Container attributes object
 */
export function getSectionContainerAttributes(attributes, config, commonConfig) {
    const containerClasses = new ClassFactory();

    const {
        dark,
        theme,
        overlay,
        containerSize,
        verticalSpacing,
        noVerticalSpacing,
        noHorizontalPadding,
        textAlign
    } = attributes;

    // Base container classes
    if (config.containerBase) {
        containerClasses.apply(config.containerBase);
    }

    // No horizontal padding
    if (!noHorizontalPadding) {
        containerClasses.apply(config.containerPadding);
    }

    if (overlay && config.containerOverlay) {
        containerClasses.apply(config.containerOverlay);
    }

    // Dark mode class should be applied on the container (not the section root)
    if (dark) {
        containerClasses.apply('alternate');
    }

    if (theme) {
        containerClasses.apply(theme);
    }

    // Size variations (max-width)
    if (containerSize && commonConfig.containerSize && commonConfig.containerSize[containerSize]) {
        containerClasses.apply(commonConfig.containerSize[containerSize]);
    }

    // Vertical spacing with space-nested-y- classes (for Gutenberg editor wrapper divs)
    if (!noVerticalSpacing && verticalSpacing !== null) {
        if (commonConfig.verticalSpacingNested && commonConfig.verticalSpacingNested[verticalSpacing] !== undefined) {
            containerClasses.apply(commonConfig.verticalSpacingNested[verticalSpacing]);
        }
    }

    // Text alignment
    if (textAlign) {
        const mappedAlign = mapTextAlign(textAlign);
        
        if (commonConfig.textAlign && commonConfig.textAlign[mappedAlign]) {
            containerClasses.apply(commonConfig.textAlign[mappedAlign]);
        }
    }

    return {
        className: containerClasses.get()
    };
}


