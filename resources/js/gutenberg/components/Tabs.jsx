import { __ } from '@wordpress/i18n';
import ClassFactory from '@utilities/classFactory';

export function Tabs({
    themeColor,
    className,
    blockProps = {},
    tabList = [],
    activeTabId,
    onTabClick,
    renderTabLabel,
    children,
}) {
    const config = window.componentConfig?.tabs || {};
    const effectiveThemeColor = themeColor || 'primary';

    const wrapperCf = new ClassFactory();
    const tablistCf = new ClassFactory();
    const activeCf = new ClassFactory();
    const inactiveCf = new ClassFactory();

    if (blockProps.className) wrapperCf.apply(blockProps.className);
    if (className) wrapperCf.apply(className);

    if (config.base) tablistCf.apply(config.base);

    if (config.active?.base) activeCf.apply(config.active.base);
    if (effectiveThemeColor && config.themeColors?.[effectiveThemeColor]) {
        activeCf.apply(config.themeColors[effectiveThemeColor]);
    } else if (config.active?.default) {
        activeCf.apply(config.active.default);
    }

    if (config.inactive?.base) inactiveCf.apply(config.inactive.base);

    const tablistClasses = tablistCf.get();
    const activeClasses = activeCf.get();
    const inactiveClasses = inactiveCf.get();

    return (
        <div {...blockProps} className={wrapperCf.get()} data-component="tabs">
            {tabList.length > 0 && (
                <div
                    role="tablist"
                    aria-label={__('Tabs', 'sleak')}
                    className={tablistClasses}
                >
                    {tabList.map((tab) => {
                        const tabSlug = String(tab.id).replace(/\s+/g, '-').toLowerCase();
                        const tabButtonId = `tab-${tabSlug}`;
                        const isActive = tab.id === activeTabId;
                        return (
                            <button
                                key={tab.id}
                                type="button"
                                id={tabButtonId}
                                role="tab"
                                aria-selected={isActive ? 'true' : 'false'}
                                aria-controls={`tab-panel-${tabSlug}`}
                                tabIndex={isActive ? 0 : -1}
                                className={isActive ? activeClasses : inactiveClasses}
                                onClick={() => onTabClick?.(tab.id)}
                                onFocus={() => onTabClick?.(tab.id)}
                            >
                                {renderTabLabel
                                    ? renderTabLabel(tab)
                                    : <span>{tab.label}</span>
                                }
                            </button>
                        );
                    })}
                </div>
            )}
            <div className="mt-4">
                {children}
            </div>
        </div>
    );
}
