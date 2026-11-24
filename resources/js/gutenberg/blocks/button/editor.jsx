/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, useSettings } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, ColorPalette } from '@wordpress/components';
import ButtonToolbar from './toolbar';
import { Button, Icon } from '@parity/components';
import { Icon as SvgIcon } from '@gutenberg/utilities/icons.jsx';


/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        variant,
        color,
        size,
        arrow,
        pill,
        iconName,
    } = attributes;

    // Map button size to icon size (icons smaller than direct 1:1 mapping)
    const iconSizeByButtonSize = { xs: '3xs', sm: '2xs', md: 'xs', lg: 'xs', xl: 'sm' };
    const iconSize = iconSizeByButtonSize[size] || 'xs';

    const blockProps = useBlockProps();

    // Get Gutenberg's theme color palette
    const [wpColorPalette = []] = useSettings('color.palette');
    
    // Palette slugs from theme.json, mapped to the button theme values.
    const colorSlugMapping = {
        'brand-primary': 'primary',
        'brand-secondary': 'secondary',
        'brand-success': 'success',
        'brand-warning': 'warning',
        'brand-error': 'danger',
        'text-primary': 'neutral',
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

        return colorObj ? colorObj.slug : 'neutral';
    };

    // Helper function to get color hex from button theme color value
    const getColorFromValue = (value) => {
        if (!value || value === 'neutral') {
            const text = buttonColorPalette.find(c => c.wpSlug === 'text-primary');

            return text ? text.color : null;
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
                        label={__('Variant', 'sleak')}
                        value={variant || 'solid'}
                        options={[
                            { label: __('Solid', 'sleak'), value: 'solid' },
                            { label: __('Outline', 'sleak'), value: 'outline' },
                            { label: __('Soft', 'sleak'), value: 'soft' },
                            { label: __('Ghost', 'sleak'), value: 'ghost' },
                        ]}
                        onChange={(value) => setAttributes({ variant: value })}
                    />

                    <div style={{ marginBottom: '1rem' }}>
                        <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                            {__('Color', 'sleak')}
                        </label>

                        <ColorPalette
                            colors={buttonColorPalette.map(({ name, color: swatch }) => ({ name, color: swatch }))}
                            value={getColorFromValue(color)}
                            onChange={(swatch) => {
                                setAttributes({ color: swatch ? getColorValue(swatch) : 'neutral' });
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
                        label={__('Arrow', 'sleak')}
                        checked={arrow}
                        onChange={(value) => setAttributes({ arrow: value })}
                    />

                    <ToggleControl
                        label={__('Pill', 'sleak')}
                        checked={pill || false}
                        onChange={(value) => setAttributes({ pill: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <Button
                {...attributes}
                blockProps={blockProps}
                editable
                setAttributes={setAttributes}
                icon={iconName ? <Icon size={iconSize}><SvgIcon name={iconName} /></Icon> : undefined}
            />
        </>
    );
}