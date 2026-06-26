import ClassFactory from '@utilities/classFactory';

function slugify(str) {
    if (!str || typeof str !== 'string') return '';
    return str
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

export function TabItem({
    id,
    label,
    className: extraClassName,
    blockProps = {},
    activeTabId,
    clientId,
    children,
}) {
    const config = window.sleak?.components?.['tab-item'] || {};

    const classes = new ClassFactory();
    const innerClasses = new ClassFactory();

    if (blockProps.className) classes.apply(blockProps.className);
    if (config.base) classes.apply(config.base);
    if (extraClassName) classes.apply(extraClassName);

    if (config.inner) innerClasses.apply(config.inner);

    const className = classes.get();
    const effectiveId = id || slugify(label) || 'tab-item';
    const isActive = !!(activeTabId && (activeTabId === effectiveId || activeTabId === id || activeTabId === clientId));

    return (
        <div
            {...blockProps}
            className={className}
            data-component="tab-item"
            role="tabpanel"
            style={{ display: isActive ? undefined : 'none' }}
        >
            <div className={innerClasses.get()}>
                {children}
            </div>
        </div>
    );
}
