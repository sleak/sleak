/**
 * Modify core image block
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import ClassFactory from '@utilities/classFactory';

/**
 * Get image classes based on attributes and existing classes
 * @param {Object} attributes - Block attributes
 * @param {string} existingClassName - Existing className string
 * @returns {string} Combined className string
 */
const getImageClasses = (attributes, existingClassName = '') => {
    // Initialize ClassFactory with existing classes
    const classes = new ClassFactory();
    
    // Add existing classes first
    if (existingClassName) {
        classes.apply(existingClassName);
    }
    
    // Add rounded-xl class if not already present
    if (!classes.classes.includes('rounded-xl')) {
        classes.apply('rounded-xl overflow-hidden');
    }
    
    return classes.get();
};

/**
 * Higher-order component to add image classes in editor
 */
const withImageClasses = createHigherOrderComponent((BlockListBlock) => {
    return (props) => {
        // Only modify image blocks
        if (props.name !== 'core/image') {
            return <BlockListBlock {...props} />;
        }

        const className = getImageClasses(props.attributes, props.className);

        return <BlockListBlock {...props} className={className} />;
    };
}, 'withImageClasses');

/**
 * Filter to modify saved content
 */
const withImageClassesSave = (props, blockType, attributes) => {
    // Only modify image blocks
    if (blockType.name !== 'core/image') {
        return props;
    }

    const className = getImageClasses(attributes, props.className);

    return {
        ...props,
        className
    };
};

// Apply editor modifications
addFilter(
    'editor.BlockListBlock',
    'sleak/with-image-classes',
    withImageClasses
);

// Apply saved content modifications
addFilter(
    'blocks.getSaveContent.extraProps',
    'sleak/with-image-classes-save',
    withImageClassesSave
);

