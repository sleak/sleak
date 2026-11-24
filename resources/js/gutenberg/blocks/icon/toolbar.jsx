import { ToolbarGroup, ToolbarButton, Popover, TextControl } from '@wordpress/components';
import { BlockControls, LinkControl } from '@wordpress/block-editor';
import { useState, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { IconPickerToolbarButton } from '@gutenberg/shared/IconPicker.jsx';
import {
    PanelPickerToolbarButton,
    emptyLink,
    linkForPanel,
    panelIdFromLink,
} from '@gutenberg/shared/PanelPicker.jsx';

const IconToolbar = ({ attributes, setAttributes }) => {
    const { iconName, element, link } = attributes;
    const [isLinkPickerVisible, setIsLinkPickerVisible] = useState(false);
    const linkButtonRef = useRef(null);

    const isLink = (link?.href || link?.url) ? true : false;
    const isPanel = panelIdFromLink(link) > 0;
    const showLinkControl = element === 'a' || element === 'button' || isLink || isPanel;

    const removeLink = () => {
        setAttributes({
            link: {
                ...emptyLink(),
                ariaLabel: '',
            },
        });
        setIsLinkPickerVisible(false);
    };

    const onChangeLink = (newLink) => {
        const url = newLink?.url;
        if (!newLink || !url || url.trim() === '') {
            removeLink();
            return;
        }

        const pickedTitle =
            newLink.title && String(newLink.title).trim()
                ? newLink.title
                : attributes.link?.title || '';

        setAttributes({
            link: {
                ...attributes.link,
                href: url.trim(),
                title: pickedTitle,
                target: newLink.opensInNewTab ? '_blank' : '',
                rel: newLink.opensInNewTab ? 'noopener noreferrer' : '',
                download: '',
                panel: 0,
            },
        });
    };

    return (
        <>
            <BlockControls>
                <ToolbarGroup>
                    <IconPickerToolbarButton
                        value={iconName}
                        onChange={(name) => setAttributes({ iconName: name })}
                        allowClear={false}
                    />

                    {showLinkControl && (
                        <>
                            <ToolbarButton
                                ref={linkButtonRef}
                                icon="admin-links"
                                label={
                                    isLink
                                        ? __('Edit Link', 'sleak')
                                        : __('Insert Link', 'sleak')
                                }
                                disabled={isPanel}
                                onClick={() =>
                                    setIsLinkPickerVisible((prev) => !prev)
                                }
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
                    <PanelPickerToolbarButton
                        value={panelIdFromLink(link)}
                        disabled={isLink}
                        onChange={(id) => {
                            const next = {
                                link: linkForPanel(attributes.link, id),
                            };

                            if (id > 0) {
                                next.element = 'button';
                            }

                            setAttributes(next);
                        }}
                    />
                </ToolbarGroup>
            </BlockControls>

            {isLinkPickerVisible && !isPanel && (
                <Popover
                    anchor={linkButtonRef.current}
                    position="bottom center"
                    onClose={() => setIsLinkPickerVisible(false)}
                >
                    <div
                        style={{
                            minWidth: '360px',
                            paddingBottom: '12px',
                        }}
                    >
                        <LinkControl
                            searchInputPlaceholder={__(
                                'Search or type URL',
                                'sleak'
                            )}
                            value={
                                link?.href || link?.url
                                    ? {
                                          url: link?.href || link?.url || '',
                                          opensInNewTab: link?.target === '_blank',
                                      }
                                    : undefined
                            }
                            onChange={onChangeLink}
                            onRemove={removeLink}
                            hasRichPreviews={false}
                            forceIsEditingLink={isLinkPickerVisible}
                            settings={[
                                {
                                    id: 'opensInNewTab',
                                    title: __('Open in new tab', 'sleak'),
                                    onChange: (isChecked) =>
                                        setAttributes({
                                            link: {
                                                ...attributes.link,
                                                target: isChecked ? '_blank' : '',
                                                rel: isChecked
                                                    ? 'noopener noreferrer'
                                                    : '',
                                            },
                                        }),
                                    checked: link?.target === '_blank',
                                },
                            ]}
                        />
                        <div
                            className="space-y-default"
                            style={{
                                marginTop: '12px',
                                paddingLeft: '16px',
                                paddingRight: '16px',
                            }}
                        >
                            <TextControl
                                label={__(
                                    'Accessible name (aria-label)',
                                    'sleak'
                                )}
                                value={link?.ariaLabel ?? ''}
                                onChange={(value) =>
                                    setAttributes({
                                        link: {
                                            ...link,
                                            ariaLabel: value,
                                        },
                                    })
                                }
                                help={__(
                                    'Describe the link for assistive technologies (recommended for icon-only links).',
                                    'sleak'
                                )}
                            />
                            <TextControl
                                label={__('Title (tooltip)', 'sleak')}
                                value={link?.title ?? ''}
                                onChange={(value) =>
                                    setAttributes({
                                        link: {
                                            ...link,
                                            title: value,
                                        },
                                    })
                                }
                                help={__(
                                    'Shown as a native tooltip on hover.',
                                    'sleak'
                                )}
                            />
                        </div>
                    </div>
                </Popover>
            )}
        </>
    );
};

export default IconToolbar;
