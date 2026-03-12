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
import { Buttons } from '@gutenberg/components';

const ALLOWED_BLOCKS = ['sleak/button'];

const template = [
    ['sleak/button']
];

export default function Edit({ attributes, setAttributes }) {
    const { wrap, gap, verticalAlign, justify } = attributes;
    const blockProps = useBlockProps();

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
                        value={gap}
                        options={[
                            { label: '1', value: '1' },
                            { label: '2', value: '2' },
                            { label: '3', value: '3' },
                            { label: '4', value: '4' },
                            { label: '5', value: '5' },
                        ]}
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
                    allowedBlocks={ALLOWED_BLOCKS}
                    template={template}
                    templateLock={false}
                />
            </Buttons>
        </>
    );
}
