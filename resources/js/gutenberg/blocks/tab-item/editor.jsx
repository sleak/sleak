import {
    useBlockProps,
    InnerBlocks,
    InspectorControls,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { PanelBody, TextControl } from '@wordpress/components';
import { TabItem } from '@gutenberg/components';

const template = [
    ['core/paragraph', { placeholder: __('Tab content...', 'sleak') }]
];

function slugify(str) {
    if (!str || typeof str !== 'string') return '';
    return str
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

export default function Edit({ attributes, setAttributes, context, clientId }) {
    const { id, label } = attributes;
    const activeTabId = context?.['sleak/activeTabId'] ?? null;
    const blockProps = useBlockProps();

    const handleIdChange = (value) => {
        setAttributes({ id: value || slugify(label) || 'tab-item' });
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Tab item settings', 'sleak')} initialOpen={true}>
                    <TextControl
                        label={__('ID', 'sleak')}
                        value={id || ''}
                        onChange={handleIdChange}
                        placeholder={slugify(label) || __('tab-1', 'sleak')}
                        help={__('Unique ID for the tab (edit the label in the tab button above).', 'sleak')}
                    />
                </PanelBody>
            </InspectorControls>
            
            <TabItem
                id={id}
                label={label}
                blockProps={blockProps}
                activeTabId={activeTabId}
                clientId={clientId}
            >
                <InnerBlocks
                    template={template}
                    allowedBlocks={['core/paragraph', 'core/heading', 'core/list', 'core/image', 'core/quote', 'core/embed', 'core/table', 'core/gallery', 'core/video', 'sleak/alert', 'sleak/button', 'sleak/buttons']}
                />
            </TabItem>
        </>
    );
}
