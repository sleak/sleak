import { Icon } from '@gutenberg/utilities/icons.jsx';
import ClassFactory from '@utilities/classFactory';

export function AccordionItem({
    title,
    open,
    boxed,
    faq = false,
    className: extraClassName,
    blockProps = {},
    renderTitle,
    panelId,
    triggerId,
    children,
}) {
    const config = window.sleak?.components?.['accordion-item'] || {};
    const boxedValue = boxed ? 'true' : 'false';

    const classes = new ClassFactory();
    const triggerCf = new ClassFactory();
    const triggerActiveCf = new ClassFactory();
    const iconCf = new ClassFactory();
    const contentCf = new ClassFactory();
    const contentInnerCf = new ClassFactory();

    if (blockProps.className) classes.apply(blockProps.className);
    if (config.base) classes.apply(config.base);
    if (boxed !== undefined && config.boxed?.[boxedValue]) classes.apply(config.boxed[boxedValue]);
    if (extraClassName) classes.apply(extraClassName);

    if (config.trigger?.base) triggerCf.apply(config.trigger.base);
    if (config.trigger?.boxed?.[boxedValue]) triggerCf.apply(config.trigger.boxed[boxedValue]);

    if (config.triggerActive?.base) triggerActiveCf.apply(config.triggerActive.base);
    if (config.triggerActive?.boxed?.[boxedValue]) triggerActiveCf.apply(config.triggerActive.boxed[boxedValue]);

    if (config.icon) iconCf.apply(config.icon);

    if (config.content?.base) contentCf.apply(config.content.base);
    if (config.content?.boxed?.[boxedValue]) contentCf.apply(config.content.boxed[boxedValue]);

    if (config.contentInner?.base) contentInnerCf.apply(config.contentInner.base);
    if (config.contentInner?.boxed?.[boxedValue]) contentInnerCf.apply(config.contentInner.boxed[boxedValue]);

    const className = classes.get();
    const triggerClasses = triggerCf.get();
    const triggerActiveClasses = triggerActiveCf.get();
    const iconClasses = iconCf.get();
    const contentClasses = contentCf.get();
    const contentInnerClasses = contentInnerCf.get();

    const schemaProps = faq ? {
        itemProp: 'mainEntity',
        itemScope: true,
        itemType: 'https://schema.org/Question',
    } : {};

    return (
        <div
            {...blockProps}
            {...schemaProps}
            className={className}
            data-accordion-item
            data-component="accordion-item"
            {...{
                'x-data': 'accordion({ single: false })',
                'x-init': `registerItem('${panelId}', ${open ? 'true' : 'false'})`,
            }}
        >
            <button
                type="button"
                id={triggerId}
                className={`${triggerClasses} ${open ? triggerActiveClasses : ''}`}
                aria-controls={panelId}
                {...{
                    'x-on:click': `toggle('${panelId}')`,
                    'x-bind:aria-expanded': `isOpen('${panelId}') ? 'true' : 'false'`,
                    'x-bind:class': `{ '${triggerActiveClasses}': isOpen('${panelId}') }`,
                }}
            >
                <span className="flex-1 text-left" {...(faq && { itemProp: 'name' })}>
                    {renderTitle ? renderTitle() : <span>{title}</span>}
                </span>

                <Icon
                    name="heroicon-o-chevron-down"
                    className={`${iconClasses} ${open ? 'rotate-180' : ''}`}
                    {...{
                        'x-bind:class': `{ 'rotate-180': isOpen('${panelId}') }`,
                    }}
                    aria-hidden="true"
                />
            </button>

            <div
                id={panelId}
                role="region"
                aria-labelledby={triggerId}
                {...(faq && {
                    itemProp: 'acceptedAnswer',
                    itemScope: true,
                    itemType: 'https://schema.org/Answer',
                })}
                className={contentClasses}
                style={{ display: open ? 'block' : 'none' }}
                {...{
                    'x-cloak': 'true',
                    'x-show': `isOpen('${panelId}')`,
                    'x-collapse': 'true',
                }}
            >
                <div className={contentInnerClasses} {...(faq && { itemProp: 'text' })}>
                    {children}
                </div>
            </div>
        </div>
    );
}
