/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, useSettings } from '@wordpress/block-editor';
import { 
    PanelBody, 
    SelectControl, 
    ToggleControl, 
    TextControl,
    ColorPalette
} from '@wordpress/components';
import IconToolbar from './toolbar';
import { Icon as SvgIcon, getIcon } from '@gutenberg/utilities/icons.jsx';
import { Icon } from '@parity/components';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        iconName,
        size = 'md',
        variant = 'plain',
        color = 'neutral',
        pill = false,
        cursor = '',
        element = 'div',
        link = {},
        class: customClass = ''
    } = attributes;

    const blockProps = useBlockProps();
    const selectedIcon = iconName ? getIcon(iconName) : null;
    const isLink = (link?.href || link?.url) ? true : false;

    // Check if element should be link
    const actualElement = isLink ? 'a' : element;

    const normalizedAttributes = {
        ...attributes,
        variant: variant || 'plain',
        color: color || 'neutral',
        pill: Boolean(pill),
        element: actualElement,
    };

    // Get Gutenberg's theme color palette
    const [wpColorPalette = []] = useSettings('color.palette');
    
    const colorSlugMapping = {
        'brand-primary': 'primary',
        'brand-secondary': 'secondary',
        'brand-success': 'success',
        'brand-warning': 'warning',
        'brand-error': 'danger',
        'text-primary': 'neutral',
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
        if (!value || value === 'neutral') {
            const text = iconColorPalette.find(c => c.wpSlug === 'text-primary');

            return text ? text.color : null;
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
                        label={__('Variant', 'sleak')}
                        value={variant}
                        options={[
                            { label: __('Plain', 'sleak'), value: 'plain' },
                            { label: __('Soft', 'sleak'), value: 'soft' },
                            { label: __('Outline', 'sleak'), value: 'outline' }
                        ]}
                        onChange={(value) => setAttributes({ variant: value })}
                    />

                    {variant !== 'plain' && (
                        <>
                            <div style={{ marginBottom: '1rem' }}>
                                <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                                    {__('Color', 'sleak')}
                                </label>
                                
                                <ColorPalette
                                    colors={iconColorPalette.map(({ name, color }) => ({ name, color }))}
                                    value={getColorFromValue(color)}
                                    onChange={(swatch) => {
                                        if (!swatch) {
                                            setAttributes({ color: 'neutral' });
                                        } else {
                                            const value = getColorValue(swatch);
                                            setAttributes({ color: value || 'neutral' });
                                        }
                                    }}
                                    clearable={true}
                                />
                            </div>

                            <ToggleControl
                                label={__('Pill', 'sleak')}
                                checked={Boolean(pill)}
                                onChange={(value) => setAttributes({ pill: Boolean(value) })}
                            />
                        </>
                    )}

                    <SelectControl
                        label={__('Cursor', 'sleak')}
                        value={cursor}
                        options={[
                            { label: __('Default', 'sleak'), value: '' },
                            { label: __('Pointer', 'sleak'), value: 'pointer' },
                            { label: __('Not Allowed', 'sleak'), value: 'not-allowed' },
                            { label: __('Wait', 'sleak'), value: 'wait' },
                            { label: __('Grab', 'sleak'), value: 'grab' },
                            { label: __('Grabbing', 'sleak'), value: 'grabbing' }
                        ]}
                        onChange={(value) => setAttributes({ cursor: value })}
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
                                    link: {
                                        href: '',
                                        title: '',
                                        ariaLabel: '',
                                        target: '',
                                        rel: '',
                                        download: ''
                                    }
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

            <Icon {...normalizedAttributes} blockProps={blockProps} className={customClass || undefined}>
                {selectedIcon ? (
                    <SvgIcon name={selectedIcon.name} className="w-full h-full" />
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
            </Icon>
        </>
    );
}

