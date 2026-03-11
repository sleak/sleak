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
    useSetting
} from '@wordpress/block-editor';

import { __ } from '@wordpress/i18n';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
    RangeControl,
    Button,
    ResponsiveWrapper,
    TextControl
} from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { InnerBlocks } from '@wordpress/block-editor';
import { getSectionContainerAttributes } from './attributes';
import { Section } from '@dsl/components';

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
        theme,
        themeColor,
        backgroundPosition,
        backgroundSize,
        backgroundRepeat,
        overlay,
    } = attributes;

    const imageObject = useSelect((select) => {
        if (!backgroundImage) return null;
        return select(coreStore).getMedia(parseInt(backgroundImage));
    }, [backgroundImage]);

    const commonConfig = window.componentConfig?.common || {};
    const config = window.componentConfig?.section || {};

    // Normalize attributes: replace backgroundImage ID with URL for style resolution
    const normalizedAttributes = { ...attributes };
    if (normalizedAttributes.backgroundImage && imageObject) {
        normalizedAttributes.backgroundImage = imageObject.source_url;
    }

    // Get container attributes for inner container div
    const containerAttributes = getSectionContainerAttributes(attributes, config, commonConfig);

    // Get Gutenberg's theme color palette
    const wpColorPalette = useSetting('color.palette') || [];

    // Theme picker mapping (visual aid): use *-500 palette colors, store semantic theme key (sync with Section container)
    const themeSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'orange-500': 'warning',
        'red-500': 'danger',
    };
    // Filter and map WordPress palette to theme colors (500 variant only)
    const themePalette = Object.keys(themeSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find(c => c.slug === wpSlug);
            if (!wpColor) return null;

            return {
                name: wpColor.name,
                slug: themeSlugMapping[wpSlug], // Map to theme key
                color: wpColor.color,
                wpSlug: wpSlug
            };
        })
        .filter(Boolean);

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
                                    ...Object.keys(commonConfig.minHeight?.base || {}).map((key) => ({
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
                                    ...Object.keys(commonConfig.minHeight?.base || {}).map((key) => ({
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
                                    ...Object.keys(commonConfig.minHeight?.base || {}).map((key) => ({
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
                                    ...Object.keys(commonConfig.minHeight?.base || {}).map((key) => ({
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
                                    ...Object.keys(commonConfig.minHeight?.base || {}).map((key) => ({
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

                    <div style={{ marginBottom: '1rem' }}>
                        <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                            {__('Theme', 'sleak')}
                        </label>
                        <CircleSwatchPicker
                            options={themePalette}
                            value={theme}
                            onChange={(newValue) => setAttributes({ theme: newValue })}
                        />
                    </div>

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
                            <SelectControl
                                label={__('Background Position', 'sleak')}
                                value={backgroundPosition}
                                options={[
                                    { label: 'Center', value: 'center' },
                                    { label: 'Top', value: 'top' },
                                    { label: 'Bottom', value: 'bottom' },
                                    { label: 'Left', value: 'left' },
                                    { label: 'Right', value: 'right' },
                                    { label: 'Top Left', value: 'top left' },
                                    { label: 'Top Right', value: 'top right' },
                                    { label: 'Bottom Left', value: 'bottom left' },
                                    { label: 'Bottom Right', value: 'bottom right' },
                                ]}
                                onChange={(value) => setAttributes({ backgroundPosition: value })}
                            />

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

            <Section {...normalizedAttributes} blockProps={blockProps}>
                <div {...containerAttributes}>
                    <InnerBlocks template={TEMPLATE} templateLock={false} />
                </div>
            </Section>
        </>
    );
}


function CircleSwatchPicker({ options, value, onChange }) {
    return (
        <div style={{ display: 'flex', flexWrap: 'wrap', gap: '8px' }}>
            {options.map((opt) => {
                const isSelected = value === opt.slug;
                return (
                    <button
                        key={opt.slug}
                        type="button"
                        title={opt.name}
                        onClick={() => onChange(isSelected ? null : opt.slug)}
                        style={{
                            width: '30px',
                            height: '30px',
                            borderRadius: '9999px',
                            backgroundColor: opt.color,
                            border: isSelected ? '2px solid #000' : '1px solid rgba(0,0,0,0.2)',
                            boxSizing: 'border-box',
                            cursor: 'pointer',
                            position: 'relative',
                        }}
                    >
                        {isSelected && (
                            <span
                                style={{
                                    position: 'absolute',
                                    inset: 0,
                                    display: 'flex',
                                    alignItems: 'center',
                                    justifyContent: 'center',
                                    fontSize: '16px',
                                    lineHeight: 1,
                                    filter: 'contrast(2)',
                                    color: '#fff',
                                    textShadow: 'none',
                                }}
                            >
                                ✓
                            </span>
                        )}
                    </button>
                );
            })}
        </div>
    );
}