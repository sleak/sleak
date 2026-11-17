/**
 * WordPress dependencies
 */
import {
    useBlockProps,
    InnerBlocks,
    InspectorControls,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';

/**
 * Internal dependencies
 */
import { GAP_OPTIONS, gapValue, getGapClass } from '@gutenberg/utilities/gapClasses.js';

const TEMPLATE = [['core/paragraph']];

export default function Edit({ attributes, setAttributes }) {
    const { gap, wrap } = attributes;
    const wrapClass = wrap ? 'flex-wrap' : 'flex-nowrap';
    const blockProps = useBlockProps({
        className: `flex flex-row ${getGapClass(gap)} ${wrapClass}`,
    });

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Row settings', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Gap', 'sleak')}
                        value={gapValue(gap)}
                        options={GAP_OPTIONS}
                        onChange={(value) => setAttributes({ gap: value })}
                    />
                    <ToggleControl
                        label={__('Wrap', 'sleak')}
                        checked={wrap}
                        onChange={(value) => setAttributes({ wrap: value })}
                    />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps}>
                <InnerBlocks template={TEMPLATE} templateLock={false} />
            </div>
        </>
    );
}
