/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { getAlertAttributes } from './utils';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        themeColor,
        type,
    } = attributes;

    const blockProps = useBlockProps();
    const { alertAttributes } = getAlertAttributes(attributes);

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Alert Settings', 'sleak')} initialOpen={true}>
                    <SelectControl
                        label={__('Theme', 'sleak')}
                        value={themeColor}
                        options={[
                            { label: __('Info', 'sleak'), value: 'info' },
                            { label: __('Success', 'sleak'), value: 'success' },
                            { label: __('Warning', 'sleak'), value: 'warning' },
                            { label: __('Error', 'sleak'), value: 'error' }
                        ]}
                        onChange={(value) => setAttributes({ themeColor: value })}
                    />
                    <SelectControl
                        label={__('Type', 'sleak')}
                        value={type}
                        options={[
                            { label: __('Default', 'sleak'), value: '' },
                            { label: __('Dismissible', 'sleak'), value: 'dismissible' }
                        ]}
                        onChange={(value) => setAttributes({ type: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <div {...alertAttributes}>
                    <InnerBlocks />
                </div>
            </div>
        </>
    );
}