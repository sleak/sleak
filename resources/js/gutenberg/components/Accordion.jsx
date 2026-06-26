import ClassFactory from '@utilities/classFactory';

export function Accordion({ single, faq = false, className, blockProps = {}, accordionId, children }) {
    const config = window.sleak?.components?.accordion || {};

    const classes = new ClassFactory();
    if (blockProps.className) classes.apply(blockProps.className);
    if (config.base) classes.apply(config.base);
    if (className) classes.apply(className);

    const alpineProps = {
        'x-data': `accordion({ single: ${single ? 'true' : 'false'} })`,
        'x-init': `init('${accordionId}')`,
    };

    const schemaProps = faq ? {
        itemScope: true,
        itemType: 'https://schema.org/FAQPage',
    } : {};

    return (
        <div
            {...blockProps}
            {...alpineProps}
            {...schemaProps}
            className={classes.get()}
            data-accordion-id={accordionId}
            data-single={single ? 'true' : 'false'}
            data-component="accordion"
        >
            {children}
        </div>
    );
}
