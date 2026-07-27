/**
 * WordPress dependencies
 */
import { 
    useBlockProps, 
    InspectorControls,
    BlockControls,
    BlockVerticalAlignmentToolbar,
    store as blockEditorStore
} from '@wordpress/block-editor';

import { 
    PanelBody, 
    RangeControl,
    Button
} from '@wordpress/components';

import { useDispatch } from '@wordpress/data';
import { Grid } from '@parity/components';
import { __ } from '@wordpress/i18n';
import { TEMPLATES, getColumnsTemplate, getColumnsTemplateLock } from './templates';

const ALLOWED_BLOCKS = ['sleak/grid-column'];

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes, clientId }) {
    const { removeBlocks } = useDispatch(blockEditorStore);
    const blockProps = useBlockProps();
    
    const {
        gap,
        gapSm,
        gapMd,
        gapLg,
        gapXl,
        verticalAlign,
        template: selectedTemplateName = '1'
    } = attributes;

    const onTemplateChange = (newSelectedTemplateName) => {
        if (newSelectedTemplateName === 'none') {
            // Remove the entire grid block when "none" is selected
            removeBlocks([clientId]);
        } else {
            const selectedTemplate = TEMPLATES.find(t => t.name === newSelectedTemplateName);
            
            if (selectedTemplate) {
                setAttributes({ template: newSelectedTemplateName });
            }
        }
    };

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={verticalAlign}
                    onChange={(verticalAlign) => setAttributes({ verticalAlign })}
                />
            </BlockControls>

            <InspectorControls>
                <PanelBody title={__('Gap Settings', 'sleak')} initialOpen={true}>
                    <RangeControl
                        label={__('Gap', 'sleak')}
                        value={gap}
                        onChange={(value) => setAttributes({ gap: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Gap (Small)', 'sleak')}
                        value={gapSm}
                        onChange={(value) => setAttributes({ gapSm: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Gap (Medium)', 'sleak')}
                        value={gapMd}
                        onChange={(value) => setAttributes({ gapMd: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Gap (Large)', 'sleak')}
                        value={gapLg}
                        onChange={(value) => setAttributes({ gapLg: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Gap (Extra Large)', 'sleak')}
                        value={gapXl}
                        onChange={(value) => setAttributes({ gapXl: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                </PanelBody>
            </InspectorControls>

            {!selectedTemplateName || selectedTemplateName === false ? (
                <div {...blockProps}>
                    <div style={{ 
                        padding: '40px', 
                        textAlign: 'center',
                        background: '#f0f0f0',
                        borderRadius: '4px',
                        gridColumn: 'auto / span 12'
                    }}>
                        <h3 style={{ margin: '0 0 20px' }}>{__('Choose a layout', 'sleak')}</h3>
                        <div style={{ 
                            display: 'grid', 
                            gridTemplateColumns: 'repeat(auto-fit, minmax(120px, 1fr))',
                            gap: '16px',
                            maxWidth: '600px',
                            margin: '0 auto',
                        }}>
                            <Button
                                key="none"
                                onClick={() => onTemplateChange('none')}
                                style={{
                                    display: 'flex',
                                    flexDirection: 'column',
                                    alignItems: 'center',
                                    gap: '8px',
                                    padding: '16px',
                                    height: 'auto',
                                    background: '#fff',
                                    border: '1px solid #ddd',
                                    borderRadius: '4px'
                                }}
                            >
                                <div style={{ 
                                    width: '48px', 
                                    height: '48px',
                                    display: 'flex',
                                    alignItems: 'center',
                                    justifyContent: 'center',
                                    fontSize: '24px'
                                }}>
                                    ×
                                </div>
                                <span style={{ fontSize: '12px' }}>{__('None', 'sleak')}</span>
                            </Button>
                            {TEMPLATES.map((template) => (
                                <Button
                                    key={template.name}
                                    onClick={() => onTemplateChange(template.name)}
                                    style={{
                                        display: 'flex',
                                        flexDirection: 'column',
                                        alignItems: 'center',
                                        gap: '8px',
                                        padding: '16px',
                                        height: 'auto',
                                        background: '#fff',
                                        border: '1px solid #ddd',
                                        borderRadius: '4px'
                                    }}
                                >
                                    <div style={{ 
                                        width: '48px', 
                                        height: '48px',
                                        display: 'flex',
                                        alignItems: 'center',
                                        justifyContent: 'center'
                                    }}>
                                        {template.icon}
                                    </div>
                                    <span style={{ fontSize: '12px' }}>{template.title}</span>
                                </Button>
                            ))}
                        </div>
                    </div>
                </div>
            ) : (
                <Grid
                    {...attributes}
                    align={verticalAlign}
                    blockProps={blockProps}
                    slotConfig={{
                        template: getColumnsTemplate(selectedTemplateName),
                        templateLock: getColumnsTemplateLock(selectedTemplateName),
                        allowedBlocks: ALLOWED_BLOCKS,
                    }}
                />
            )}
        </>
    );
}