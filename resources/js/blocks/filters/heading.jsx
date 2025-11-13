/**
 * Modify core heading block
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import ClassFactory from '@utilities/classFactory';

/**
 * Get heading classes based on attributes and config
 * @param {Object} attributes - Block attributes
 * @param {string} existingClassName - Existing className string
 * @returns {string} Combined className string
 */
const getHeadingClasses = (attributes, existingClassName = '') => {
    const { fontSize, level } = attributes;
    
    // Get config from window.componentConfig
    const config = window.componentConfig?.heading || {};
    const { levels = {}, sizes = {} } = config;
    
    // Initialize ClassFactory with existing classes
    const classes = new ClassFactory();
    
    // Add existing classes first
    if (existingClassName) {
        classes.apply(existingClassName);
    }
    
    // Remove conflicting WordPress and Tailwind classes
    // Collect classes to remove first (to avoid modifying array during iteration)
    const classesToRemove = classes.classes.filter(cls => {
        // WordPress default font size classes
        if (cls.startsWith('has-') && cls.includes('-font-size')) {
            return true;
        }
        // Tailwind text size classes
        if (/^text-(xs|sm|base|lg|xl|2xl|3xl|4xl|5xl|6xl)$/.test(cls)) {
            return true;
        }
        // Font weight classes that might conflict
        if (cls === 'font-bold' || cls === 'font-semibold') {
            return true;
        }
        return false;
    });
    
    // Remove conflicting classes
    classesToRemove.forEach(cls => classes.remove(cls));
    
    // Determine size class from config
    // Priority: fontSize > level-based default
    if (fontSize && sizes[fontSize]) {
        classes.apply(sizes[fontSize]);
    } else if (!fontSize && level && levels[level]) {
        classes.apply(levels[level]);
    }
    
    // Always add base heading utilities
    classes.apply('tracking-tight text-balance');
    
    return classes.get();
};

/**
 * Higher-order component to add heading classes in editor
 */
const withHeadingClasses = createHigherOrderComponent((BlockListBlock) => {
    return (props) => {
        // Only modify heading blocks
        if (props.name !== 'core/heading') {
            return <BlockListBlock {...props} />;
        }

        const className = getHeadingClasses(props.attributes, props.className);

        return <BlockListBlock {...props} className={className} />;
    };
}, 'withHeadingClasses');

/**
 * Filter to modify saved content
 */
const withHeadingClassesSave = (props, blockType, attributes) => {
    // Only modify heading blocks
    if (blockType.name !== 'core/heading') {
        return props;
    }

    const className = getHeadingClasses(attributes, props.className);

    return {
        ...props,
        className
    };
};

// Apply editor modifications
addFilter(
    'editor.BlockListBlock',
    'sleak/with-heading-classes',
    withHeadingClasses
);

// Apply saved content modifications
addFilter(
    'blocks.getSaveContent.extraProps',
    'sleak/with-heading-classes-save',
    withHeadingClassesSave
); 