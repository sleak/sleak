/**
 * Add FocalPointPicker to core/image block for per-block focal point override.
 * Applies focal point (from block attr or attachment meta) to editor preview.
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, FocalPointPicker } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { __ } from '@wordpress/i18n';

const DEFAULT_FOCAL_POINT = { x: 0.5, y: 0.5 };

/**
 * Add focalPoint attribute to core/image block
 */
const addFocalPointAttribute = (settings, name) => {
    if (name !== 'core/image') {
        return settings;
    }

    return {
        ...settings,
        attributes: {
            ...settings.attributes,
            focalPoint: {
                type: 'object',
                default: undefined,
            },
        },
    };
};

/**
 * Resolve focal point: block attribute takes precedence over attachment meta.
 */
const resolveFocalPoint = (blockFocalPoint, attachmentFocalPoint) => {
    if (blockFocalPoint && typeof blockFocalPoint.x === 'number' && typeof blockFocalPoint.y === 'number') {
        return blockFocalPoint;
    }
    if (attachmentFocalPoint && typeof attachmentFocalPoint.x === 'number' && typeof attachmentFocalPoint.y === 'number') {
        return attachmentFocalPoint;
    }
    return DEFAULT_FOCAL_POINT;
};

/**
 * Higher-order component to add FocalPointPicker to image block InspectorControls
 */
const withFocalPointPicker = createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        if (props.name !== 'core/image') {
            return <BlockEdit {...props} />;
        }

        const { attributes, setAttributes } = props;
        const { id, url, focalPoint } = attributes;

        const { imageUrl, attachmentFocalPoint } = useSelect(
            (select) => {
                let mediaUrl = null;
                let attFocal = null;
                if (id) {
                    const media = select(coreStore).getEntityRecord('postType', 'attachment', parseInt(id, 10));
                    if (media) {
                        mediaUrl = media.source_url || null;
                        attFocal = media.sleak_focal_point || null;
                    }
                }
                if (!mediaUrl && url) {
                    mediaUrl = url;
                }
                return { imageUrl: mediaUrl, attachmentFocalPoint: attFocal };
            },
            [id, url]
        );

        const hasImage = !!imageUrl;
        const value = resolveFocalPoint(focalPoint, attachmentFocalPoint);

        const onChange = (newValue) => {
            setAttributes({ focalPoint: newValue });
        };

        return (
            <>
                <BlockEdit {...props} />
                {hasImage && (
                    <InspectorControls>
                        <PanelBody
                            title={__('Focal point', 'sleak')}
                            initialOpen={true}
                        >
                            <FocalPointPicker
                                url={imageUrl}
                                value={value}
                                onChange={onChange}
                                onDrag={onChange}
                                onDragStart={onChange}
                                onDragEnd={onChange}
                            />
                        </PanelBody>
                    </InspectorControls>
                )}
            </>
        );
    };
}, 'withFocalPointPicker');

/**
 * Apply focal point to image block editor preview via BlockListBlock wrapper.
 */
const withFocalPointPreview = createHigherOrderComponent((BlockListBlock) => {
    return (props) => {
        const blockName = props.block?.name ?? props.name;
        if (blockName !== 'core/image') {
            return <BlockListBlock {...props} />;
        }

        const attributes = props.block?.attributes ?? props.attributes ?? {};
        const { id, url, focalPoint, sizeSlug, className } = attributes;

        const { focalPoint: resolvedFocalPoint } = useSelect(
            (select) => {
                let attFocal = null;
                if (id) {
                    const media = select(coreStore).getEntityRecord('postType', 'attachment', parseInt(id, 10));
                    attFocal = media?.sleak_focal_point || null;
                }
                const fp = resolveFocalPoint(focalPoint, attFocal);
                return { focalPoint: fp };
            },
            [id, url, focalPoint]
        );

        const x = resolvedFocalPoint?.x ?? 0.5;
        const y = resolvedFocalPoint?.y ?? 0.5;

        const hasSizeFull = sizeSlug === 'full';
        const hasRounded = (className || '').includes('is-style-rounded');

        const wrapperClasses = [
            props.wrapperProps?.className,
            '[&_img]:object-cover',
            '[&_img]:object-[calc(var(--focal-x)*100%)_calc(var(--focal-y)*100%)]',
            hasSizeFull && '[&_img]:w-full [&_img]:h-full',
            hasRounded && '[&_img]:rounded-large',
        ].filter(Boolean).join(' ');

        return (
            <BlockListBlock
                {...props}
                wrapperProps={{
                    ...props.wrapperProps,
                    className: wrapperClasses,
                    style: {
                        ...props.wrapperProps?.style,
                        '--focal-x': x,
                        '--focal-y': y,
                    },
                }}
            />
        );
    };
}, 'withFocalPointPreview');

addFilter(
    'blocks.registerBlockType',
    'sleak/image-focal-point-attribute',
    addFocalPointAttribute
);

addFilter(
    'editor.BlockEdit',
    'sleak/image-focal-point-picker',
    withFocalPointPicker
);

addFilter(
    'editor.BlockListBlock',
    'sleak/image-focal-point-preview',
    withFocalPointPreview
);
