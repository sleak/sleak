/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    useSetting,
    InnerBlocks,
    MediaUpload,
    MediaUploadCheck,
} from '@wordpress/block-editor';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
    Button,
    ResponsiveWrapper,
    FocalPointPicker,
} from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

import { Card } from '@dsl/components';
import { preventInCardLinkNavigation } from '@gutenberg/utilities/preventInCardLinkNavigation';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';
import CardToolbar from './toolbar';

const COLOR_SLUG_MAP = {
    'primary-100': 'primary',
    'secondary-100': 'secondary',
    'green-100': 'green',
    'orange-100': 'orange',
    'red-100': 'red',
    'blue-100': 'blue',
    'gray-100': 'default',
};

/** WP palette *-500 slugs → stored semantic tone keys (extend the map when adding palette steps). */
const TONE_SLUG_MAP = {
    'primary-500': 'primary',
    'secondary-500': 'secondary',
};

const INNER_BLOCKS_ALLOWED = ['core/heading', 'core/paragraph', 'sleak/button', 'sleak/link', 'sleak/row', 'sleak/stack'];

const INNER_BLOCKS_TEMPLATE = [
    [
        'core/heading',
        {
            level: 2,
            size: '2xl',
            placeholder: __('Title', 'sleak'),
            className: 'line-clamp-2 text-ellipsis',
            lock: {
                remove: true,
            },
        },
    ],
    [
        'core/paragraph',
        {
            placeholder: __('Text…', 'sleak'),
        },
    ],
];

export default function Edit({ attributes, setAttributes }) {
    const baseBlockProps = useBlockProps();
    const wpColorPalette = useSetting('color.palette') || [];

    const {
        aspectRatio,
        stretch,
        clickable,
        themeColor,
        boxed,
        size,
        imageId,
        imageUrl,
        imageAlt,
        imageFocalPoint,
        link,
        tone,
    } = attributes;

    const imageObject = useSelect(
        (select) => {
            if (!imageId) {
                return null;
            }
            return select(coreStore).getMedia(parseInt(imageId, 10));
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

    const tonePalette = Object.keys(TONE_SLUG_MAP)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find((c) => c.slug === wpSlug);
            if (!wpColor) {
                return null;
            }
            return {
                name: wpColor.name,
                slug: TONE_SLUG_MAP[wpSlug],
                color: wpColor.color,
            };
        })
        .filter(Boolean);

    const hasLinkAttr = !!(link?.href || link?.url);
    const blockProps = {
        ...baseBlockProps,
        onClickCapture: hasLinkAttr ? preventInCardLinkNavigation : undefined,
    };

    const boxedActive = boxed !== false;

    const imagePreview = (
        <div className="relative h-full w-full min-h-0">
            {imageId && imageUrl ? (
                <img
                    src={imageUrl}
                    alt={imageAlt || ''}
                    className="h-full w-full object-cover"
                    style={objectPosition ? { objectPosition } : undefined}
                />
            ) : (
                <div className="flex h-full w-full items-center justify-center bg-gray-100 text-sm text-gray-500">
                    {__('Select image', 'sleak')}
                </div>
            )}
        </div>
    );

    const mediaWidth = imageObject?.media_details?.width ?? 1200;
    const mediaHeight = imageObject?.media_details?.height ?? 800;

    return (
        <>
            <CardToolbar attributes={attributes} setAttributes={setAttributes} />

            <InspectorControls>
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
                                <div className="editor-post-featured-image" style={{ marginBottom: '1rem' }}>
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
                            <p className="components-base-control__help" style={{ marginTop: '0.5rem' }}>
                                {__(
                                    'Set the focal point for the image. This controls which part is prioritized when the image is cropped.',
                                    'sleak',
                                )}
                            </p>
                        </div>
                    ) : null}
                </PanelBody>

                <PanelBody title={__('Layout', 'sleak')} initialOpen={true}>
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

                    <div style={{ marginBottom: '1rem' }}>
                        <label
                            className="components-base-control__label"
                            style={{ display: 'block', marginBottom: '0.5rem' }}
                        >
                            {__('Tone', 'sleak')}
                        </label>
                        <CircleSwatchPicker
                            options={tonePalette}
                            value={tone || null}
                            onChange={(v) => setAttributes({ tone: v ?? null })}
                        />
                        <p className="components-base-control__help" style={{ marginTop: '0.5rem' }}>
                            {__(
                                'Optional. Uses palette 500 colors mapped to tone classes on the block.',
                                'sleak',
                            )}
                        </p>
                    </div>

                    <SelectControl
                        label={__('Aspect ratio', 'sleak')}
                        value={aspectRatio || ''}
                        options={[
                            { label: __('Landscape', 'sleak'), value: 'landscape' },
                            { label: __('Square', 'sleak'), value: 'square' },
                            { label: __('Portrait', 'sleak'), value: 'portrait' },
                            { label: __('Wide', 'sleak'), value: 'wide' },
                            { label: __('None', 'sleak'), value: '' },
                        ]}
                        onChange={(value) => setAttributes({ aspectRatio: value })}
                    />

                    <SelectControl
                        label={__('Size', 'sleak')}
                        value={size || 'md'}
                        options={[
                            { label: __('Extra small', 'sleak'), value: 'xs' },
                            { label: __('Small', 'sleak'), value: 'sm' },
                            { label: __('Medium', 'sleak'), value: 'md' },
                            { label: __('Large', 'sleak'), value: 'lg' },
                        ]}
                        onChange={(value) => setAttributes({ size: value })}
                    />

                    <ToggleControl
                        label={__('Stretch height', 'sleak')}
                        checked={!!stretch}
                        onChange={(value) => setAttributes({ stretch: value })}
                    />
                    <ToggleControl
                        label={__('Clickable (hover scale)', 'sleak')}
                        checked={!!clickable}
                        onChange={(value) => setAttributes({ clickable: value })}
                    />
                    <ToggleControl
                        label={__('Boxed (rounded frame)', 'sleak')}
                        checked={boxedActive}
                        onChange={(value) => setAttributes({ boxed: value })}
                        help={__(
                            'Rounded container and padding. Theme color fills the card when boxed. Turn off for a minimal layout.',
                            'sleak',
                        )}
                    />
                </PanelBody>
            </InspectorControls>

            <Card
                themeColor={themeColor || null}
                tone={tone || null}
                imageAspectRatio={aspectRatio || null}
                size={size || 'md'}
                stretch={!!stretch}
                clickable={!!clickable}
                boxed={boxedActive}
                hasLink={hasLinkAttr}
                className={attributes.className}
                blockProps={blockProps}
                image={imagePreview}
            >
                <InnerBlocks
                    allowedBlocks={INNER_BLOCKS_ALLOWED}
                    template={INNER_BLOCKS_TEMPLATE}
                    templateLock={false}
                />
            </Card>
        </>
    );
}
