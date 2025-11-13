import ClassFactory from '@utilities/classFactory';
import InlineStyleFactory from '@utilities/inlineStyleFactory';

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
 * Get section element attributes (classes and styles)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Section config
 * @param {Object} commonConfig - Common config
 * @param {Object} blockProps - Block props from useBlockProps
 * @param {Object} imageObject - Image object from media library
 * @param {string} blockId - Unique block ID
 * @return {Object} Section attributes object
 */
export function getSectionAttributes(attributes, config, commonConfig, blockProps, imageObject, blockId) {
    const classes = new ClassFactory();
    const styles = new InlineStyleFactory();

    const {
        themeColor,
        size,
        fullHeight,
        fullHeightRespectHeader,
        verticalAlign,
        justify,
        backgroundImage,
        backgroundPosition,
        backgroundSize,
        backgroundRepeat,
        overlay,
        align,
        dark = false,
        id,
        minHeight,
        minHeightSm,
        minHeightMd,
        minHeightLg,
        minHeightXl
    } = attributes;

    // Base section classes
    if (config.base) {
        classes.apply(config.base);
    }

    // Theme color
    if (themeColor && config.themeColor && config.themeColor[themeColor]) {
        classes.apply(config.themeColor[themeColor]);
    }

    // Size variations (padding)
    if (size && size !== 'none' && config.size && config.size[size]) {
        classes.apply(config.size[size]);
    }

    // Full height
    if (fullHeight) {
        if (fullHeightRespectHeader && config.fullHeight && config.fullHeight.withHeader) {
            classes.apply(config.fullHeight.withHeader);
        } else if (config.fullHeight && config.fullHeight.withoutHeader) {
            classes.apply(config.fullHeight.withoutHeader);
        }
    } else {
        // Min height (only when full height is disabled)
        // Base min height
        if (minHeight !== null && minHeight !== undefined) {
            if (config.minHeight && config.minHeight.base && config.minHeight.base[minHeight] !== undefined) {
                classes.apply(config.minHeight.base[minHeight]);
            }
        }

        // Responsive min height
        if (config.minHeight && config.minHeight.responsive) {
            Object.keys(config.minHeight.responsive).forEach((prop) => {
                const value = attributes[prop];
                const breakpoint = config.minHeight.responsive[prop];
                if (value !== null && value !== undefined) {
                    if (config.minHeight[breakpoint] && config.minHeight[breakpoint][value] !== undefined) {
                        classes.apply(config.minHeight[breakpoint][value]);
                    }
                }
            });
        }
    }

    // Justify content (for flexbox)
    if (justify && commonConfig.justify && commonConfig.justify[justify]) {
        classes.apply(commonConfig.justify[justify]);
    }

    // Align items (vertical alignment for flexbox)
    if (verticalAlign && commonConfig.verticalAlign && commonConfig.verticalAlign[verticalAlign]) {
        classes.apply(commonConfig.verticalAlign[verticalAlign]);
    }

    if (justify || verticalAlign) {
        if (config.flex) {
            classes.apply(config.flex);
        }
    }

    // Overlay
    if (overlay) {
        if (config.overlayBase) {
            classes.apply(config.overlayBase);
        }

        if (config.overlay && config.overlay[overlay]) {
            classes.apply(config.overlay[overlay]);
        }
    }

    // Background image classes
    if (imageObject && backgroundImage && config.backgroundImage) {
        classes.apply(config.backgroundImage);
    }

    if ((imageObject && backgroundImage) || themeColor) {
        if (config.contrastBorder) {
            classes.apply(config.contrastBorder);
        }
    }

    // Content width
    if (align !== undefined && align !== null && config.contentWidth && config.contentWidth[align]) {
        classes.apply(config.contentWidth[align]);
    }

    // Dark mode class
    if (dark && config.dark) {
        classes.apply(config.dark);
    }

    if (blockProps.className) {
        classes.apply(blockProps.className);
    }

    // Background image styles
    if (imageObject && backgroundImage) {
        styles.add('--background-image-light', `url(${imageObject.source_url})`);
        styles.add('background-image', 'var(--background-image-light)');
        
        if (backgroundPosition) {
            styles.add('background-position', backgroundPosition);
        }
        
        if (backgroundSize) {
            styles.add('background-size', backgroundSize);
        }
        
        if (backgroundRepeat) {
            styles.add('background-repeat', backgroundRepeat);
        }
    }

    return {
        className: `${classes.get()}`.trim(),
        style: styles.get(),
        'data-block-id': blockId,
        ...(id && { id })
    };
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
        overlay,
        containerSize,
        verticalSpacing,
        noVerticalSpacing,
        textAlign
    } = attributes;

    // Base container classes
    if (config.containerBase) {
        containerClasses.apply(config.containerBase);
    }

    if (overlay && config.containerOverlay) {
        containerClasses.apply(config.containerOverlay);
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
        } else if (mappedAlign && !commonConfig.textAlign[mappedAlign]) {
            // Fallback for dynamic text-* classes
            containerClasses.apply(`text-${mappedAlign}`);
        }
    }

    return {
        className: containerClasses.get()
    };
}

