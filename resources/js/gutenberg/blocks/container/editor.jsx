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

import { Container } from '@parity/components';

// Define the template for the container block
const TEMPLATE = [
    ['core/paragraph']
];

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes }) {
  const blockProps = useBlockProps();

    const {
        size,
        verticalSpacing,
        noVerticalSpacing,
        noHorizontalPadding,
        fluid,
        textAlign,
        justify,
        align
    } = attributes;
  
  return (
        <>
            <InspectorControls>
                <PanelBody title={__('Container Settings', 'sleak')} initialOpen={true}>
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
                        <ToggleControl
                            label={__('Fluid (no max-width)', 'sleak')}
                            checked={fluid}
                            onChange={(value) => setAttributes({ fluid: value })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <ToggleControl
                            label={__('No horizontal padding', 'sleak')}
                            checked={noHorizontalPadding}
                            onChange={(value) => setAttributes({ noHorizontalPadding: value })}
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

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Justify Content', 'sleak')}
                            value={justify || ''}
                            options={[
                                { label: __('None', 'sleak'), value: '' },
                                { label: 'Start', value: 'start' },
                                { label: 'Center', value: 'center' },
                                { label: 'End', value: 'end' },
                                { label: 'Between', value: 'between' },
                                { label: 'Around', value: 'around' },
                                { label: 'Evenly', value: 'evenly' },
                            ]}
                            onChange={(value) => setAttributes({ justify: value || null })}
                        />
                    </div>

                    <div style={{ marginBottom: '1rem' }}>
                        <SelectControl
                            label={__('Vertical Align', 'sleak')}
                            value={align || ''}
                            options={[
                                { label: __('None', 'sleak'), value: '' },
                                { label: 'Start', value: 'start' },
                                { label: 'Center', value: 'center' },
                                { label: 'End', value: 'end' },
                                { label: 'Stretch', value: 'stretch' },
                                { label: 'Baseline', value: 'baseline' },
                            ]}
                            onChange={(value) => setAttributes({ align: value || null })}
                        />
                    </div>
                </PanelBody>
            </InspectorControls>

            <Container
                {...attributes}
                blockProps={blockProps}
                slotConfig={{ template: TEMPLATE, templateLock: false }}
            />
        </>
  );
}
