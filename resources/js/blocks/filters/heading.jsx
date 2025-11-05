/**
 * Modify core heading block
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';

// Function to filter out conflicting size and font weight classes
const filterConflictingClasses = (className) => {
    if (!className) return '';
    
    const classes = className.split(' ');
    const filteredClasses = classes.filter(cls => {
        // Remove WordPress default font size classes
        if (cls.startsWith('has-') && cls.includes('-font-size')) {
            return false;
        }
        
        // Remove Tailwind text size classes
        if (cls.startsWith('text-') && /^text-(xs|sm|base|lg|xl|2xl|3xl|4xl|5xl|6xl)$/.test(cls)) {
            return false;
        }

        // Remove font weight classes that might conflict
        if (cls === 'font-bold' || cls === 'font-semibold') {
            return false;
        }

        return true;
    });
    
    return filteredClasses.join(' ');
};

// Add custom classes to heading block in editor
const withHeadingClasses = createHigherOrderComponent((BlockListBlock) => {
    return (props) => {
        // Only modify heading blocks
        if (props.name !== 'core/heading') {
            return <BlockListBlock {...props} />;
        }

        // Get config from window.sleakConfig
        const config = window.sleakConfig?.heading || {};
        const { levels = {}, sizes = {} } = config;

        const { attributes } = props;
        const { fontSize, level } = attributes;
        
        // Apply size class from config if fontSize is set, otherwise use level-based classes
        let sizeClass = '';
        if (fontSize && sizes[fontSize]) {
            // Use our config size classes
            sizeClass = sizes[fontSize];
        } else if (!fontSize && level && levels[level]) {
            // Use level-based classes when no font size is selected
            sizeClass = levels[level];
        }

        // Filter out conflicting classes and add our classes
        const existingClasses = filterConflictingClasses(props.className);
        const newClassName = sizeClass ? `${sizeClass} ${existingClasses}`.trim() : existingClasses;

        return <BlockListBlock {...props} className={newClassName} />;
    };
}, 'withHeadingClasses');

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
    (props, blockType, attributes) => {
        // Only modify heading blocks
        if (blockType.name !== 'core/heading') {
            return props;
        }

        // Get config from window.sleakConfig
        const config = window.sleakConfig?.heading || {};
        const { levels = {}, sizes = {} } = config;

        const { fontSize, level } = attributes;
        
        // Apply size class from config if fontSize is set, otherwise use level-based classes
        let sizeClass = '';
        if (fontSize && sizes[fontSize]) {
            // Use our config size classes
            sizeClass = sizes[fontSize];
        } else if (!fontSize && level && levels[level]) {
            // Use level-based classes when no font size is selected
            sizeClass = levels[level];
        }

        // Filter out conflicting classes and add our classes
        const existingClasses = filterConflictingClasses(props.className);
        const newClassName = sizeClass ? `${sizeClass} ${existingClasses}`.trim() : existingClasses;

        return {
            ...props,
            className: newClassName
        };
    }
); 