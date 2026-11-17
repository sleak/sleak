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

import { HalfContainer } from '@parity/components';
import { SPACE_OPTIONS, gapValue } from '@gutenberg/utilities/gapClasses.js';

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
                            <SelectControl
                                label={__('Vertical Spacing', 'sleak')}
                                value={gapValue(verticalSpacing, 'relaxed')}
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
