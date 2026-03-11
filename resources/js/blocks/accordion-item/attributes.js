import ClassFactory from '@utilities/classFactory';

/**
 * Get accordion item element attributes (classes)
 *
 * @param {Object} attributes - Block attributes
 * @param {Object} config - Accordion item config
 * @return {Object} Accordion item attributes object with all class sets
 */
export function getAccordionItemAttributes(attributes, config) {
    const classes = new ClassFactory();
    const triggerClasses = new ClassFactory();
    const triggerActiveClasses = new ClassFactory();
    const iconClasses = new ClassFactory();
    const contentClasses = new ClassFactory();
    const contentInnerClasses = new ClassFactory();

    const {
        boxed = true, // Default to true if not set
        className
    } = attributes;

    const boxedValue = boxed ? 'true' : 'false';

    // Base accordion item classes
    if (config.base) {
        classes.apply(config.base);
    }

    // Boxed variant
    if (boxed !== undefined && config.boxed && config.boxed[boxedValue]) {
        classes.apply(config.boxed[boxedValue]);
    }

    // Add custom class if provided
    if (className) {
        classes.apply(className);
    }

    // Trigger classes
    if (config.trigger) {
        if (config.trigger.base) {
            triggerClasses.apply(config.trigger.base);
        }
        if (config.trigger.boxed && config.trigger.boxed[boxedValue]) {
            triggerClasses.apply(config.trigger.boxed[boxedValue]);
        }
    }

    // Trigger active classes
    if (config.triggerActive) {
        if (config.triggerActive.base) {
            triggerActiveClasses.apply(config.triggerActive.base);
        }
        if (config.triggerActive.boxed && config.triggerActive.boxed[boxedValue]) {
            triggerActiveClasses.apply(config.triggerActive.boxed[boxedValue]);
        }
    }

    // Icon classes
    if (config.icon) {
        iconClasses.apply(config.icon);
    }

    // Content classes
    if (config.content) {
        if (config.content.base) {
            contentClasses.apply(config.content.base);
        }
        if (config.content.boxed && config.content.boxed[boxedValue]) {
            contentClasses.apply(config.content.boxed[boxedValue]);
        }
    }

    // Content inner classes
    if (config.contentInner) {
        if (config.contentInner.base) {
            contentInnerClasses.apply(config.contentInner.base);
        }
        if (config.contentInner.boxed && config.contentInner.boxed[boxedValue]) {
            contentInnerClasses.apply(config.contentInner.boxed[boxedValue]);
        }
    }

    return {
        className: classes.get(),
        triggerClasses: triggerClasses.get(),
        triggerActiveClasses: triggerActiveClasses.get(),
        iconClasses: iconClasses.get(),
        contentClasses: contentClasses.get(),
        contentInnerClasses: contentInnerClasses.get(),
    };
}
