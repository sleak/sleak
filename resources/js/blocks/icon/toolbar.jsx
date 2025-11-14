import { ToolbarGroup, ToolbarButton, Popover, TabPanel } from '@wordpress/components';
import { BlockControls, __experimentalLinkControl as LinkControl } from '@wordpress/block-editor';
import { useState, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { Icon, getIconsByGroup, getIcon } from '../../utilities/icons.jsx';

const IconToolbar = ({ attributes, setAttributes }) => {
    const { iconName, element, link } = attributes;
    const [isIconPickerOpen, setIsIconPickerOpen] = useState(false);
    const [isLinkPickerVisible, setIsLinkPickerVisible] = useState(false);
    const iconButtonRef = useRef(null);
    const linkButtonRef = useRef(null);
    
    // Check if element is link or button
    const isLink = (link?.href || link?.url) ? true : false;
    const showLinkControl = element === 'a' || element === 'button' || isLink;

    const iconGroups = getIconsByGroup();
    const selectedIcon = iconName ? getIcon(iconName) : null;

    // Get display text for toolbar button
    const getButtonText = () => {
        if (selectedIcon) {
            return selectedIcon.label || selectedIcon.name;
        }
        return __('Select Icon', 'sleak');
    };

    const onChangeLink = (newLink) => {
        // Handle link removal (when URL is cleared, null, undefined, or empty string)
        const url = newLink?.url;
        if (!newLink || !url || url.trim() === '') {
            removeLink();
            setIsLinkPickerVisible(false);
            return;
        }

        setAttributes({
            link: {
                ...attributes.link,
                href: url.trim(),
                title: newLink.title || '',
                target: newLink.opensInNewTab ? '_blank' : '',
                rel: newLink.opensInNewTab ? 'noopener noreferrer' : '',
                download: ''
            }
        });
        setIsLinkPickerVisible(false);
    };

    const removeLink = () => {
        setAttributes({
            link: {
                href: '',
                title: '',
                target: '',
                rel: '',
                download: ''
            }
        });
    };

    return (
        <>
            <BlockControls>
                <ToolbarGroup>
                    <ToolbarButton
                        ref={iconButtonRef}
                        onClick={() => setIsIconPickerOpen(!isIconPickerOpen)}
                        aria-expanded={isIconPickerOpen}
                        aria-haspopup="true"
                    >
                        {selectedIcon && (
                            <span style={{ display: 'inline-flex', alignItems: 'center', gap: '4px', marginRight: '4px' }}>
                                <Icon name={selectedIcon.name} className="w-4 h-4" />
                            </span>
                        )}
                        {getButtonText()}
                    </ToolbarButton>
                    
                    {showLinkControl && (
                        <>
                            <ToolbarButton
                                ref={linkButtonRef}
                                icon="admin-links"
                                label={isLink ? __('Edit Link', 'sleak') : __('Insert Link', 'sleak')}
                                onClick={() => setIsLinkPickerVisible((prev) => !prev)}
                                isPressed={isLinkPickerVisible}
                            />
                            {isLink && (
                                <ToolbarButton
                                    icon="editor-unlink"
                                    label={__('Remove Link', 'sleak')}
                                    onClick={removeLink}
                                />
                            )}
                        </>
                    )}
                </ToolbarGroup>
            </BlockControls>

            {isLinkPickerVisible && (
                <Popover
                    anchorRef={linkButtonRef.current}
                    position="bottom center"
                    onClose={() => setIsLinkPickerVisible(false)}
                >
                    <LinkControl
                        searchInputPlaceholder={__('Search or type URL', 'sleak')}
                        value={
                            (link?.href || link?.url) ? {
                                url: link?.href || link?.url || '',
                                opensInNewTab: link?.target === '_blank'
                            } : undefined
                        }
                        onChange={onChangeLink}
                        onRemove={removeLink}
                        hasRichPreviews={false}
                        forceIsEditingLink={isLinkPickerVisible}
                        settings={[
                            {
                                id: 'opensInNewTab',
                                title: __('Open in new tab', 'sleak'),
                                onChange: (isChecked) => setAttributes({
                                    link: {
                                        ...attributes.link,
                                        target: isChecked ? '_blank' : '',
                                        rel: isChecked ? 'noopener noreferrer' : ''
                                    }
                                }),
                                checked: link?.target === '_blank'
                            }
                        ]}
                    />
                </Popover>
            )}

            {isIconPickerOpen && (
                <Popover
                    anchorRef={iconButtonRef.current}
                    position="bottom center"
                    offset={5}
                    onClose={() => setIsIconPickerOpen(false)}
                >
                    <div style={{ 
                        padding: '16px', 
                        minWidth: '500px', 
                        maxWidth: '600px',
                        maxHeight: '500px',
                        display: 'flex',
                        flexDirection: 'column'
                    }}>
                        <h3 style={{ 
                            margin: '0 0 16px 0', 
                            fontSize: '14px', 
                            fontWeight: '600' 
                        }}>
                            {__('Select Icon', 'sleak')}
                        </h3>
                        
                        {iconGroups.length > 0 ? (
                            <TabPanel
                                className="icon-picker-tabs"
                                tabs={iconGroups.map(group => ({
                                    name: group.id,
                                    title: group.label,
                                }))}
                                initialTabName={iconGroups[0]?.id}
                            >
                                {(tab) => {
                                    const currentGroup = iconGroups.find(g => g.id === tab.name);
                                    const icons = currentGroup?.icons || [];

                                    return (
                                        <div style={{
                                            display: 'grid',
                                            gridTemplateColumns: 'repeat(auto-fill, minmax(80px, 1fr))',
                                            gap: '8px',
                                            maxHeight: '400px',
                                            overflowY: 'auto',
                                            paddingTop: '16px'
                                        }}>
                                            {icons.map((icon) => (
                                                <button
                                                    key={icon.name}
                                                    onClick={() => {
                                                        setAttributes({ iconName: icon.name });
                                                        setIsIconPickerOpen(false);
                                                    }}
                                                    style={{
                                                        display: 'flex',
                                                        flexDirection: 'column',
                                                        alignItems: 'center',
                                                        padding: '8px',
                                                        height: 'auto',
                                                        minHeight: '70px',
                                                        background: iconName === icon.name ? '#007cba' : '#fff',
                                                        color: iconName === icon.name ? '#fff' : '#000',
                                                        border: iconName === icon.name ? '2px solid #007cba' : '1px solid #ddd',
                                                        borderRadius: '4px',
                                                        cursor: 'pointer',
                                                        transition: 'all 0.2s ease'
                                                    }}
                                                    onMouseEnter={(e) => {
                                                        if (iconName !== icon.name) {
                                                            e.currentTarget.style.background = '#f0f0f0';
                                                            e.currentTarget.style.borderColor = '#007cba';
                                                        }
                                                    }}
                                                    onMouseLeave={(e) => {
                                                        if (iconName !== icon.name) {
                                                            e.currentTarget.style.background = '#fff';
                                                            e.currentTarget.style.borderColor = '#ddd';
                                                        }
                                                    }}
                                                    aria-label={icon.label || icon.name}
                                                >
                                                    <div style={{
                                                        width: '32px',
                                                        height: '32px',
                                                        marginBottom: '6px',
                                                        display: 'flex',
                                                        alignItems: 'center',
                                                        justifyContent: 'center',
                                                        flexShrink: 0,
                                                        color: iconName === icon.name ? '#fff' : 'currentColor'
                                                    }}>
                                                        <Icon name={icon.name} className="w-8 h-8" />
                                                    </div>
                                                    <span style={{
                                                        fontSize: '11px',
                                                        textAlign: 'center',
                                                        lineHeight: '1.3',
                                                        wordBreak: 'break-word',
                                                        fontWeight: '500',
                                                        color: iconName === icon.name ? '#fff' : '#555'
                                                    }}>
                                                        {icon.label || icon.name.replace(/-/g, ' ')}
                                                    </span>
                                                </button>
                                            ))}
                                        </div>
                                    );
                                }}
                            </TabPanel>
                        ) : (
                            <div style={{ padding: '20px', textAlign: 'center', color: '#666' }}>
                                {__('No icons available', 'sleak')}
                            </div>
                        )}
                    </div>
                </Popover>
            )}
        </>
    );
};

export default IconToolbar;

