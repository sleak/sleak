/**
 * WordPress dependencies
 */
import {
    useBlockProps,
    InspectorControls,
} from '@wordpress/block-editor';

import { __ } from '@wordpress/i18n';

import {
    PanelBody,
    SelectControl,
    ToggleControl,
    RangeControl
} from '@wordpress/components';

import { HalfContainer } from '@sprout/components';

// Define the template for the half container block
const TEMPLATE = [
    ['core/paragraph', { placeholder: 'Half container content...' }]
];

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes }) {
  const blockProps = useBlockProps();

    const {
        size,
        align,
        textAlign,
        verticalSpacing,
        noVerticalSpacing
    } = attributes;
  
  return (
        <>
            <InspectorControls>
                <PanelBody title={__('Half Container Settings', 'sleak')} initialOpen={true}>
                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Size', 'sleak')}
                            value={size || '7xl'}
                            options={[
                                { label: 'Extra Small', value: 'xs' },
                                { label: 'Small', value: 'sm' },
                                { label: 'Medium', value: 'md' },
                                { label: 'Large', value: 'lg' },
                                { label: 'Extra Large', value: 'xl' },
                                { label: '2XL', value: '2xl' },
                                { label: '3XL', value: '3xl' },
                                { label: '4XL', value: '4xl' },
                                { label: '5XL', value: '5xl' },
                                { label: '6XL', value: '6xl' },
                                { label: '7XL', value: '7xl' },
                                { label: '8XL', value: '8xl' },
                                { label: '9XL', value: '9xl' },
                            ]}
                            onChange={(value) => setAttributes({ size: value })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Alignment', 'sleak')}
                            value={align || 'left'}
                            options={[
                                { label: 'Left', value: 'left' },
                                { label: 'Right', value: 'right' },
                            ]}
                            onChange={(value) => setAttributes({ align: value })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <ToggleControl
                            label={__('No Vertical Spacing', 'sleak')}
                            checked={noVerticalSpacing}
                            onChange={(value) => setAttributes({ noVerticalSpacing: value })}
                        />

                        {!noVerticalSpacing && (
                            <RangeControl
                                label={__('Vertical Spacing', 'sleak')}
                                value={verticalSpacing}
                                onChange={(value) => setAttributes({ verticalSpacing: value })}
                                min={0}
                                max={12}
                            />
                        )}
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Text Align', 'sleak')}
                            value={textAlign || ''}
                            options={[
                                { label: __('None', 'sleak'), value: '' },
                                { label: 'Left', value: 'left' },
                                { label: 'Center', value: 'center' },
                                { label: 'Right', value: 'right' },
                                { label: 'Justify', value: 'justify' },
                            ]}
                            onChange={(value) => setAttributes({ textAlign: value || null })}
                        />
                    </div>
                </PanelBody>
            </InspectorControls>

            <HalfContainer
                {...attributes}
                blockProps={blockProps}
                slotConfig={{ template: TEMPLATE, templateLock: false }}
            />
        </>
  );
}
