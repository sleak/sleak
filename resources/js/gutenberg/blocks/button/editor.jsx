/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, useSetting } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, ColorPalette } from '@wordpress/components';
import ButtonToolbar from './toolbar';
import { Button, Icon } from '@dsl/components';
import { Icon as SvgIcon } from '@gutenberg/utilities/icons.jsx';


/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        themeType,
        themeColor,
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
    const wpColorPalette = useSetting('color.palette') || [];
    
    // Map WordPress color slugs to button color values (sync with Laravel Button component)
    // primary, secondary, success, danger, warning, default
    const colorSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'orange-500': 'warning',
        'red-500': 'danger',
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
                            { label: __('Light', 'sleak'), value: 'light' },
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