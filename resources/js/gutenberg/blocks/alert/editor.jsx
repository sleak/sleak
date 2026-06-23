/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { Alert } from '@sprout/components';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        type,
    } = attributes;

    const template = [
        ['core/heading', { level: 5, content: 'Alert title' }],
        ['core/paragraph', { content: 'This is an alert message.' }]
    ];

    const blockProps = useBlockProps();

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Alert Settings', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Theme', 'sleak')}
                        value={type}
                        options={[
                            { label: __('Info', 'sleak'), value: 'info' },
                            { label: __('Success', 'sleak'), value: 'success' },
                            { label: __('Warning', 'sleak'), value: 'warning' },
                            { label: __('Error', 'sleak'), value: 'error' }
                        ]}
                        onChange={(value) => setAttributes({ type: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <Alert
                {...attributes}
                blockProps={blockProps}
                slotConfig={{
                    template,
                    allowedBlocks: ['core/heading', 'core/paragraph']
                }}
            />
        </>
    );
}
