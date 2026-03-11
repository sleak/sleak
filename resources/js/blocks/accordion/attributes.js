import ClassFactory from '@utilities/classFactory';

/**
 * Get accordion wrapper element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Accordion config
 * @return {Object} Accordion attributes object
 */
export function getAccordionAttributes(attributes, config) {
    const classes = new ClassFactory();

    const {
        className
    } = attributes;

    // Base accordion classes
    if (config.base) {
        classes.apply(config.base);
    }

    // Add custom class if provided
    if (className) {
        classes.apply(className);
    }

    return {
        className: classes.get()
    };
}

