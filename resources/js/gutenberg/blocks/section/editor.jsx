/**
 * WordPress dependencies
 */
import {
    useBlockProps,
    InspectorControls,
    BlockControls,
    JustifyContentControl,
    BlockVerticalAlignmentToolbar,
    AlignmentToolbar,
    MediaUpload,
    MediaUploadCheck,
    useSettings
} from '@wordpress/block-editor';

import { __ } from '@wordpress/i18n';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
    RangeControl,
    Button,
    ResponsiveWrapper,
    TextControl,
    FocalPointPicker
} from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { InnerBlocks } from '@wordpress/block-editor';
import { Section, Container } from '@parity/components';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';

// Define the template for the section block
const TEMPLATE = [
    ['sleak/grid']
];

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps();

    const {
        backgroundImage,
        verticalAlign,
        justify,
        textAlign,
        id,
        size,
        containerSize,
        noHorizontalPadding,
        noVerticalSpacing,
        verticalSpacing,
        fullHeight,
        fullHeightRespectHeader,
        minHeight,
        minHeightSm,
        minHeightMd,
        minHeightLg,
        minHeightXl,
        dark,
        themeColor,
        backgroundPosition,
        backgroundSize,
        backgroundRepeat,
        overlay,
        backgroundFocalPoint,
    } = attributes;

    const imageObject = useSelect((select) => {
        if (!backgroundImage) return null;
        return select(coreStore).getEntityRecord('postType', 'attachment', parseInt(backgroundImage));
    }, [backgroundImage]);

    const DEFAULT_FOCAL_POINT = { x: 0.5, y: 0.5 };
    const attachmentFocalPoint = imageObject?.sleak_focal_point ?? null;
    const resolvedFocalPoint =
        backgroundFocalPoint && typeof backgroundFocalPoint.x === 'number' && typeof backgroundFocalPoint.y === 'number'
            ? backgroundFocalPoint
            : attachmentFocalPoint && typeof attachmentFocalPoint.x === 'number' && typeof attachmentFocalPoint.y === 'number'
                ? attachmentFocalPoint
                : DEFAULT_FOCAL_POINT;

    const presets = window.parity?.config?.presets || {};

    // Normalize attributes: replace backgroundImage ID with URL for style resolution
    const normalizedAttributes = { ...attributes };
    if (normalizedAttributes.backgroundImage && imageObject) {
        normalizedAttributes.backgroundImage = imageObject.source_url;
    }
    if (imageObject && (backgroundFocalPoint || attachmentFocalPoint)) {
        const fp = resolvedFocalPoint;
        normalizedAttributes.backgroundPosition = `${Math.round((fp.x ?? 0.5) * 100)}% ${Math.round((fp.y ?? 0.5) * 100)}%`;
    }

    // Container-only block props — match render.php (Section wraps Container).
    const {
        containerSize: sectionContainerSize,
        noHorizontalPadding: sectionNoHorizontalPadding,
        textAlign: sectionTextAlign,
        verticalSpacing: sectionVerticalSpacing,
        noVerticalSpacing: sectionNoVerticalSpacing,
        dark: sectionDark,
        ...sectionProps
    } = normalizedAttributes;

    // Get Gutenberg's theme color palette
    const [wpColorPalette = []] = useSettings('color.palette');

    // Map WordPress color slugs to section themeColor values (sync with Laravel Section component)
    // One WP slug per section value to avoid duplicate React keys
    const colorSlugMapping = {
        'primary-100': 'primary',
        'primary-700': 'primary-dark',
        'secondary-100': 'secondary',
        'secondary-700': 'secondary-dark',
        'green-100': 'success',
        'green-700': 'success-dark',
        'orange-100': 'warning',
        'orange-700': 'warning-dark',
        'red-100': 'danger',
        'red-700': 'danger-dark',
        'gray-900': 'dark-gray',
        'gray-100': 'gray',
    };

    // Filter and map WordPress palette to section colors
    const sectionColorPalette = Object.keys(colorSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find(c => c.slug === wpSlug);
            if (!wpColor) return null;

            return {
                name: wpColor.name,
                slug: colorSlugMapping[wpSlug], // Map to section color value
                color: wpColor.color,
                wpSlug: wpSlug // Keep original for reference
            };
        })
        .filter(Boolean); // Remove null entries

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={verticalAlign}
                    onChange={(verticalAlign) => setAttributes({ verticalAlign })}
                />
                <JustifyContentControl
                    value={justify}
                    onChange={(justify) => setAttributes({ justify })}
                />
                <AlignmentToolbar
                    value={textAlign}
                    onChange={(textAlign) => setAttributes({ textAlign })}
                />
            </BlockControls>

            <InspectorControls>
                <PanelBody title={__('General Settings', 'sleak')} initialOpen={true}>
                    <div style={{ marginBottom: '1rem' }}>
                        <TextControl
                            label={__('Anchor ID', 'sleak')}
                            value={id || ''}
                            onChange={(value) => setAttributes({ id: value })}
                            help={__('Add an ID for anchor links (e.g., #section-1)', 'sleak')}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Size', 'sleak')}
                            value={size || 'md'}
                            options={[
                                { label: 'None', value: 'none' },
                                { label: 'Extra Small', value: 'xs' },
                                { label: 'Small', value: 'sm' },
                                { label: 'Medium', value: 'md' },
                                { label: 'Large', value: 'lg' },
                                { label: 'Extra Large', value: 'xl' },
                                { label: '2XL', value: '2xl' },
                            ]}
                            onChange={(value) => setAttributes({ size: value })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Container Size', 'sleak')}
                            value={containerSize || '7xl'}
                            options={[
                                { label: 'Extra Small', value: 'xs' },
                                { label: 'Small', value: 'sm' },
                                { label: 'Medium', value: 'md' },
                                { label: 'Large', value: 'lg' },
                                { label: 'Extra Large', value: 'xl' },
                                { label: '2XL', value: '2xl' },
                                { label: '3XL', value: '3xl' },
                                { label: '4XL', value: '4xl' },
                                { label: '5XL', value: '5xl' },
                                { label: '6XL', value: '6xl' },
                                { label: '7XL', value: '7xl' },
                                { label: '8XL', value: '8xl' },
                                { label: '9XL', value: '9xl' },
                            ]}
                            onChange={(value) => setAttributes({ containerSize: value })}
                        />

                        <ToggleControl
                            label={__('No horizontal padding', 'sleak')}
                            checked={noHorizontalPadding}
                            onChange={(value) => setAttributes({ noHorizontalPadding: value })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <ToggleControl
                            label={__('No Vertical Spacing', 'sleak')}
                            checked={noVerticalSpacing}
                            onChange={(value) => setAttributes({ noVerticalSpacing: value })}
                        />

                        {!noVerticalSpacing && (
                            <RangeControl
                                label={__('Vertical Spacing', 'sleak')}
                                value={verticalSpacing}
                                onChange={(value) => setAttributes({ verticalSpacing: value })}
                                min={0}
                                max={12}
                            />
                        )}
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <ToggleControl
                            label={__('Full Height', 'sleak')}
                            checked={fullHeight}
                            onChange={(value) => setAttributes({ fullHeight: value })}
                        />

                        {fullHeight && (
                            <ToggleControl
                                label={__('Respect Header', 'sleak')}
                                checked={fullHeightRespectHeader}
                                onChange={(value) => setAttributes({ fullHeightRespectHeader: value })}
                            />
                        )}
                    </div>
                </PanelBody>

                {!fullHeight && (
                    <PanelBody title={__('Min Height', 'sleak')} initialOpen={false}>
                        <div style={{ marginBottom: '1rem' }}>
                            <SelectControl
                                label={__('Min Height', 'sleak')}
                                value={minHeight || ''}
                                options={[
                                    { label: __('None', 'sleak'), value: '' },
                                    ...Object.keys(presets.minHeight?.base || {}).map((key) => ({
                                        label: key,
                                        value: key
                                    }))
                                ]}
                                onChange={(value) => setAttributes({ minHeight: value || null })}
                            />
                        </div>
                        <div style={{ marginBottom: '1rem' }}>
                            <SelectControl
                                label={__('Min Height (Small)', 'sleak')}
                                value={minHeightSm || ''}
                                options={[
                                    { label: __('None', 'sleak'), value: '' },
                                    ...Object.keys(presets.minHeight?.base || {}).map((key) => ({
                                        label: key,
                                        value: key
                                    }))
                                ]}
                                onChange={(value) => setAttributes({ minHeightSm: value || null })}
                            />
                        </div>
                        <div style={{ marginBottom: '1rem' }}>
                            <SelectControl
                                label={__('Min Height (Medium)', 'sleak')}
                                value={minHeightMd || ''}
                                options={[
                                    { label: __('None', 'sleak'), value: '' },
                                    ...Object.keys(presets.minHeight?.base || {}).map((key) => ({
                                        label: key,
                                        value: key
                                    }))
                                ]}
                                onChange={(value) => setAttributes({ minHeightMd: value || null })}
                            />
                        </div>
                        <div style={{ marginBottom: '1rem' }}>
                            <SelectControl
                                label={__('Min Height (Large)', 'sleak')}
                                value={minHeightLg || ''}
                                options={[
                                    { label: __('None', 'sleak'), value: '' },
                                    ...Object.keys(presets.minHeight?.base || {}).map((key) => ({
                                        label: key,
                                        value: key
                                    }))
                                ]}
                                onChange={(value) => setAttributes({ minHeightLg: value || null })}
                            />
                        </div>
                        <div style={{ marginBottom: '1rem' }}>
                            <SelectControl
                                label={__('Min Height (Extra Large)', 'sleak')}
                                value={minHeightXl || ''}
                                options={[
                                    { label: __('None', 'sleak'), value: '' },
                                    ...Object.keys(presets.minHeight?.base || {}).map((key) => ({
                                        label: key,
                                        value: key
                                    }))
                                ]}
                                onChange={(value) => setAttributes({ minHeightXl: value || null })}
                            />
                        </div>
                    </PanelBody>
                )}

                <PanelBody title={__('Background Settings', 'sleak')} initialOpen={true}>
                    <div style={{ marginBottom: '1rem' }}>
                        <ToggleControl
                            label={__('Dark Mode', 'sleak')}
                            checked={dark}
                            onChange={(value) => setAttributes({ dark: value })}
                        />
                    </div>

                    {!backgroundImage && (
                        <div style={{ marginBottom: '1rem' }}>
                            <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                                {__('Background Color', 'sleak')}
                            </label>
                            
                            <CircleSwatchPicker
                                options={sectionColorPalette}
                                value={themeColor}
                                onChange={(newValue) => setAttributes({ themeColor: newValue })}
                            />
                        </div>
                    )}

                    <MediaUploadCheck>
                        <MediaUpload
                            onSelect={(media) => setAttributes({ backgroundImage: media.id })}
                            allowedTypes={['image']}
                            value={backgroundImage}
                            render={({ open }) => (
                                <div className="editor-post-featured-image" style={{ marginBottom: '1rem' }}>
                                    {!backgroundImage && (
                                        <Button
                                            onClick={open}
                                            className="editor-post-featured-image__toggle"
                                            variant="primary"
                                        >
                                            {__('Set background image', 'sleak')}
                                        </Button>
                                    )}
                                    {imageObject && (
                                        <div className="editor-post-featured-image__preview" style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem', padding: '1rem' }}>
                                            <div style={{
                                                border: '1px solid #ddd',
                                                borderRadius: '2px',
                                                overflow: 'hidden',
                                                marginBottom: '0.5rem'
                                            }}>
                                                <ResponsiveWrapper
                                                    naturalWidth={imageObject.media_details.width}
                                                    naturalHeight={imageObject.media_details.height}
                                                >
                                                    <img
                                                        src={imageObject.source_url}
                                                        alt=""
                                                        style={{
                                                            display: 'block',
                                                            maxWidth: '100%',
                                                            height: 'auto'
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
                                                    onClick={() => setAttributes({ backgroundImage: null })}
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

                    {imageObject && (
                        <>
                            {backgroundImage && (
                                <div style={{ marginBottom: '1rem' }}>
                                    <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>{__('Background Focal Point', 'sleak')}</label>
                                    
                                    <FocalPointPicker
                                        url={imageObject.source_url}
                                        value={resolvedFocalPoint}
                                        onChange={(value) => setAttributes({ backgroundFocalPoint: value })}
                                        onDrag={(value) => setAttributes({ backgroundFocalPoint: value })}
                                        onDragStart={(value) => setAttributes({ backgroundFocalPoint: value })}
                                        onDragEnd={(value) => setAttributes({ backgroundFocalPoint: value })}
                                    />

                                    <p className="components-base-control__help" style={{ marginTop: '0.5rem' }}>
                                        {__('Set the focal point for the background image. This controls which part of the image is prioritized when cropped.', 'sleak')}
                                    </p>
                                </div>
                            )}

                            <SelectControl
                                label={__('Background Size', 'sleak')}
                                value={backgroundSize}
                                options={[
                                    { label: 'Cover', value: 'cover' },
                                    { label: 'Contain', value: 'contain' },
                                    { label: 'Auto', value: 'auto' },
                                ]}
                                onChange={(value) => setAttributes({ backgroundSize: value })}
                            />

                            <SelectControl
                                label={__('Background Repeat', 'sleak')}
                                value={backgroundRepeat}
                                options={[
                                    { label: 'No Repeat', value: 'no-repeat' },
                                    { label: 'Repeat', value: 'repeat' },
                                    { label: 'Repeat X', value: 'repeat-x' },
                                    { label: 'Repeat Y', value: 'repeat-y' },
                                ]}
                                onChange={(value) => setAttributes({ backgroundRepeat: value })}
                            />

                            <SelectControl
                                label={__('Overlay', 'sleak')}
                                value={overlay}
                                options={[
                                    { label: 'No overlay', value: '' },
                                    { label: 'Default', value: 'default' },
                                    { label: 'Top', value: 'top' },
                                    { label: 'Bottom', value: 'bottom' },
                                ]}
                                onChange={(value) => setAttributes({ overlay: value })}
                            />
                        </>
                    )}
                </PanelBody>
            </InspectorControls>

            <Section {...sectionProps} blockProps={blockProps}>
                <Container
                    size={sectionContainerSize}
                    verticalSpacing={sectionVerticalSpacing}
                    noVerticalSpacing={sectionNoVerticalSpacing}
                    noHorizontalPadding={sectionNoHorizontalPadding}
                    textAlign={sectionTextAlign}
                    className={['relative z-10', sectionDark ? 'dark' : null].filter(Boolean).join(' ')}
                >
                    <InnerBlocks template={TEMPLATE} templateLock={false} />
                </Container>
            </Section>
        </>
    );
}