/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InspectorControls, useSetting } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, ColorPalette } from '@wordpress/components';
import { getButtonAttributes } from './attributes';
import ButtonToolbar from './toolbar';

/**
 * Chevron SVG component
 */
const ChevronIcon = ({ direction = 'right' }) => {
    if (direction === 'left') {
        return (
            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        );
    }
    return (
        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"></path>
        </svg>
    );
};

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        label,
        themeType,
        themeColor,
        size,
        chevron,
        chevronDir = 'right',
        pill,
    } = attributes;

    const blockProps = useBlockProps();
    
    const config = window.componentConfig?.button || {};
    const commonConfig = window.componentConfig?.common || {};
    
    const { TagName, buttonAttributes } = getButtonAttributes(attributes, config, commonConfig);

    // Get Gutenberg's theme color palette
    const wpColorPalette = useSetting('color.palette') || [];
    
    // Map WordPress color slugs to button color values
    // Only show primary-500, secondary-500, green-500, red-500, yellow-500, gray-900
    const colorSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'red-500': 'danger',
        'yellow-500': 'warning',
        'gray-900': null, // null means default/empty
    };
    
    // Filter and map WordPress palette to button colors
    const buttonColorPalette = Object.keys(colorSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find(c => c.slug === wpSlug);
            if (!wpColor) return null;
            
            return {
                name: wpColor.name,
                slug: colorSlugMapping[wpSlug], // Map to button color value (or null for default)
                color: wpColor.color,
                wpSlug: wpSlug // Keep original for reference
            };
        })
        .filter(Boolean); // Remove null entries

    // Helper function to get button color value from selected color hex
    const getColorValue = (selectedColor) => {
        if (!selectedColor) return null;
        
        // Find color match in our mapped palette
        const colorObj = buttonColorPalette.find(c => c.color === selectedColor);

        return colorObj ? colorObj.slug : null; // Returns button color value or null for default
    };

    // Helper function to get color hex from button theme color value
    const getColorFromValue = (value) => {
        if (!value) {
            // Return gray-900 color for default/empty
            const gray900 = buttonColorPalette.find(c => c.wpSlug === 'gray-900');

            return gray900 ? gray900.color : null;
        }
        
        // Find by mapped slug (button color value)
        const colorObj = buttonColorPalette.find(c => c.slug === value);
        return colorObj ? colorObj.color : null;
    };

    return (
        <>
            <ButtonToolbar attributes={attributes} setAttributes={setAttributes} />

            <InspectorControls>
                <PanelBody title={__('Button Settings', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Theme Type', 'sleak')}
                        value={themeType}
                        options={[
                            { label: __('Solid', 'sleak'), value: 'solid' },
                            { label: __('Outline', 'sleak'), value: 'outline' }
                        ]}
                        onChange={(value) => setAttributes({ themeType: value })}
                    />

                    <div style={{ marginBottom: '1rem' }}>
                        <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                            {__('Theme Color', 'sleak')}
                        </label>
                        
                        <ColorPalette
                            colors={buttonColorPalette.map(({ name, color }) => ({ name, color }))}
                            value={getColorFromValue(themeColor)}
                            onChange={(color) => {
                                if (!color) {
                                    // Explicitly set to null when cleared
                                    setAttributes({ themeColor: null });
                                } else {
                                    const value = getColorValue(color);
                                    setAttributes({ themeColor: value || null });
                                }
                            }}
                            clearable={true}
                        />
                    </div>

                    <SelectControl
                        label={__('Size', 'sleak')}
                        value={size}
                        options={[
                            { label: __('Extra Small', 'sleak'), value: 'xs' },
                            { label: __('Small', 'sleak'), value: 'sm' },
                            { label: __('Standard', 'sleak'), value: 'md' },
                            { label: __('Large', 'sleak'), value: 'lg' },
                            { label: __('Extra Large', 'sleak'), value: 'xl' }
                        ]}
                        onChange={(value) => setAttributes({ size: value })}
                    />

                    <ToggleControl
                        label={__('Pill', 'sleak')}
                        checked={pill}
                        onChange={(value) => setAttributes({ pill: value })}
                    />

                    <ToggleControl
                        label={__('Chevron', 'sleak')}
                        checked={chevron}
                        onChange={(value) => setAttributes({ chevron: value })}
                    />
                    
                    {chevron && (
                        <SelectControl
                            label={__('Chevron Direction', 'sleak')}
                            value={chevronDir || 'right'}
                            options={[
                                { label: __('Right', 'sleak'), value: 'right' },
                                { label: __('Left', 'sleak'), value: 'left' }
                            ]}
                            onChange={(value) => setAttributes({ chevronDir: value })}
                        />
                    )}
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <TagName className={buttonAttributes.className}>
                    {chevron && chevronDir === 'left' && <ChevronIcon direction="left" />}
                    <RichText
                        value={label}
                        onChange={(value) => setAttributes({ label: value })}
                        placeholder={__('Button text...', 'sleak')}
                        allowedFormats={[]}
                    />
                    {chevron && chevronDir === 'right' && <ChevronIcon direction="right" />}
                </TagName>
            </div>
        </>
    );
}