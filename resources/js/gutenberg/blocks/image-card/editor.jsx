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

import { ImageCard } from '@dsl/components';
import { preventInCardLinkNavigation } from '@gutenberg/utilities/preventInCardLinkNavigation';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';
import ImageCardToolbar from './toolbar';

const TONE_SLUG_MAP = {
    'primary-500': 'primary',
    'secondary-500': 'secondary',
};

const INNER_BLOCKS_ALLOWED = ['core/heading', 'core/paragraph'];

const INNER_BLOCKS_TEMPLATE = [
    [
        'core/heading',
        {
            level: 4,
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
        overlay,
        boxed,
        tone,
        imageId,
        imageUrl,
        imageAlt,
        imageFocalPoint,
        link,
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

    const hasLink = !!(link?.href || link?.url);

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

    const blockProps = {
        ...baseBlockProps,
        onClickCapture: hasLink ? preventInCardLinkNavigation : undefined,
    };

    const boxedActive = boxed !== false;

    return (
        <>
            <ImageCardToolbar attributes={attributes} setAttributes={setAttributes} />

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
                            {__('Tone', 'sleak')}
                        </label>
                        <CircleSwatchPicker
                            options={tonePalette}
                            value={tone || null}
                            onChange={(value) => setAttributes({ tone: value ?? null })}
                        />
                        <p className="components-base-control__help" style={{ marginTop: '0.5rem' }}>
                            {__(
                                'Optional. Uses palette 500 colors mapped to tone classes on the block.',
                                'sleak',
                            )}
                        </p>
                    </div>

                    <ToggleControl
                        label={__('Rounded frame', 'sleak')}
                        checked={boxedActive}
                        onChange={(value) => setAttributes({ boxed: value })}
                        help={__(
                            'Adds rounded corners to the card. Turn off for a flush, edge-to-edge look.',
                            'sleak',
                        )}
                    />

                    <SelectControl
                        label={__('Aspect ratio', 'sleak')}
                        value={aspectRatio || ''}
                        options={[
                            { label: __('Landscape', 'sleak'), value: 'landscape' },
                            { label: __('Square', 'sleak'), value: 'square' },
                            { label: __('Portrait', 'sleak'), value: 'portrait' },
                            { label: __('Wide', 'sleak'), value: 'wide' },
                            { label: __('Auto', 'sleak'), value: 'auto' },
                            { label: __('None', 'sleak'), value: '' },
                        ]}
                        onChange={(value) => setAttributes({ aspectRatio: value })}
                    />
                    <ToggleControl
                        label={__('Stretch height', 'sleak')}
                        checked={!!stretch}
                        onChange={(value) => setAttributes({ stretch: value })}
                    />
                    <ToggleControl
                        label={__('Clickable (image zoom)', 'sleak')}
                        checked={!!clickable}
                        onChange={(value) => setAttributes({ clickable: value })}
                    />
                    <ToggleControl
                        label={__('Gradient overlay', 'sleak')}
                        checked={overlay !== false}
                        onChange={(value) => setAttributes({ overlay: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <ImageCard
                {...attributes}
                boxed={boxedActive}
                tone={tone || null}
                hasLink={hasLink}
                blockProps={blockProps}
                image={imagePreview}
                after={null}
                slotConfig={{
                    template: INNER_BLOCKS_TEMPLATE,
                    allowedBlocks: INNER_BLOCKS_ALLOWED,
                    templateLock: false,
                }}
            >
                <InnerBlocks
                    allowedBlocks={INNER_BLOCKS_ALLOWED}
                    template={INNER_BLOCKS_TEMPLATE}
                    templateLock={false}
                />
            </ImageCard>
        </>
    );
}
