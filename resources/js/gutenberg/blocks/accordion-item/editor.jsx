import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { AccordionItem } from '@gutenberg/components';

export default function Edit({ attributes, setAttributes, context }) {
    const { title, open, boxed } = attributes;

    const blockProps = useBlockProps();

    const instanceId = useInstanceId(Edit, 'accordion-item');
    const baseId = `accordion-item-${instanceId}`;
    const panelId = `accordion-panel-${baseId}`;
    const triggerId = `accordion-trigger-${baseId}`;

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
                blockProps={blockProps}
                panelId={panelId}
                triggerId={triggerId}
                renderTitle={() => (
                    <RichText
                        tagName="span"
                        value={title}
                        onChange={(value) => setAttributes({ title: value })}
                        placeholder={__('Accordion item title...', 'sleak')}
                        withoutInteractiveFormatting
                    />
                )}
            >
                <InnerBlocks
                    template={template}
                    allowedBlocks={['core/paragraph', 'core/heading', 'core/list', 'core/image', 'core/quote', 'core/embed', 'core/table', 'core/gallery', 'core/video', 'sleak/alert', 'sleak/button', 'sleak/buttons']}
                />
            </AccordionItem>
        </>
    );
}
