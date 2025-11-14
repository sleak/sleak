/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, useSetting } from '@wordpress/block-editor';
import { 
    PanelBody, 
    SelectControl, 
    ToggleControl, 
    TextControl,
    ColorPalette
} from '@wordpress/components';
import { getIconAttributes } from './attributes';
import IconToolbar from './toolbar';
import { Icon, getIcon } from '../../utilities/icons.jsx';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        iconName,
        size = 'md',
        type = false,
        theme = false,
        pill = false,
        cursor = false,
        rotate = false,
        element = 'div',
        link = {},
        class: customClass = ''
    } = attributes;

    const blockProps = useBlockProps();
    
    const config = window.componentConfig?.icon || {};
    const commonConfig = window.componentConfig?.common || {};
    
    const { TagName, iconAttributes, innerDivClasses } = getIconAttributes(attributes, config, commonConfig);

    const selectedIcon = iconName ? getIcon(iconName) : null;
    const isLink = (link?.href || link?.url) ? true : false;

    // Check if element should be link
    const actualElement = isLink ? 'a' : element;

    // Get Gutenberg's theme color palette
    const wpColorPalette = useSetting('color.palette') || [];
    
    // Map WordPress color slugs to icon theme values
    // Only show primary-500, secondary-500, green-500, red-500, yellow-500, gray-900
    const colorSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'red-500': 'danger',
        'yellow-500': 'warning',
        'gray-900': null, // null means default/empty
    };
    
    // Filter and map WordPress palette to icon colors
    const iconColorPalette = Object.keys(colorSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find(c => c.slug === wpSlug);
            if (!wpColor) return null;
            
            return {
                name: wpColor.name,
                slug: colorSlugMapping[wpSlug], // Map to icon theme value (or null for default)
                color: wpColor.color,
                wpSlug: wpSlug // Keep original for reference
            };
        })
        .filter(Boolean); // Remove null entries

    // Helper function to get icon theme value from selected color hex
    const getColorValue = (selectedColor) => {
        if (!selectedColor) return null;
        
        // Find color match in our mapped palette
        const colorObj = iconColorPalette.find(c => c.color === selectedColor);

        return colorObj ? colorObj.slug : null; // Returns icon theme value or null for default
    };

    // Helper function to get color hex from icon theme value
    const getColorFromValue = (value) => {
        if (!value) {
            // Return gray-900 color for default/empty
            const gray900 = iconColorPalette.find(c => c.wpSlug === 'gray-900');

            return gray900 ? gray900.color : null;
        }
        
        // Find by mapped slug (icon theme value)
        const colorObj = iconColorPalette.find(c => c.slug === value);
        return colorObj ? colorObj.color : null;
    };

    return (
        <>
            <IconToolbar attributes={attributes} setAttributes={setAttributes} />

            <InspectorControls>
                <PanelBody title={__('Icon Settings', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Size', 'sleak')}
                        value={size}
                        options={[
                            { label: __('Extra Small', 'sleak'), value: 'xs' },
                            { label: __('Small', 'sleak'), value: 'sm' },
                            { label: __('Medium', 'sleak'), value: 'md' },
                            { label: __('Large', 'sleak'), value: 'lg' },
                            { label: __('Extra Large', 'sleak'), value: 'xl' }
                        ]}
                        onChange={(value) => setAttributes({ size: value })}
                    />

                    <SelectControl
                        label={__('Type', 'sleak')}
                        value={type || ''}
                        options={[
                            { label: __('Default', 'sleak'), value: '' },
                            { label: __('Boxed', 'sleak'), value: 'boxed' }
                        ]}
                        onChange={(value) => setAttributes({ type: value || false })}
                    />

                    {type === 'boxed' && (
                        <>
                            <div style={{ marginBottom: '1rem' }}>
                                <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                                    {__('Theme', 'sleak')}
                                </label>
                                
                                <ColorPalette
                                    colors={iconColorPalette.map(({ name, color }) => ({ name, color }))}
                                    value={getColorFromValue(theme)}
                                    onChange={(color) => {
                                        if (!color) {
                                            // Explicitly set to null when cleared
                                            setAttributes({ theme: null });
                                        } else {
                                            const value = getColorValue(color);
                                            setAttributes({ theme: value || null });
                                        }
                                    }}
                                    clearable={true}
                                />
                            </div>

                            <ToggleControl
                                label={__('Pill', 'sleak')}
                                checked={pill}
                                onChange={(value) => setAttributes({ pill: value })}
                            />
                        </>
                    )}

                    <SelectControl
                        label={__('Cursor', 'sleak')}
                        value={cursor || ''}
                        options={[
                            { label: __('Default', 'sleak'), value: '' },
                            { label: __('Pointer', 'sleak'), value: 'pointer' },
                            { label: __('Not Allowed', 'sleak'), value: 'not-allowed' },
                            { label: __('Wait', 'sleak'), value: 'wait' },
                            { label: __('Grab', 'sleak'), value: 'grab' },
                            { label: __('Grabbing', 'sleak'), value: 'grabbing' }
                        ]}
                        onChange={(value) => setAttributes({ cursor: value || false })}
                    />

                    <SelectControl
                        label={__('Rotate', 'sleak')}
                        value={rotate || ''}
                        options={[
                            { label: __('None', 'sleak'), value: '' },
                            { label: __('0°', 'sleak'), value: '0' },
                            { label: __('90°', 'sleak'), value: '90' },
                            { label: __('180°', 'sleak'), value: '180' },
                            { label: __('270°', 'sleak'), value: '270' },
                            { label: __('360°', 'sleak'), value: '360' }
                        ]}
                        onChange={(value) => setAttributes({ rotate: value || false })}
                    />

                    <SelectControl
                        label={__('Element', 'sleak')}
                        value={actualElement}
                        options={[
                            { label: __('Div', 'sleak'), value: 'div' },
                            { label: __('Link', 'sleak'), value: 'a' }
                        ]}
                        onChange={(value) => {
                            if (value === 'a' && !isLink) {
                                setAttributes({ 
                                    element: value,
                                    link: { href: '', title: '', target: '', rel: '', download: '' }
                                });
                            } else {
                                setAttributes({ element: value });
                            }
                        }}
                    />


                    <TextControl
                        label={__('Custom Class', 'sleak')}
                        value={customClass}
                        onChange={(value) => setAttributes({ class: value })}
                        help={__('Add custom CSS classes', 'sleak')}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <TagName {...iconAttributes}>
                    <div className={innerDivClasses}>
                        {selectedIcon ? (
                            <Icon name={selectedIcon.name} className="w-full h-full" />
                        ) : (
                            <div style={{
                                width: '100%',
                                height: '100%',
                                display: 'flex',
                                alignItems: 'center',
                                justifyContent: 'center',
                                backgroundColor: '#f0f0f0',
                                borderRadius: '4px',
                                color: '#999'
                            }}>
                                <span style={{ fontSize: '1.2em' }}>?</span>
                            </div>
                        )}
                    </div>
                </TagName>
            </div>
        </>
    );
}

