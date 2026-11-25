import {
    useBlockProps,
    InnerBlocks,
    InspectorControls,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { PanelBody, ToggleControl, TextControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { Accordion } from '@parity/components';

const ALLOWED_BLOCKS = ['sleak/accordion-item'];

const template = [
    ['sleak/accordion-item', { title: __('Accordion Item', 'sleak') }]
];

export default function Edit({ attributes, setAttributes }) {
    const { single, className, faq, boxed } = attributes;
    const instanceId = useInstanceId(Edit, 'accordion');
    const blockProps = useBlockProps();

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Accordion Settings', 'sleak')} initialOpen={true}>
                    <ToggleControl
                        label={__('Single item open only', 'sleak')}
                        checked={single}
                        onChange={(value) => setAttributes({ single: value })}
                        help={__('When enabled, only one accordion item can be open at a time.', 'sleak')}
                    />
                    <ToggleControl
                        label={__('Boxed', 'sleak')}
                        checked={boxed !== false}
                        onChange={(value) => setAttributes({ boxed: value })}
                        help={__('Borders and background on every item. Turn off for a plain list.', 'sleak')}
                    />
                    <ToggleControl
                        label={__('Render as FAQ', 'sleak')}
                        checked={faq}
                        onChange={(value) => setAttributes({ faq: value })}
                        help={__('Add FAQ schema markup for search engine rich results. Only enable for Q&A content.', 'sleak')}
                    />
                    <TextControl
                        label={__('Additional CSS class', 'sleak')}
                        value={className || ''}
                        onChange={(value) => setAttributes({ className: value })}
                        help={__('Add custom CSS classes to the accordion wrapper.', 'sleak')}
                    />
                </PanelBody>
            </InspectorControls>

            <Accordion
                single={single}
                faq={faq}
                instanceId={instanceId}
                className={className}
                blockProps={blockProps}
            >
                <InnerBlocks
                    allowedBlocks={ALLOWED_BLOCKS}
                    template={template}
                    templateLock={false}
                />
                <div className="mt-3">
                    <InnerBlocks.ButtonBlockAppender />
                </div>
            </Accordion>
        </>
    );
}
