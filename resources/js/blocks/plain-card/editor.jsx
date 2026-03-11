/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    useSetting,
} from '@wordpress/block-editor';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
} from '@wordpress/components';

import { PlainCard } from '@dsl/components';

export default function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps();
    const { themeColor, theme, size, dark } = attributes;

    // Get Gutenberg's theme color palette
    const wpColorPalette = useSetting('color.palette') || [];

    // Theme picker mapping (visual aid): use *-500 palette colors, store semantic theme key (sync with PlainCard)
    const themeSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'orange-500': 'warning',
        'red-500': 'danger',
        'blue-500': 'info',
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

    // Map WordPress color slugs to plain card themeColor values (sync with Laravel PlainCard component)
    const colorSlugMapping = {
        'primary-100': 'primary',
        'secondary-100': 'secondary',
        'green-100': 'success',
        'orange-100': 'warning',
        'red-100': 'danger',
        'blue-100': 'info',
        'gray-900': 'dark-gray',
        'gray-100': 'gray',
    };

    // Filter and map WordPress palette to plain card colors
    const cardColorPalette = Object.keys(colorSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find(c => c.slug === wpSlug);
            if (!wpColor) return null;

            return {
                name: wpColor.name,
                slug: colorSlugMapping[wpSlug], // Map to card color value
                color: wpColor.color,
                wpSlug: wpSlug // Keep original for reference
            };
        })
        .filter(Boolean); // Remove null entries

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Appearance', 'sleak')} initialOpen={true}>
                    <div style={{ marginBottom: '1rem' }}>
                        <ToggleControl
                            label={__('Dark Mode', 'sleak')}
                            checked={dark || false}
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
                            options={cardColorPalette}
                            value={themeColor}
                            onChange={(newValue) => setAttributes({ themeColor: newValue })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Size', 'sleak')}
                            value={size || 'md'}
                            options={
                                [
                                    { label: __('Small', 'sleak'), value: 'sm' },
                                    { label: __('Medium', 'sleak'), value: 'md' },
                                    { label: __('Large', 'sleak'), value: 'lg' },
                                ]
                            }
                            onChange={(value) => setAttributes({ size: value })}
                        />
                    </div>
                </PanelBody>
            </InspectorControls>

            <PlainCard
                {...attributes}
                blockProps={blockProps}
                slotConfig={{ template: [], templateLock: false }}
            />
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
