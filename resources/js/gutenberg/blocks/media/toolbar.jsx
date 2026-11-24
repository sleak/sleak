import { ToolbarGroup, ToolbarButton, Popover, TextControl } from '@wordpress/components';
import {
    BlockControls,
    BlockVerticalAlignmentToolbar,
    LinkControl,
} from '@wordpress/block-editor';
import { useState, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { IconPickerToolbarButton } from '@gutenberg/shared/IconPicker.jsx';
import {
    PanelPickerToolbarButton,
    emptyLink,
    linkForPanel,
    panelIdFromLink,
} from '@gutenberg/shared/PanelPicker.jsx';

const MediaToolbar = ({ attributes, setAttributes }) => {
    const { link, mediaType = 'image', verticalAlign } = attributes;
    const [isLinkPickerVisible, setIsLinkPickerVisible] = useState(false);
    const linkButtonRef = useRef(null);

    const isLink = link?.href || link?.url ? true : false;
    const isPanel = panelIdFromLink(link) > 0;

    const onChangeLink = (newLink) => {
        const url = newLink?.url;
        if (!newLink || !url || url.trim() === '') {
            removeLink();
            setIsLinkPickerVisible(false);
            return;
        }

        const pickedTitle =
            typeof newLink.title === 'string' && newLink.title.trim() !== ''
                ? newLink.title.trim()
                : (attributes.link?.title ?? '');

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
        setIsLinkPickerVisible(false);
    };

    const removeLink = () => {
        setAttributes({
            link: emptyLink(),
        });
    };

    const onVerticalAlignChange = (value) => {
        if (value === undefined || value === false) {
            setAttributes({ verticalAlign: false });
            return;
        }
        setAttributes({ verticalAlign: value });
    };

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={verticalAlign}
                    onChange={onVerticalAlignChange}
                />
                <ToolbarGroup>
                    {mediaType === 'icon' && (
                        <IconPickerToolbarButton
                            value={attributes.iconName}
                            onChange={(name) =>
                                setAttributes({ iconName: name || '' })
                            }
                            allowClear={true}
                        />
                    )}

                    <ToolbarButton
                        ref={linkButtonRef}
                        icon="admin-links"
                        label={
                            isLink
                                ? __('Edit Link', 'sleak')
                                : __('Insert Link', 'sleak')
                        }
                        disabled={isPanel}
                        onClick={() => setIsLinkPickerVisible((prev) => !prev)}
                        isPressed={isLinkPickerVisible}
                    />
                    <PanelPickerToolbarButton
                        value={panelIdFromLink(link)}
                        disabled={isLink}
                        onChange={(id) => {
                            setAttributes({
                                link: linkForPanel(attributes.link, id),
                            });
                        }}
                    />
                    {isLink && (
                        <ToolbarButton
                            icon="editor-unlink"
                            label={__('Remove Link', 'sleak')}
                            onClick={removeLink}
                        />
                    )}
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
                            minWidth: 'min(100vw - 32px, 360px)',
                            padding: '12px 16px',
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
                                          opensInNewTab:
                                              link?.target === '_blank',
                                          title: link?.title ?? '',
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
                                    title: __(
                                        'Open in new tab',
                                        'sleak'
                                    ),
                                    onChange: (isChecked) =>
                                        setAttributes({
                                            link: {
                                                ...attributes.link,
                                                target: isChecked
                                                    ? '_blank'
                                                    : '',
                                                rel: isChecked
                                                    ? 'noopener noreferrer'
                                                    : '',
                                            },
                                        }),
                                    checked: link?.target === '_blank',
                                },
                            ]}
                        />
                        {isLink && (
                            <TextControl
                                label={__('Title', 'sleak')}
                                help={__(
                                    'Accessible name for the link (aria-label).',
                                    'sleak',
                                )}
                                value={link?.title ?? ''}
                                onChange={(value) =>
                                    setAttributes({
                                        link: {
                                            ...attributes.link,
                                            title: value,
                                        },
                                    })
                                }
                            />
                        )}
                    </div>
                </Popover>
            )}
        </>
    );
};

export default MediaToolbar;
