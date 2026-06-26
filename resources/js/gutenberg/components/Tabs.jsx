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
    addButton,
    children,
}) {
    const config = window.sleak?.components?.tabs || {};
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
            {(tabList.length > 0 || addButton) && (
                <div
                    role={tabList.length > 0 ? 'tablist' : undefined}
                    aria-label={tabList.length > 0 ? __('Tabs', 'sleak') : undefined}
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
                    {addButton && (
                        <div className="shrink-0 ml-2 flex items-center">
                            {addButton}
                        </div>
                    )}
                </div>
            )}
            <div className="mt-4">
                {children}
            </div>
        </div>
    );
}
