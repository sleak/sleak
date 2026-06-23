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
import IconToolbar from './toolbar';
import { Icon as SvgIcon, getIcon } from '@gutenberg/utilities/icons.jsx';
import { Icon as DslIcon } from '@sprout/components';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        iconName,
        size = 'md',
        type = 'default',
        theme = 'default',
        pill = 'false',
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
        type: type || 'default',
        theme: theme || 'default',
        pill: pill === true || pill === 'true' ? 'true' : 'false',
        element: actualElement,
    };

    // Get Gutenberg's theme color palette
    const wpColorPalette = useSetting('color.palette') || [];
    
    // Map WordPress color slugs to icon theme values (sync with Laravel Icon component)
    // primary, secondary, success, warning, danger, default
    const colorSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'orange-500': 'warning',
        'red-500': 'danger',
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
        if (!value || value === 'default') {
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
                        value={type}
                        options={[
                            { label: __('Default', 'sleak'), value: 'default' },
                            { label: __('Boxed', 'sleak'), value: 'boxed' }
                        ]}
                        onChange={(value) => setAttributes({ type: value })}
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
                                            setAttributes({ theme: 'default' });
                                        } else {
                                            const value = getColorValue(color);
                                            setAttributes({ theme: value || 'default' });
                                        }
                                    }}
                                    clearable={true}
                                />
                            </div>

                            <ToggleControl
                                label={__('Pill', 'sleak')}
                                checked={pill === 'true' || pill === true}
                                onChange={(value) => setAttributes({ pill: value ? 'true' : 'false' })}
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

            <DslIcon {...normalizedAttributes} blockProps={blockProps} className={customClass || undefined}>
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
            </DslIcon>
        </>
    );
}

