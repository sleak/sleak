import {
    useBlockProps,
    InnerBlocks,
    InspectorControls,
    BlockControls,
    JustifyContentControl,
    BlockVerticalAlignmentToolbar,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { Buttons } from '@parity/components';
import { GAP_OPTIONS, gapValue } from '@gutenberg/utilities/gapClasses.js';

const template = [
    ['sleak/button'],
];

export default function Edit({ attributes, setAttributes }) {
    const { wrap, gap, verticalAlign, justify } = attributes;
    const blockProps = useBlockProps();

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={verticalAlign}
                    onChange={(value) => setAttributes({ verticalAlign: value })}
                />
                <JustifyContentControl
                    value={justify}
                    onChange={(value) => setAttributes({ justify: value })}
                />
            </BlockControls>
            <InspectorControls>
                <PanelBody title={__('Button Settings', 'sleak')}>
                    <ToggleControl
                        label={__('Wrap buttons', 'sleak')}
                        checked={wrap}
                        onChange={(value) => setAttributes({ wrap: value })}
                    />
                    <SelectControl
                        label={__('Gap', 'sleak')}
                        value={gapValue(gap)}
                        options={GAP_OPTIONS}
                        onChange={(value) => setAttributes({ gap: value })}
                    />
                </PanelBody>
            </InspectorControls>
            <Buttons
                wrap={wrap}
                gap={gap}
                verticalAlign={verticalAlign}
                justify={justify}
                blockProps={blockProps}
            >
                <InnerBlocks
                    template={template}
                    templateLock={false}
                />
            </Buttons>
        </>
    );
}
