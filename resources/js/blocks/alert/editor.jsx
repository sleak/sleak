/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { getAlertAttributes } from './attributes';
import { Icon } from '../../utilities/icons.jsx';

/**
 * Edit function that defines the editor interface
 */
export default function Edit({ attributes, setAttributes }) {
    const {
        themeColor,
        type,
    } = attributes;

    const template = [
        ['core/heading', { level: 5, content: 'Alert title' }],
        ['core/paragraph', { content: 'This is an alert message.' }]
    ];

    const blockProps = useBlockProps();
    
    const config = window.componentConfig?.alert || {};
    const commonConfig = window.componentConfig?.common || {};
    
    const { alertAttributes } = getAlertAttributes(attributes, config, commonConfig);

    // Get icon name based on themeColor
    const getIconName = () => {
        switch (themeColor) {
            case 'success':
                return 'heroicon-o-check-circle';
            case 'warning':
                return 'heroicon-o-exclamation-triangle';
            case 'error':
                return 'heroicon-o-x-circle';
            default:
                return 'heroicon-o-information-circle';
        }
    };

    // Get icon color class based on themeColor
    const getIconColorClass = () => {
        switch (themeColor) {
            case 'success':
                return 'text-green-600';
            case 'warning':
                return 'text-orange-600';
            case 'error':
                return 'text-red-600';
            default:
                return 'text-blue-600';
        }
    };

    const getTextColorClass = () => {
        switch (themeColor) {
            case 'success':
                return 'text-green-800';
            case 'warning':
                return 'text-orange-800';
            case 'error':
                return 'text-red-800';
            default:
                return 'text-blue-800';
        }
    };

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
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <div {...alertAttributes}>
                    <div className={"flex items-start gap-x-3"}>
                        <div className={getIconColorClass()}>
                            <Icon name={getIconName()} className="size-7" />
                        </div>
                        <div className={`flex-1 space-nested-y-2 ${getTextColorClass()}`}>
                            <InnerBlocks template={template} allowedBlocks={['core/heading', 'core/paragraph']} />
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}