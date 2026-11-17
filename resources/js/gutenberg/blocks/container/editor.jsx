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
    ToggleControl
} from '@wordpress/components';

import { Container } from '@parity/components';
import { SPACE_OPTIONS, gapValue } from '@gutenberg/utilities/gapClasses.js';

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
                            value={size || 'page'}
                            options={[
                                { label: 'Prose', value: 'prose' },
                                { label: 'Content', value: 'content' },
                                { label: 'Page', value: 'page' },
                                { label: 'Wide', value: 'wide' },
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
                            <SelectControl
                                label={__('Vertical Spacing', 'sleak')}
                                value={gapValue(verticalSpacing)}
                                options={SPACE_OPTIONS}
                                onChange={(value) => setAttributes({ verticalSpacing: value })}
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
