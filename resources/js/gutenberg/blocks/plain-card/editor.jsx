/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    useSettings,
} from '@wordpress/block-editor';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
} from '@wordpress/components';

import { PlainCard } from '@parity/components';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';

export default function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps();
    const { themeColor, theme, size, dark } = attributes;

    // Get Gutenberg's theme color palette
    const [wpColorPalette = []] = useSettings('color.palette');

    // Map WordPress color slugs to plain card themeColor values (sync with Laravel PlainCard component)
    const colorSlugMapping = {
        'brand-primary-subtle': 'primary',
        'brand-secondary-subtle': 'secondary',
        'brand-success-subtle': 'success',
        'brand-warning-subtle': 'warning',
        'brand-error-subtle': 'danger',
        'brand-info-subtle': 'info',
        'bg-inverse': 'dark-gray',
        'bg-subtle': 'gray',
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
