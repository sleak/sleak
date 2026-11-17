/**
 * WordPress dependencies
 */
import {
    useBlockProps,
    InnerBlocks,
    InspectorControls,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { PanelBody, SelectControl } from '@wordpress/components';

/**
 * Internal dependencies
 */
import { GAP_OPTIONS, gapValue, getGapClass } from '@gutenberg/utilities/gapClasses.js';

const TEMPLATE = [['core/paragraph']];

export default function Edit({ attributes, setAttributes }) {
    const { gap } = attributes;
    const blockProps = useBlockProps({
        className: `flex flex-col ${getGapClass(gap)}`,
    });

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Stack settings', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Gap', 'sleak')}
                        value={gapValue(gap)}
                        options={GAP_OPTIONS}
                        onChange={(value) => setAttributes({ gap: value })}
                    />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps}>
                <InnerBlocks template={TEMPLATE} templateLock={false} />
            </div>
        </>
    );
}
