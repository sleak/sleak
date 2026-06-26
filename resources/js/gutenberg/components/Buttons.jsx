import ClassFactory from '@utilities/classFactory';

export function Buttons({
    wrap,
    gap,
    verticalAlign,
    justify,
    className,
    blockProps = {},
    children,
}) {
    const config = window.sleak?.components?.buttons || {};
    const commonConfig = window.sprout?.config?.common || {};

    const classes = new ClassFactory();
    if (blockProps.className) classes.apply(blockProps.className);
    if (config.base) classes.apply(config.base);
    if (wrap && config.wrap) classes.apply(config.wrap);
    if (gap && config.gap?.[gap]) classes.apply(config.gap[gap]);
    if (justify && commonConfig.justify?.[justify]) classes.apply(commonConfig.justify[justify]);
    if (verticalAlign && commonConfig.verticalAlign?.[verticalAlign]) classes.apply(commonConfig.verticalAlign[verticalAlign]);

    return (
        <div {...blockProps} className={classes.get()}>
            {children}
        </div>
    );
}
