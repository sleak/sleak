import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, InspectorControls, store as blockEditorStore } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { useDispatch, useSelect } from '@wordpress/data';
import { AccordionItem } from '@parity/components';

export default function Edit({ attributes, setAttributes, context, clientId }) {
    const { title, open, boxed } = attributes;
    const single = context?.['sleak/accordionSingle'] ?? false;
    const instanceId = useInstanceId(Edit, 'accordion-item');

    const { updateBlockAttributes } = useDispatch(blockEditorStore);
    const siblingClientIds = useSelect(
        (select) => {
            const { getBlockRootClientId, getBlocks } = select(blockEditorStore);
            const parentId = getBlockRootClientId(clientId);
            if (!parentId) {
                return [];
            }

            return getBlocks(parentId)
                .filter((block) => block.name === 'sleak/accordion-item' && block.clientId !== clientId)
                .map((block) => block.clientId);
        },
        [clientId]
    );

    const setOpen = (nextOpen) => {
        setAttributes({ open: nextOpen });

        if (nextOpen && single && siblingClientIds.length > 0) {
            siblingClientIds.forEach((siblingId) => {
                updateBlockAttributes(siblingId, { open: false });
            });
        }
    };

    const blockProps = useBlockProps({
        className: open ? 'is-open' : undefined,
        onClick: (event) => {
            const trigger = event.target.closest('button[aria-controls]');
            if (!trigger) {
                return;
            }

            // While open, clicks on the title RichText are for editing — not closing.
            // Closed items still open when the title is clicked.
            const inRichText = event.target.closest('[contenteditable="true"]');
            if (inRichText && open) {
                return;
            }

            event.preventDefault();
            setOpen(!open);
        },
    });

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
                        onChange={(value) => setOpen(value)}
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
