/**
 * Shared Icon Picker for Gutenberg block toolbars
 * Used by Icon block, Button block, and other blocks that need icon selection.
 */
import {
    ToolbarButton,
    Popover,
    TabPanel,
    TextControl,
} from '@wordpress/components';
import { useState, useRef, useEffect, useCallback } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { Icon, getIconsByGroup, getIcon } from '@gutenberg/utilities/icons.jsx';

const ICONS_PER_PAGE = 50;

function filterIconsBySearch(icons, searchQuery) {
    if (!searchQuery || !searchQuery.trim()) return icons;
    const q = searchQuery.trim().toLowerCase();
    return icons.filter(
        (icon) =>
            (icon.name && icon.name.toLowerCase().includes(q)) ||
            (icon.label && icon.label.toLowerCase().includes(q))
    );
}

/**
 * Icon picker grid content for a single tab - handles lazy loading and SVG fetching.
 */
function IconPickerTabContent({
    currentGroup,
    value,
    onChange,
    onClose,
    iconSvgs,
    setIconSvgs,
    loadedIconsCount,
    setLoadedIconsCount,
    isLoadingMore,
    setIsLoadingMore,
    searchQuery = '',
}) {
    const scrollContainerRef = useRef(null);
    const allIcons = currentGroup?.icons || [];
    const filteredIcons = filterIconsBySearch(allIcons, searchQuery);
    const groupId = currentGroup?.id || '';

    const loadedCount = loadedIconsCount[groupId] ?? ICONS_PER_PAGE;
    const visibleIcons = filteredIcons.slice(0, loadedCount);
    const hasMore = filteredIcons.length > loadedCount;
    const isLoading = isLoadingMore[groupId] || false;

    const loadMore = useCallback(() => {
        if (isLoading || !hasMore) return;

        setIsLoadingMore((prev) => ({ ...prev, [groupId]: true }));

        const nextCount = Math.min(
            loadedCount + ICONS_PER_PAGE,
            filteredIcons.length
        );

        const iconsToLoad = filteredIcons
            .slice(loadedCount, nextCount)
            .filter((icon) => !icon.svg && !iconSvgs[icon.name]);

        if (iconsToLoad.length > 0 && window.componentConfig?.iconAjaxUrl) {
            const formData = new FormData();
            formData.append('action', 'get_icons_svg');
            formData.append('nonce', window.componentConfig.iconAjaxNonce);
            iconsToLoad.forEach((icon) => {
                formData.append('identifiers[]', icon.name);
            });

            fetch(window.componentConfig.iconAjaxUrl, {
                method: 'POST',
                body: formData,
            })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success && data.data?.svgs) {
                        setIconSvgs((prev) => ({ ...prev, ...data.data.svgs }));
                        if (window.componentConfig?.icons) {
                            window.componentConfig.icons.forEach(
                                (configIcon) => {
                                    if (data.data.svgs[configIcon.name]) {
                                        configIcon.svg =
                                            data.data.svgs[configIcon.name];
                                    }
                                }
                            );
                        }
                        iconsToLoad.forEach((icon) => {
                            if (data.data.svgs[icon.name]) {
                                icon.svg = data.data.svgs[icon.name];
                            }
                        });
                    }
                    setIsLoadingMore((prev) => ({ ...prev, [groupId]: false }));
                    setLoadedIconsCount((prev) => ({
                        ...prev,
                        [groupId]: nextCount,
                    }));
                })
                .catch(() => {
                    setIsLoadingMore((prev) => ({ ...prev, [groupId]: false }));
                    setLoadedIconsCount((prev) => ({
                        ...prev,
                        [groupId]: nextCount,
                    }));
                });
        } else {
            setIsLoadingMore((prev) => ({ ...prev, [groupId]: false }));
            setLoadedIconsCount((prev) => ({
                ...prev,
                [groupId]: nextCount,
            }));
        }
    }, [
        groupId,
        isLoading,
        hasMore,
        loadedCount,
        filteredIcons,
        iconSvgs,
        setIsLoadingMore,
        setLoadedIconsCount,
        setIconSvgs,
    ]);

    useEffect(() => {
        const iconsNeedingSvg = visibleIcons.filter(
            (icon) => !icon.svg && !iconSvgs[icon.name]
        );

        if (
            iconsNeedingSvg.length > 0 &&
            window.componentConfig?.iconAjaxUrl
        ) {
            const formData = new FormData();
            formData.append('action', 'get_icons_svg');
            formData.append('nonce', window.componentConfig.iconAjaxNonce);
            iconsNeedingSvg.forEach((icon) => {
                formData.append('identifiers[]', icon.name);
            });

            fetch(window.componentConfig.iconAjaxUrl, {
                method: 'POST',
                body: formData,
            })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success && data.data?.svgs) {
                        setIconSvgs((prev) => ({
                            ...prev,
                            ...data.data.svgs,
                        }));
                        if (window.componentConfig?.icons) {
                            window.componentConfig.icons.forEach(
                                (configIcon) => {
                                    if (data.data.svgs[configIcon.name]) {
                                        configIcon.svg =
                                            data.data.svgs[configIcon.name];
                                    }
                                }
                            );
                        }
                        iconsNeedingSvg.forEach((icon) => {
                            if (data.data.svgs[icon.name]) {
                                icon.svg = data.data.svgs[icon.name];
                            }
                        });
                    }
                })
                .catch(() => {});
        }
    }, [groupId, visibleIcons.length]);

    useEffect(() => {
        const container = scrollContainerRef.current;
        if (!container || !hasMore || isLoading) return;

        const handleScroll = () => {
            const { scrollTop, scrollHeight, clientHeight } = container;
            if (scrollHeight - scrollTop - clientHeight < 200) {
                loadMore();
            }
        };

        container.addEventListener('scroll', handleScroll);
        return () => container.removeEventListener('scroll', handleScroll);
    }, [groupId, hasMore, isLoading, loadMore]);

    const handleSelect = (icon) => {
        onChange(icon.name);
        onClose();
    };

    return (
        <div
            style={{
                display: 'flex',
                flexDirection: 'column',
                maxHeight: '400px',
            }}
        >
            <div
                ref={scrollContainerRef}
                style={{
                    display: 'grid',
                    gridTemplateColumns:
                        'repeat(auto-fill, minmax(120px, 1fr))',
                    gridAutoRows: 'minmax(90px, auto)',
                    gap: '8px',
                    overflowY: 'auto',
                    paddingTop: '16px',
                    flex: 1,
                }}
            >
                {visibleIcons.length === 0 ? (
                    <div
                        style={{
                            gridColumn: '1 / -1',
                            padding: '20px',
                            textAlign: 'center',
                            color: '#666',
                        }}
                    >
                        {__('No icons match your search', 'sleak')}
                    </div>
                ) : (
                    visibleIcons.map((icon) => (
                        <button
                            key={icon.name}
                            onClick={() => handleSelect(icon)}
                            style={{
                                display: 'flex',
                                flexDirection: 'column',
                                alignItems: 'center',
                                justifyContent: 'center',
                                padding: '8px',
                                height: '100%',
                                minHeight: '90px',
                                background:
                                    value === icon.name ? '#007cba' : '#fff',
                                color:
                                    value === icon.name ? '#fff' : '#000',
                                border:
                                    value === icon.name
                                        ? '2px solid #007cba'
                                        : '1px solid #ddd',
                                borderRadius: '4px',
                                cursor: 'pointer',
                                transition: 'all 0.2s ease',
                            }}
                            onMouseEnter={(e) => {
                                if (value !== icon.name) {
                                    e.currentTarget.style.background =
                                        '#f0f0f0';
                                    e.currentTarget.style.borderColor =
                                        '#007cba';
                                }
                            }}
                            onMouseLeave={(e) => {
                                if (value !== icon.name) {
                                    e.currentTarget.style.background = '#fff';
                                    e.currentTarget.style.borderColor = '#ddd';
                                }
                            }}
                            aria-label={icon.label || icon.name}
                        >
                            <div
                                style={{
                                    width: '32px',
                                    height: '32px',
                                    marginBottom: '6px',
                                    display: 'flex',
                                    alignItems: 'center',
                                    justifyContent: 'center',
                                    flexShrink: 0,
                                    color:
                                        value === icon.name
                                            ? '#fff'
                                            : 'currentColor',
                                }}
                            >
                                {icon.svg ||
                                iconSvgs[icon.name] ||
                                window.componentConfig?.icons?.find(
                                    (i) => i.name === icon.name
                                )?.svg ? (
                                    <Icon
                                        name={icon.name}
                                        className="w-8 h-8"
                                    />
                                ) : (
                                    <div
                                        style={{
                                            width: '24px',
                                            height: '24px',
                                            border: '2px solid currentColor',
                                            borderTopColor: 'transparent',
                                            borderRadius: '50%',
                                            animation:
                                                'spin 0.6s linear infinite',
                                        }}
                                    />
                                )}
                            </div>
                            <span
                                style={{
                                    fontSize: '11px',
                                    textAlign: 'center',
                                    lineHeight: '1.3',
                                    wordBreak: 'break-word',
                                    fontWeight: '500',
                                    color:
                                        value === icon.name ? '#fff' : '#555',
                                }}
                            >
                                {icon.label || icon.name.replace(/-/g, ' ')}
                            </span>
                        </button>
                    ))
                )}
            </div>
        </div>
    );
}

/**
 * Toolbar button that opens the icon picker popover.
 * Use in BlockControls > ToolbarGroup.
 *
 * @param {Object} props
 * @param {string|null} props.value - Current selected icon name
 * @param {Function} props.onChange - Called with (iconName) when icon selected
 * @param {boolean} [props.allowClear=false] - Show clear/remove option when icon selected
 */
export function IconPickerToolbarButton({
    value,
    onChange,
    allowClear = false,
}) {
    const [isOpen, setIsOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState('');
    const [loadedIconsCount, setLoadedIconsCount] = useState({});
    const [isLoadingMore, setIsLoadingMore] = useState({});
    const [iconSvgs, setIconSvgs] = useState({});
    const [selectedIconSvg, setSelectedIconSvg] = useState(null);
    const buttonRef = useRef(null);

    const iconGroups = getIconsByGroup();
    const selectedIconData = value ? getIcon(value) : null;

    // Initialize loaded count for each group when popover opens (avoids setState during render)
    useEffect(() => {
        if (isOpen && iconGroups.length > 0) {
            setLoadedIconsCount((prev) => {
                let changed = false;
                const next = { ...prev };
                iconGroups.forEach((g) => {
                    if (next[g.id] === undefined) {
                        next[g.id] = ICONS_PER_PAGE;
                        changed = true;
                    }
                });
                return changed ? next : prev;
            });
        }
    }, [isOpen]);

    useEffect(() => {
        if (
            selectedIconData &&
            !selectedIconData.svg &&
            window.componentConfig?.iconAjaxUrl
        ) {
            const formData = new FormData();
            formData.append('action', 'get_icon_svg');
            formData.append('nonce', window.componentConfig.iconAjaxNonce);
            formData.append('identifier', selectedIconData.name);

            fetch(window.componentConfig.iconAjaxUrl, {
                method: 'POST',
                body: formData,
            })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success && data.data?.svg) {
                        setSelectedIconSvg(data.data.svg);
                        if (window.componentConfig?.icons) {
                            const configIcon =
                                window.componentConfig.icons.find(
                                    (i) => i.name === selectedIconData.name
                                );
                            if (configIcon) {
                                configIcon.svg = data.data.svg;
                            }
                        }
                    }
                })
                .catch(() => {});
        } else if (selectedIconData?.svg) {
            setSelectedIconSvg(selectedIconData.svg);
        } else {
            setSelectedIconSvg(null);
        }
    }, [value, selectedIconData]);

    const selectedIcon =
        selectedIconData &&
        (selectedIconData.svg || selectedIconSvg)
            ? selectedIconData
            : null;

    const getButtonText = () => {
        if (selectedIcon) {
            return selectedIcon.label || selectedIcon.name;
        }
        return __('Select Icon', 'sleak');
    };

    const handleChange = (iconName) => {
        onChange(iconName || null);
    };

    const handleClose = () => {
        setIsOpen(false);
        setSearchQuery('');
    };

    return (
        <>
            <ToolbarButton
                ref={buttonRef}
                onClick={() => setIsOpen(!isOpen)}
                aria-expanded={isOpen}
                aria-haspopup="true"
            >
                {selectedIcon && (
                    <span
                        style={{
                            display: 'inline-flex',
                            alignItems: 'center',
                            gap: '4px',
                            marginRight: '4px',
                        }}
                    >
                        <Icon
                            name={selectedIcon.name}
                            className="w-4 h-4"
                        />
                    </span>
                )}
                {getButtonText()}
            </ToolbarButton>

            {isOpen && (
                <Popover
                    anchorRef={buttonRef.current}
                    position="bottom center"
                    offset={5}
                    onClose={handleClose}
                >
                    <div
                        style={{
                            padding: '16px',
                            minWidth: '500px',
                            maxWidth: '600px',
                            maxHeight: '500px',
                            display: 'flex',
                            flexDirection: 'column',
                        }}
                    >
                        <div
                            style={{
                                display: 'flex',
                                flexDirection: 'column',
                                gap: '12px',
                                marginBottom: '16px',
                            }}
                        >
                            <div
                                style={{
                                    display: 'flex',
                                    justifyContent: 'space-between',
                                    alignItems: 'center',
                                }}
                            >
                                <h3
                                    style={{
                                        margin: 0,
                                        fontSize: '14px',
                                        fontWeight: '600',
                                    }}
                                >
                                    {__('Select Icon', 'sleak')}
                                </h3>
                                {allowClear && selectedIcon && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            handleChange(null);
                                            handleClose();
                                        }}
                                        className="components-button is-secondary"
                                        style={{
                                            margin: 0,
                                            padding: '4px 8px',
                                            fontSize: '12px',
                                        }}
                                    >
                                        {__('Remove Icon', 'sleak')}
                                    </button>
                                )}
                            </div>
                            <TextControl
                                placeholder={__(
                                    'Search icons...',
                                    'sleak'
                                )}
                                value={searchQuery}
                                onChange={setSearchQuery}
                                style={{ marginBottom: 0 }}
                            />
                        </div>

                        {iconGroups.length > 0 ? (
                            <TabPanel
                                className="icon-picker-tabs"
                                tabs={iconGroups.map((group) => ({
                                    name: group.id,
                                    title: group.label,
                                }))}
                                initialTabName={iconGroups[0]?.id}
                            >
                                {(tab) => {
                                    const currentGroup = iconGroups.find(
                                        (g) => g.id === tab.name
                                    );
                                    return (
                                        <IconPickerTabContent
                                            key={tab.name}
                                            currentGroup={currentGroup}
                                            value={value}
                                            onChange={handleChange}
                                            onClose={handleClose}
                                            iconSvgs={iconSvgs}
                                            setIconSvgs={setIconSvgs}
                                            loadedIconsCount={loadedIconsCount}
                                            setLoadedIconsCount={
                                                setLoadedIconsCount
                                            }
                                            isLoadingMore={isLoadingMore}
                                            setIsLoadingMore={
                                                setIsLoadingMore
                                            }
                                            searchQuery={searchQuery}
                                        />
                                    );
                                }}
                            </TabPanel>
                        ) : (
                            <div
                                style={{
                                    padding: '20px',
                                    textAlign: 'center',
                                    color: '#666',
                                }}
                            >
                                {__('No icons available', 'sleak')}
                            </div>
                        )}
                    </div>
                </Popover>
            )}
        </>
    );
}
