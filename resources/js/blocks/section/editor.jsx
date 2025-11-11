/**
 * WordPress dependencies
 */
import { 
    useBlockProps, 
    InnerBlocks, 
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
    ColorPalette,
    TextControl
} from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ClassFactory from '@utilities/classFactory';
import InlineStyleFactory from '@utilities/inlineStyleFactory';

// Define the template for the section block
const TEMPLATE = [
    ['sleak/grid']
];

/**
 * Map text align values for compatibility
 *
 * @param {string} textAlign
 * @return {string}
 */
function mapTextAlign(textAlign) {
    const mapping = {
        'left': 'start',
        'right': 'end'
    };

    return mapping[textAlign] || textAlign;
}

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps();
    
    const {
        themeColor,
        size,
        containerSize,
        fullHeight,
        fullHeightRespectHeader,
        verticalAlign,
        justify,
        backgroundImage,
        backgroundPosition,
        backgroundSize,
        backgroundRepeat,
        overlay,
        verticalSpacing,
        noVerticalSpacing,
        align,
        textAlign,
        dark = false,
        id
    } = attributes;

    const imageObject = useSelect((select) => {
        if (!backgroundImage) return null;
        return select(coreStore).getMedia(parseInt(backgroundImage));
    }, [backgroundImage]);

    const classes = new ClassFactory();

    // Base section classes
    classes.apply('relative');

    // Theme color
    if (themeColor) {
        switch (themeColor) {
            case 'primary':
                classes.apply('bg-primary-50');
                break;
            case 'secondary':
                classes.apply('bg-secondary-50');
                break;
            case 'dark':
                classes.apply('bg-gray-100 dark');
                break;
            case 'light':
                classes.apply('bg-gray-100');
                break;
        }
    }

    // Size variations (padding)
    if (size && size !== 'none') {
        switch (size) {
            case 'xs':
                classes.apply('py-4');
                break;
            case 'sm':
                classes.apply('py-6');
                break;
            case 'md':
                classes.apply('py-8');
                break;
            case 'lg':
                classes.apply('py-12');
                break;
            case 'xl':
                classes.apply('py-16');
                break;
            case '2xl':
                classes.apply('py-20');
                break;
        }
    }

    // Full height
    if (fullHeight) {
        if (fullHeightRespectHeader) {
            classes.apply('min-h-[calc(100vh-70px)]');
        } else {
            classes.apply('min-h-screen');
        }
    }

    // Justify content (for flexbox)
    if (justify) {
        switch (justify) {
            case 'start':
                classes.apply('justify-start');
                break;
            case 'center':
                classes.apply('justify-center');
                break;
            case 'end':
                classes.apply('justify-end');
                break;
            case 'between':
                classes.apply('justify-between');
                break;
            case 'around':
                classes.apply('justify-around');
                break;
            case 'evenly':
                classes.apply('justify-evenly');
                break;
        }
    }

    // Align items (vertical alignment for flexbox)
    if (verticalAlign) {
        switch (verticalAlign) {
            case 'start':
                classes.apply('items-start');
                break;
            case 'center':
                classes.apply('items-center');
                break;
            case 'bottom':
                classes.apply('items-end');
                break;
        }
    }

    if (justify || verticalAlign) {
        classes.apply('flex');
    }

    // Overlay
    if (overlay) {
        classes.apply('relative before:absolute before:inset-0 before:z-10 overflow-hidden');

        if (overlay === 'default') {
            classes.apply('before:bg-black/35 dark:before:bg-white/35');
        } else if (overlay === 'bottom') {
            classes.apply('before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35');
        } else if (overlay === 'top') {
            classes.apply('before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35');
        }
    }

    // Background image classes
    if (imageObject && backgroundImage) {
        classes.apply('bg-cover bg-center bg-no-repeat');
    }

    if (imageObject && backgroundImage || themeColor) {
        classes.apply('contrast-more:border contrast-more:border-black');
    }

    // Content width
    if (align === 'wide') {
        classes.apply('max-w-7xl mx-auto');
    }

    // No max-width class
    if (align === '') {
        classes.apply('max-w-6xl mx-auto');
    }

    // Dark mode class
    if (dark) {
        classes.apply('dark');
    }

    if (blockProps.className) {
        classes.apply(blockProps.className);
    }

    const styles = new InlineStyleFactory();

    // Generate a unique ID for this block instance
    const blockId = `section-${Math.random().toString(36).substr(2, 9)}`;

    if (imageObject && backgroundImage) {
        styles.add('--background-image-light', `url(${imageObject.source_url})`);
        styles.add('background-image', 'var(--background-image-light)');
        
        if (backgroundPosition) {
            styles.add('background-position', backgroundPosition);
        }
        
        if (backgroundSize) {
            styles.add('background-size', backgroundSize);
        }
        
        if (backgroundRepeat) {
            styles.add('background-repeat', backgroundRepeat);
        }
    }

    const containerClasses = new ClassFactory();

    // Base container classes
    containerClasses.apply('px-4 md:px-6 lg:px-8 mx-auto');

    if (overlay) {
        containerClasses.apply('relative z-10');
    }

    // Size variations (max-width)
    if (containerSize) {
        switch (containerSize) {
            case 'xs':
                containerClasses.apply('max-w-xs');
                break;
            case 'sm':
                containerClasses.apply('max-w-sm');
                break;
            case 'md':
                containerClasses.apply('max-w-md');
                break;
            case 'lg':
                containerClasses.apply('max-w-lg');
                break;
            case 'xl':
                containerClasses.apply('max-w-xl');
                break;
            case '2xl':
                containerClasses.apply('max-w-2xl');
                break;
            case '3xl':
                containerClasses.apply('max-w-3xl');
                break;
            case '4xl':
                containerClasses.apply('max-w-4xl');
                break;
            case '5xl':
                containerClasses.apply('max-w-5xl');
                break;
            case '6xl':
                containerClasses.apply('max-w-6xl');
                break;
            case '7xl':
                containerClasses.apply('max-w-7xl');
                break;
            case '8xl':
                containerClasses.apply('max-w-8xl');
                break;
        }
    }

    // Vertical spacing with space-nested-y- classes (for Gutenberg editor wrapper divs)
    if (!noVerticalSpacing && verticalSpacing !== null) {
        switch (verticalSpacing) {
            case 0:
                containerClasses.apply('space-nested-y-0');
                break;
            case 1:
                containerClasses.apply('space-nested-y-1');
                break;
            case 2:
                containerClasses.apply('space-nested-y-2');
                break;
            case 3:
                containerClasses.apply('space-nested-y-3');
                break;
            case 4:
                containerClasses.apply('space-nested-y-4');
                break;
            case 5:
                containerClasses.apply('space-nested-y-5');
                break;
            case 6:
                containerClasses.apply('space-nested-y-6');
                break;
        }
    }

    // Text alignment
    if (textAlign) {
        const mappedAlign = mapTextAlign(textAlign);
        switch (mappedAlign) {
            case 'left':
                containerClasses.apply('text-left');
                break;
            case 'center':
                containerClasses.apply('text-center');
                break;
            case 'right':
                containerClasses.apply('text-right');
                break;
            case 'justify':
                containerClasses.apply('text-justify');
                break;
            default:
                containerClasses.apply(`text-${mappedAlign}`);
        }
    }

    const updatedBlockProps = {
        ...blockProps, 
        className: `${classes.get()}`.trim(), 
        style: styles.get(),
        'data-block-id': blockId,
        ...(id && { id })
    };

    // Get Gutenberg's theme color palette
    const wpColorPalette = useSetting('color.palette') || [];
    
    // Map WordPress color slugs to section theme color values
    // Sections support: primary, secondary, dark, light
    const colorSlugMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'gray-900': 'dark', // Use gray-900 for dark theme
        'gray-100': 'light', // Use gray-100 for light theme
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

    // Helper function to get section color value from selected color hex
    const getColorValue = (selectedColor) => {
        if (!selectedColor) return null;
        
        // Find color match in our mapped palette
        const colorObj = sectionColorPalette.find(c => c.color === selectedColor);

        return colorObj ? colorObj.slug : null; // Returns section color value or null
    };

    // Helper function to get color hex from section theme color value
    const getColorFromValue = (value) => {
        if (!value) {
            return null;
        }
        
        // Find by mapped slug (section color value)
        const colorObj = sectionColorPalette.find(c => c.slug === value);
        return colorObj ? colorObj.color : null;
    };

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
                            ]}
                            onChange={(value) => setAttributes({ containerSize: value })}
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
                                max={6}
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
                            {__('Theme Color', 'sleak')}
                        </label>
                        <ColorPalette
                            colors={sectionColorPalette.map(({ name, color }) => ({ name, color }))}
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
                                            variant="secondary"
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
                                                    variant="secondary"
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

            <div {...updatedBlockProps}>
                <div className={containerClasses.get()}>
                    <InnerBlocks
                        template={TEMPLATE}
                        templateLock={false}
                    />
                </div>
            </div>
        </>
    );
}