import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { AccordionItem } from '@sprout/components';

export default function Edit({ attributes, setAttributes, context }) {
    const { title, open, boxed } = attributes;
    const blockProps = useBlockProps();
    const instanceId = useInstanceId(Edit, 'accordion-item');

    const template = [
        ['core/paragraph', { placeholder: 'Accordion item content...' }]
    ];

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Accordion Item Settings', 'sleak')} initialOpen={true}>
                    <ToggleControl
                        label={__('Open by default', 'sleak')}
                        checked={open}
                        onChange={(value) => setAttributes({ open: value })}
                        help={__('Whether this item should be expanded when the page loads.', 'sleak')}
                    />
                    <ToggleControl
                        label={__('Boxed style', 'sleak')}
                        checked={boxed}
                        onChange={(value) => setAttributes({ boxed: value })}
                        help={__('Render item with boxed styling (borders, background).', 'sleak')}
                    />
                </PanelBody>
            </InspectorControls>

            <AccordionItem
                title={title}
                open={open}
                boxed={boxed}
                faq={context?.['sleak/accordionFaq'] ?? false}
                instanceId={instanceId}
                blockProps={blockProps}
                editable
                setAttributes={setAttributes}
            >
                <InnerBlocks
                    template={template}
                    allowedBlocks={['core/paragraph', 'core/heading', 'core/list', 'core/image', 'core/quote', 'core/embed', 'core/table', 'core/gallery', 'core/video', 'sleak/alert', 'sleak/button', 'sleak/buttons']}
                />
            </AccordionItem>
        </>
    );
}
