/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    useSettings,
    InnerBlocks,
    MediaUpload,
    MediaUploadCheck,
} from '@wordpress/block-editor';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
    Button,
    ColorPalette,
    ResponsiveWrapper,
    FocalPointPicker,
} from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

import { Media, Icon } from '@parity/components';
import { Icon as SvgIcon, getIcon } from '@gutenberg/utilities/icons.jsx';
import { preventInCardLinkNavigation } from '@gutenberg/utilities/preventInCardLinkNavigation';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';
import MediaToolbar from './toolbar';

const COLOR_SLUG_MAP = {
    'brand-primary-subtle': 'primary',
    'brand-secondary-subtle': 'secondary',
    'brand-success-subtle': 'green',
    'brand-warning-subtle': 'orange',
    'brand-error-subtle': 'red',
    'brand-info-subtle': 'blue',
    'bg-subtle': 'default',
};

/** Default (non-boxed) icon: stretch to fill the media column (matches render.php). */
const ICON_FILL_SLOT_CLASSNAME =
    '!flex h-full w-full min-h-0 max-h-full [&>span]:!h-full [&>span]:!w-full [&>span]:!max-h-full [&_svg]:h-full [&_svg]:w-full';

const colorSlugMappingIcon = {
    'brand-primary': 'primary',
    'brand-secondary': 'secondary',
    'brand-success': 'success',
    'brand-warning': 'warning',
    'brand-error': 'danger',
    'text-primary': 'neutral',
};

export default function Edit({ attributes, setAttributes }) {
    const baseBlockProps = useBlockProps();
    const [wpColorPalette = []] = useSettings('color.palette');

    const {
        themeColor,
        size,
        imageDirection,
        stretch,
        clickable,
        arrow,
        imageId,
        imageUrl,
        imageAlt,
        imageFocalPoint,
        link,
        mediaType = 'image',
        iconName = '',
        iconSize = 'md',
        iconVariant = 'plain',
        iconColor = 'neutral',
        iconPill = false,
        iconFillSlot = false,
    } = attributes;
    
    const imageObject = useSelect(
        (select) => {
            if (!imageId) {
                return null;
            }
            return select(coreStore).getEntityRecord('postType', 'attachment', parseInt(imageId, 10));
        },
        [imageId],
    );

    const DEFAULT_FOCAL_POINT = { x: 0.5, y: 0.5 };
    const attachmentFocalPoint = imageObject?.sleak_focal_point ?? null;
    const resolvedFocalPoint =
        imageFocalPoint &&
        typeof imageFocalPoint.x === 'number' &&
        typeof imageFocalPoint.y === 'number'
            ? imageFocalPoint
            : attachmentFocalPoint &&
                typeof attachmentFocalPoint.x === 'number' &&
                typeof attachmentFocalPoint.y === 'number'
              ? attachmentFocalPoint
              : DEFAULT_FOCAL_POINT;

    const objectPosition =
        typeof resolvedFocalPoint?.x === 'number' && typeof resolvedFocalPoint?.y === 'number'
            ? `${Math.round(resolvedFocalPoint.x * 100)}% ${Math.round(resolvedFocalPoint.y * 100)}%`
            : undefined;

    const effectiveMediaType = mediaType || 'image';
    const boxed = Boolean(themeColor);
    const showBodyTrail = !!arrow && imageDirection === 'left';

    const iconColorPalette = Object.keys(colorSlugMappingIcon)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find((c) => c.slug === wpSlug);
            if (!wpColor) {
                return null;
            }
            return {
                name: wpColor.name,
                slug: colorSlugMappingIcon[wpSlug],
                color: wpColor.color,
                wpSlug: wpSlug,
            };
        })
        .filter(Boolean);

    const getIconThemeColorValue = (selectedColor) => {
        if (!selectedColor) {
            return null;
        }
        const colorObj = iconColorPalette.find((c) => c.color === selectedColor);
        return colorObj ? colorObj.slug : null;
    };

    const getIconThemeColorHex = (value) => {
        if (!value || value === 'neutral') {
            const text = iconColorPalette.find((c) => c.wpSlug === 'text-primary');
            return text ? text.color : null;
        }
        const colorObj = iconColorPalette.find((c) => c.slug === value);
        return colorObj ? colorObj.color : null;
    };

    const bodyTrail = showBodyTrail ? (
        <span className="text-current" aria-hidden="true">
            <SvgIcon
                name="heroicon-o-arrow-right"
                className="size-6 shrink-0 fill-current"
            />
        </span>
    ) : null;

    const cardColorPalette = Object.keys(COLOR_SLUG_MAP)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find((c) => c.slug === wpSlug);
            if (!wpColor) {
                return null;
            }
            return {
                name: wpColor.name,
                slug: COLOR_SLUG_MAP[wpSlug],
                color: wpColor.color,
            };
        })
        .filter(Boolean);

    const selectedIcon = iconName ? getIcon(iconName) : null;
    const normalizedIconPreview = {
        size: iconSize || 'md',
        variant: iconVariant || 'plain',
        color: iconColor || 'neutral',
        pill: Boolean(iconPill),
        element: 'div',
    };

    const iconFillActive =
        effectiveMediaType === 'icon' &&
        (iconVariant || 'plain') === 'plain' &&
        !!iconFillSlot;

    const imagePreview =
        imageId && imageUrl ? (
            <img
                src={imageUrl}
                alt={imageAlt || ''}
                className="w-full h-full object-cover"
                style={objectPosition ? { objectPosition } : undefined}
            />
        ) : (
            <div className="flex items-center justify-center w-full h-full min-h-[80px] bg-subtle text-interface text-muted">
                {__('Select image', 'sleak')}
            </div>
        );

    const iconSlotPreview = iconFillActive && selectedIcon ? (
        <div className="h-full min-h-[80px] w-full min-w-0">
            <Icon
                {...normalizedIconPreview}
                className={ICON_FILL_SLOT_CLASSNAME}
            >
                <SvgIcon name={selectedIcon.name} className="h-full w-full" />
            </Icon>
        </div>
    ) : (
        <div className="flex h-full min-h-[80px] w-full items-center justify-center">
            {selectedIcon ? (
                <Icon {...normalizedIconPreview}>
                    <SvgIcon name={selectedIcon.name} className="h-full w-full" />
                </Icon>
            ) : (
                <span className="bg-subtle h-full w-full flex items-center justify-center px-3 py-2 text-center text-interface text-muted">
                    {__('Pick an icon', 'sleak')}
                </span>
            )}
        </div>
    );

    const slotPreview =
        effectiveMediaType === 'icon' ? iconSlotPreview : imagePreview;

    const hasLink = !!(link?.href || link?.url);

    const blockProps = {
        ...baseBlockProps,
        onClickCapture: hasLink ? preventInCardLinkNavigation : undefined,
    };

    const mediaWidth = imageObject?.media_details?.width ?? 1200;
    const mediaHeight = imageObject?.media_details?.height ?? 800;
    // Editor: no stretched hit-area (wrapper is pointer-events-none); real link uses preventInCardLinkNavigation on the block.
    const afterPreview = null;

    return (
        <>
            <MediaToolbar attributes={attributes} setAttributes={setAttributes} />

            <InspectorControls>
                <PanelBody title={__('Appearance', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Media type', 'sleak')}
                        value={effectiveMediaType}
                        options={[
                            { label: __('Image', 'sleak'), value: 'image' },
                            { label: __('Icon', 'sleak'), value: 'icon' },
                        ]}
                        onChange={(value) => setAttributes({ mediaType: value })}
                    />

                    <div style={{ marginBottom: '1rem' }}>
                        <label
                            className="components-base-control__label"
                            style={{ display: 'block', marginBottom: '0.5rem' }}
                        >
                            {__('Theme color', 'sleak')}
                        </label>
                        <CircleSwatchPicker
                            options={cardColorPalette}
                            value={themeColor || null}
                            onChange={(v) => setAttributes({ themeColor: v || '' })}
                        />
                    </div>

                    <SelectControl
                        label={__('Size', 'sleak')}
                        value={size || 'md'}
                        options={[
                            { label: __('XS', 'sleak'), value: 'xs' },
                            { label: __('Small', 'sleak'), value: 'sm' },
                            { label: __('Medium', 'sleak'), value: 'md' },
                            { label: __('Large', 'sleak'), value: 'lg' },
                        ]}
                        onChange={(value) => setAttributes({ size: value })}
                    />

                    <SelectControl
                        label={__('Image position', 'sleak')}
                        value={imageDirection || 'left'}
                        options={[
                            { label: __('Left', 'sleak'), value: 'left' },
                            { label: __('Right', 'sleak'), value: 'right' },
                        ]}
                        onChange={(value) => setAttributes({ imageDirection: value })}
                    />

                    <ToggleControl
                        label={__('Stretch', 'sleak')}
                        checked={!!stretch}
                        onChange={(value) => setAttributes({ stretch: value })}
                    />
                    <ToggleControl
                        label={__('Clickable (hover scale)', 'sleak')}
                        checked={!!clickable}
                        onChange={(value) => setAttributes({ clickable: value })}
                    />
                    <ToggleControl
                        label={__('Arrow indicator', 'sleak')}
                        checked={!!arrow}
                        onChange={(value) => setAttributes({ arrow: value })}
                    />
                </PanelBody>

                {effectiveMediaType === 'image' && (
                    <PanelBody title={__('Image', 'sleak')} initialOpen={true}>
                        <MediaUploadCheck>
                            <MediaUpload
                                onSelect={(media) => {
                                    setAttributes({
                                        imageId: media.id,
                                        imageUrl: media.url,
                                        imageAlt: media.alt || '',
                                        imageFocalPoint: undefined,
                                    });
                                }}
                                allowedTypes={['image']}
                                value={imageId || undefined}
                                render={({ open }) => (
                                    <div
                                        className="editor-post-featured-image"
                                        style={{ marginBottom: '1rem' }}
                                    >
                                        {!imageId && (
                                            <Button
                                                onClick={open}
                                                className="editor-post-featured-image__toggle"
                                                variant="primary"
                                            >
                                                {__('Select image', 'sleak')}
                                            </Button>
                                        )}
                                        {imageObject && (
                                            <div
                                                className="editor-post-featured-image__preview"
                                                style={{
                                                    display: 'flex',
                                                    flexDirection: 'column',
                                                    gap: '0.5rem',
                                                    padding: '1rem',
                                                }}
                                            >
                                                <div
                                                    style={{
                                                        border: '1px solid #ddd',
                                                        borderRadius: '2px',
                                                        overflow: 'hidden',
                                                        marginBottom: '0.5rem',
                                                    }}
                                                >
                                                    <ResponsiveWrapper
                                                        naturalWidth={mediaWidth}
                                                        naturalHeight={mediaHeight}
                                                    >
                                                        <img
                                                            src={imageObject.source_url}
                                                            alt=""
                                                            style={{
                                                                display: 'block',
                                                                maxWidth: '100%',
                                                                height: 'auto',
                                                                objectFit: 'cover',
                                                                ...(objectPosition
                                                                    ? { objectPosition }
                                                                    : {}),
                                                            }}
                                                        />
                                                    </ResponsiveWrapper>
                                                </div>
                                                <div style={{ display: 'flex', gap: '0.5rem' }}>
                                                    <Button
                                                        onClick={open}
                                                        className="editor-post-featured-image__toggle"
                                                        variant="primary"
                                                        style={{ flex: 1 }}
                                                    >
                                                        {__('Replace image', 'sleak')}
                                                    </Button>
                                                    <Button
                                                        onClick={() =>
                                                            setAttributes({
                                                                imageId: 0,
                                                                imageUrl: '',
                                                                imageAlt: '',
                                                                imageFocalPoint: undefined,
                                                            })
                                                        }
                                                        className="editor-post-featured-image__toggle"
                                                        variant="link"
                                                        isDestructive
                                                        style={{ flex: 1 }}
                                                    >
                                                        {__('Remove image', 'sleak')}
                                                    </Button>
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                )}
                            />
                        </MediaUploadCheck>

                        {imageObject && imageId ? (
                            <div style={{ marginBottom: '1rem' }}>
                                <label
                                    className="components-base-control__label"
                                    style={{ display: 'block', marginBottom: '0.5rem' }}
                                >
                                    {__('Image focal point', 'sleak')}
                                </label>
                                <FocalPointPicker
                                    url={imageObject.source_url}
                                    value={resolvedFocalPoint}
                                    onChange={(value) => setAttributes({ imageFocalPoint: value })}
                                    onDrag={(value) => setAttributes({ imageFocalPoint: value })}
                                    onDragStart={(value) => setAttributes({ imageFocalPoint: value })}
                                    onDragEnd={(value) => setAttributes({ imageFocalPoint: value })}
                                />
                                <p
                                    className="components-base-control__help"
                                    style={{ marginTop: '0.5rem' }}
                                >
                                    {__(
                                        'Set the focal point for the image. This controls which part is prioritized when the image is cropped.',
                                        'sleak',
                                    )}
                                </p>
                            </div>
                        ) : null}
                    </PanelBody>
                )}

                {effectiveMediaType === 'icon' && (
                    <PanelBody title={__('Icon', 'sleak')} initialOpen={true}>
                        <SelectControl
                            label={__('Size', 'sleak')}
                            value={iconSize}
                            options={[
                                {
                                    label: __('Extra Small', 'sleak'),
                                    value: 'xs',
                                },
                                { label: __('Small', 'sleak'), value: 'sm' },
                                { label: __('Medium', 'sleak'), value: 'md' },
                                { label: __('Large', 'sleak'), value: 'lg' },
                                {
                                    label: __('Extra Large', 'sleak'),
                                    value: 'xl',
                                },
                            ]}
                            onChange={(value) => setAttributes({ iconSize: value })}
                        />

                        <SelectControl
                            label={__('Variant', 'sleak')}
                            value={iconVariant}
                            options={[
                                {
                                    label: __('Plain', 'sleak'),
                                    value: 'plain',
                                },
                                {
                                    label: __('Soft', 'sleak'),
                                    value: 'soft',
                                },
                                {
                                    label: __('Outline', 'sleak'),
                                    value: 'outline',
                                },
                            ]}
                            onChange={(value) =>
                                setAttributes({
                                    iconVariant: value,
                                    ...(value !== 'plain' ? { iconFillSlot: false } : {}),
                                })
                            }
                        />

                        {iconVariant === 'plain' && (
                            <ToggleControl
                                label={__('Fill media column', 'sleak')}
                                checked={!!iconFillSlot}
                                onChange={(value) =>
                                    setAttributes({ iconFillSlot: value })
                                }
                                help={__(
                                    'Stretch the icon to the full width and height of the image area (plain variant only).',
                                    'sleak',
                                )}
                            />
                        )}

                        {iconVariant !== 'plain' && (
                            <>
                                <div style={{ marginBottom: '1rem' }}>
                                    <label
                                        className="components-base-control__label"
                                        style={{
                                            display: 'block',
                                            marginBottom: '0.5rem',
                                        }}
                                    >
                                        {__('Color', 'sleak')}
                                    </label>
                                    <ColorPalette
                                        colors={iconColorPalette.map(({ name, color }) => ({
                                            name,
                                            color,
                                        }))}
                                        value={getIconThemeColorHex(iconColor)}
                                        onChange={(swatch) => {
                                            if (!swatch) {
                                                setAttributes({ iconColor: 'neutral' });
                                            } else {
                                                const value = getIconThemeColorValue(swatch);
                                                setAttributes({
                                                    iconColor: value || 'neutral',
                                                });
                                            }
                                        }}
                                        clearable={true}
                                    />
                                </div>

                                <ToggleControl
                                    label={__('Pill', 'sleak')}
                                    checked={Boolean(iconPill)}
                                    onChange={(value) =>
                                        setAttributes({
                                            iconPill: Boolean(value),
                                        })
                                    }
                                />
                            </>
                        )}
                    </PanelBody>
                )}
            </InspectorControls>

            <Media
                {...attributes}
                themeColor={themeColor || null}
                boxed={boxed}
                align={attributes.verticalAlign || 'center'}
                hasLink={hasLink}
                blockProps={blockProps}
                image={slotPreview}
                bodyTrail={bodyTrail}
                after={afterPreview}
                slotConfig={{
                    template: [
                        [
                            'core/heading',
                            {
                                level: 3,
                                size: '2xl',
                                placeholder: __('Title', 'sleak'),
                            },
                        ],
                    ],
                    templateLock: false,
                }}
            >
                <InnerBlocks />
            </Media>
        </>
    );
}
