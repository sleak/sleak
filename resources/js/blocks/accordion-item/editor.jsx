/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { getAccordionItemAttributes } from './attributes';
import { Icon } from '@utilities/icons.jsx';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes, clientId }) {
    const {
        title,
        open,
        boxed,
    } = attributes;

    const config = window.componentConfig?.['accordion-item'] || {};
    
    const {
        className,
        triggerClasses,
        triggerActiveClasses,
        iconClasses,
        contentClasses,
        contentInnerClasses,
    } = getAccordionItemAttributes(attributes, config);
    
    const blockProps = useBlockProps({
        className: className,
    });

    // Generate unique IDs for this block instance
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

            <div
                {...blockProps}
                data-accordion-item
                data-component="accordion-item"
                {...{
                    'x-data': 'accordion({ single: false })',
                    'x-init': `registerItem('${panelId}', ${open ? 'true' : 'false'})`,
                }}
            >
                    <button
                        type="button"
                        id={triggerId}
                        className={`${triggerClasses} ${open ? triggerActiveClasses : ''}`}
                        aria-controls={panelId}
                        {...{
                            'x-on:click': `toggle('${panelId}')`,
                            'x-bind:aria-expanded': `isOpen('${panelId}') ? 'true' : 'false'`,
                            'x-bind:class': `{ '${triggerActiveClasses}': isOpen('${panelId}') }`,
                        }}
                    >
                        <span className="flex-1 text-left">
                            <RichText
                                tagName="span"
                                value={title}
                                onChange={(value) => setAttributes({ title: value })}
                                placeholder={__('Accordion item title...', 'sleak')}
                                withoutInteractiveFormatting
                            />
                        </span>

                        <Icon
                            name="far-chevron-down"
                            className={`${iconClasses} ${open ? 'rotate-180' : ''}`}
                            {...{
                                'x-bind:class': `{ 'rotate-180': isOpen('${panelId}') }`,
                            }}
                            aria-hidden="true"
                        />
                    </button>

                    <div
                        id={panelId}
                        role="region"
                        aria-labelledby={triggerId}
                        className={contentClasses}
                        style={{ display: open ? 'block' : 'none' }}
                        {...{
                            'x-cloak': 'true',
                            'x-show': `isOpen('${panelId}')`,
                            'x-collapse': 'true',
                        }}
                    >
                        <div className={contentInnerClasses}>
                            <InnerBlocks
                                template={template}
                                allowedBlocks={['core/paragraph', 'core/heading', 'core/list', 'core/image', 'core/quote', 'core/embed', 'core/table', 'core/gallery', 'core/video', 'sleak/alert', 'sleak/button', 'sleak/buttons']}
                            />
                        </div>
                    </div>
            </div>
        </>
    );
}

