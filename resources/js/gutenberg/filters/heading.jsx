/**
 * Apply Parity heading schema classes to core/heading.
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';

/**
 * Strip WordPress font-size utilities that conflict with theme heading sizes.
 *
 * @param {string} className
 * @returns {string}
 */
const stripConflictingClasses = (className = '') => {
    return className
        .split(/\s+/)
        .filter(Boolean)
        .filter((cls) => {
            if (cls.startsWith('has-') && cls.includes('-font-size')) {
                return false;
            }

            if (/^text-(xs|sm|base|lg|xl|2xl|3xl|4xl|5xl|6xl|7xl|8xl|9xl)$/.test(cls)) {
                return false;
            }

            return true;
        })
        .join(' ');
};

/**
 * Resolve heading classes from the Parity heading schema.
 *
 * @param {Object} attributes
 * @param {string} existingClassName
 * @returns {string}
 */
const getHeadingClasses = (attributes, existingClassName = '') => {
    const { fontSize, level } = attributes;
    const cleaned = stripConflictingClasses(existingClassName);
    const SchemaRenderer = window.parity?.SchemaRenderer;
    const schema = window.parity?.config?.heading;

    if (!SchemaRenderer || !schema?.schemaVersion) {
        return cleaned;
    }

    const renderer = new SchemaRenderer('heading', {
        level: Math.max(1, Math.min(6, Number(level) || 2)),
        size: fontSize || false,
        className: cleaned || undefined,
    });

    return renderer.renderComponentAttributes().className || cleaned;
};

const withHeadingClasses = createHigherOrderComponent((BlockListBlock) => {
    return (props) => {
        if (props.name !== 'core/heading') {
            return <BlockListBlock {...props} />;
        }

        const className = getHeadingClasses(props.attributes, props.className);

        return <BlockListBlock {...props} className={className} />;
    };
}, 'withHeadingClasses');

const withHeadingClassesSave = (props, blockType, attributes) => {
    if (blockType.name !== 'core/heading') {
        return props;
    }

    const className = getHeadingClasses(attributes, props.className);

    return {
        ...props,
        className,
    };
};

addFilter(
    'editor.BlockListBlock',
    'sleak/with-heading-classes',
    withHeadingClasses
);

addFilter(
    'blocks.getSaveContent.extraProps',
    'sleak/with-heading-classes-save',
    withHeadingClassesSave
);
