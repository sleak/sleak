/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, useSettings } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, ColorPalette } from '@wordpress/components';
import LinkToolbar from './toolbar';
import { Link } from '@parity/components';

/**
 * Map block textAlign to Tailwind classes on the block wrapper.
 *
 * @param {string|boolean} textAlign
 * @return {string}
 */
function textAlignToClass(textAlign) {
    if (!textAlign) {
        return '';
    }

    const map = {
        left: 'text-left',
        center: 'text-center',
        right: 'text-right',
    };

    return map[textAlign] || '';
}

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        themeColor,
        size,
        arrow,
        underline,
        textAlign,
    } = attributes;

    const alignClass = textAlignToClass(textAlign);
    const alignWrapperClasses = [alignClass, textAlign ? 'w-full' : ''].filter(Boolean).join(' ');
    const blockProps = useBlockProps(
        alignWrapperClasses ? { className: alignWrapperClasses } : {}
    );

    const [wpColorPalette = []] = useSettings('color.palette');

    const colorSlugMapping = {
        'brand-primary': 'primary',
        'brand-secondary': 'secondary',
        'brand-success': 'success',
        'brand-warning': 'warning',
        'brand-error': 'danger',
        'text-primary': null,
    };

    const linkColorPalette = Object.keys(colorSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find(c => c.slug === wpSlug);
            if (!wpColor) return null;

            return {
                name: wpColor.name,
                slug: colorSlugMapping[wpSlug],
                color: wpColor.color,
                wpSlug: wpSlug,
            };
        })
        .filter(Boolean);

    const getColorValue = (selectedColor) => {
        if (!selectedColor) return null;

        const colorObj = linkColorPalette.find(c => c.color === selectedColor);

        return colorObj ? colorObj.slug : null;
    };

    const getColorFromValue = (value) => {
        if (!value) {
            const text = linkColorPalette.find(c => c.wpSlug === 'text-primary');

            return text ? text.color : null;
        }

        const colorObj = linkColorPalette.find(c => c.slug === value);
        return colorObj ? colorObj.color : null;
    };

    const hasArrow = arrow === 'left' || arrow === 'right';
    const arrowLeft = arrow === 'left';
    const arrowRight = arrow === 'right';

    const { textAlign: _textAlignOmit, className: _classNameOmit, ...linkProps } = attributes;

    return (
        <>
            <LinkToolbar attributes={attributes} setAttributes={setAttributes} />

            <InspectorControls>
                <PanelBody title={__('Link Settings', 'sleak')} initialOpen={true}>
                    <div style={{ marginBottom: '1rem' }}>
                        <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                            {__('Theme Color', 'sleak')}
                        </label>

                        <ColorPalette
                            colors={linkColorPalette.map(({ name, color }) => ({ name, color }))}
                            value={getColorFromValue(themeColor)}
                            onChange={(color) => {
                                if (!color) {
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
                            { label: __('Extra Large', 'sleak'), value: 'xl' },
                        ]}
                        onChange={(value) => setAttributes({ size: value })}
                    />

                    <SelectControl
                        label={__('Arrow', 'sleak')}
                        value={arrow || 'none'}
                        options={[
                            { label: __('None', 'sleak'), value: 'none' },
                            { label: __('Left', 'sleak'), value: 'left' },
                            { label: __('Right', 'sleak'), value: 'right' },
                        ]}
                        onChange={(value) => setAttributes({ arrow: value })}
                    />

                    <ToggleControl
                        label={__('Underline', 'sleak')}
                        checked={underline !== false}
                        onChange={(value) => setAttributes({ underline: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <Link
                    {...linkProps}
                    hasArrow={hasArrow}
                    arrowLeft={arrowLeft}
                    arrowRight={arrowRight}
                    editable
                    setAttributes={setAttributes}
                />
            </div>
        </>
    );
}
