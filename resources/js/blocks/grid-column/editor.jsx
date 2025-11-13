/**
 * WordPress dependencies
 */
import { 
    useBlockProps, 
    InnerBlocks,
    InspectorControls,
    BlockControls,
    JustifyContentControl,
    BlockVerticalAlignmentToolbar,
    AlignmentToolbar
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { 
    PanelBody, 
    RangeControl,
    ToggleControl,
    SelectControl
} from '@wordpress/components';
import { getGridColumnAttributes } from './attributes';

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps();
    
    const {
        size,
        sizeSm,
        sizeMd,
        sizeLg,
        sizeXl,
        start,
        startSm,
        startMd,
        startLg,
        startXl,
        order,
        orderSm,
        orderMd,
        orderLg,
        orderXl,
        verticalSpacing,
        noVerticalSpacing,
        verticalAlign,
        justify,
        textAlign
    } = attributes;
    
    const config = window.componentConfig?.gridColumn || {};
    const commonConfig = window.componentConfig?.common || {};
    
    // Get grid column attributes
    const updatedBlockProps = {
        ...blockProps,
        ...getGridColumnAttributes(attributes, config, commonConfig, blockProps)
    };

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={verticalAlign}
                    onChange={(verticalAlign) => setAttributes({ verticalAlign })}
                />
                <JustifyContentControl
                    value={justify}
                    onChange={(justify) => setAttributes({ justify })}
                />
                <AlignmentToolbar
                    value={textAlign}
                    onChange={(textAlign) => setAttributes({ textAlign })}
                />
            </BlockControls>

            <InspectorControls>
                <PanelBody title={__('Size Settings', 'sleak')} initialOpen={true}>
                    <RangeControl
                        label={__('Size', 'sleak')}
                        value={size}
                        onChange={(value) => setAttributes({ size: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Size (Small)', 'sleak')}
                        value={sizeSm}
                        onChange={(value) => setAttributes({ sizeSm: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Size (Medium)', 'sleak')}
                        value={sizeMd}
                        onChange={(value) => setAttributes({ sizeMd: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Size (Large)', 'sleak')}
                        value={sizeLg}
                        onChange={(value) => setAttributes({ sizeLg: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Size (Extra Large)', 'sleak')}
                        value={sizeXl}
                        onChange={(value) => setAttributes({ sizeXl: value })}
                        min={0}
                        max={12}
                    />
                </PanelBody>

                <PanelBody title={__('Start Position', 'sleak')} initialOpen={false}>
                    <RangeControl
                        label={__('Start', 'sleak')}
                        value={start}
                        onChange={(value) => setAttributes({ start: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Start (Small)', 'sleak')}
                        value={startSm}
                        onChange={(value) => setAttributes({ startSm: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Start (Medium)', 'sleak')}
                        value={startMd}
                        onChange={(value) => setAttributes({ startMd: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Start (Large)', 'sleak')}
                        value={startLg}
                        onChange={(value) => setAttributes({ startLg: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Start (Extra Large)', 'sleak')}
                        value={startXl}
                        onChange={(value) => setAttributes({ startXl: value })}
                        min={0}
                        max={12}
                    />
                </PanelBody>

                <PanelBody title={__('Order', 'sleak')} initialOpen={false}>
                    <SelectControl
                        label={__('Order', 'sleak')}
                        value={order}
                        options={[
                            { label: 'None', value: 'none' },
                            { label: 'First', value: 'first' },
                            { label: '1', value: '1' },
                            { label: '2', value: '2' },
                            { label: '3', value: '3' },
                            { label: '4', value: '4' },
                            { label: 'Last', value: 'last' },
                        ]}
                        onChange={(value) => setAttributes({ order: value })}
                    />
                    <SelectControl
                        label={__('Order (Small)', 'sleak')}
                        value={orderSm}
                        options={[
                            { label: 'None', value: 'none' },
                            { label: 'First', value: 'first' },
                            { label: '1', value: '1' },
                            { label: '2', value: '2' },
                            { label: '3', value: '3' },
                            { label: '4', value: '4' },
                            { label: 'Last', value: 'last' },
                        ]}
                        onChange={(value) => setAttributes({ orderSm: value })}
                    />
                    <SelectControl
                        label={__('Order (Medium)', 'sleak')}
                        value={orderMd}
                        options={[
                            { label: 'None', value: 'none' },
                            { label: 'First', value: 'first' },
                            { label: '1', value: '1' },
                            { label: '2', value: '2' },
                            { label: '3', value: '3' },
                            { label: '4', value: '4' },
                            { label: 'Last', value: 'last' },
                        ]}
                        onChange={(value) => setAttributes({ orderMd: value })}
                    />
                    <SelectControl
                        label={__('Order (Large)', 'sleak')}
                        value={orderLg}
                        options={[
                            { label: 'None', value: 'none' },
                            { label: 'First', value: 'first' },
                            { label: '1', value: '1' },
                            { label: '2', value: '2' },
                            { label: '3', value: '3' },
                            { label: '4', value: '4' },
                            { label: 'Last', value: 'last' },
                        ]}
                        onChange={(value) => setAttributes({ orderLg: value })}
                    />
                    <SelectControl
                        label={__('Order (Extra Large)', 'sleak')}
                        value={orderXl}
                        options={[
                            { label: 'None', value: 'none' },
                            { label: 'First', value: 'first' },
                            { label: '1', value: '1' },
                            { label: '2', value: '2' },
                            { label: '3', value: '3' },
                            { label: '4', value: '4' },
                            { label: 'Last', value: 'last' },
                        ]}
                        onChange={(value) => setAttributes({ orderXl: value })}
                    />
                </PanelBody>

                <PanelBody title={__('Spacing', 'sleak')} initialOpen={false}>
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
                            max={6}
                        />
                    )}
                </PanelBody>
            </InspectorControls>

            <div {...updatedBlockProps}>
                <InnerBlocks />
            </div>
        </>
    );
}