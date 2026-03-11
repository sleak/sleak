/**
 * WordPress dependencies
 */
import { 
    useBlockProps, 
    InnerBlocks, 
    InspectorControls,
} from '@wordpress/block-editor';

import { __ } from '@wordpress/i18n';
import { PanelBody, ToggleControl, TextControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { getAccordionAttributes } from './attributes';

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes, clientId }) {
    const {
        single,
        className
    } = attributes;

    const config = window.componentConfig?.accordion || {};
    
    const accordionAttributes = getAccordionAttributes(attributes, config);
    
    // Generate unique ID for this accordion instance
    const instanceId = useInstanceId(Edit, 'accordion');
    const accordionId = `accordion-${instanceId}`;

    const blockProps = useBlockProps({
        className: accordionAttributes.className,
        'data-accordion-id': accordionId,
        'data-single': single ? 'true' : 'false',
        'data-component': 'accordion',
    });
    
    // Add Alpine.js attributes separately (React doesn't support x-* attributes directly)
    const alpineProps = {
        'x-data': `accordion({ single: ${single ? 'true' : 'false'} })`,
        'x-init': `init('${accordionId}')`,
    };

    const ALLOWED_BLOCKS = ['sleak/accordion-item'];
    
    const template = [
        ['sleak/accordion-item', { title: 'Accordion Item' }]
    ];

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
                    <TextControl
                        label={__('Additional CSS class', 'sleak')}
                        value={className || ''}
                        onChange={(value) => setAttributes({ className: value })}
                        help={__('Add custom CSS classes to the accordion wrapper.', 'sleak')}
                    />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps} {...alpineProps}>
                <InnerBlocks
                    allowedBlocks={ALLOWED_BLOCKS}
                    template={template}
                    templateLock={false}
                />
            </div>
        </>
    );
}

