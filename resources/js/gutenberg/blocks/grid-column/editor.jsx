/**
 * WordPress dependencies
 */
import { 
    useBlockProps, 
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
    SelectControl,
    ToggleControl
} from '@wordpress/components';
import { GridColumn } from '@parity/components';
import { SPACE_OPTIONS, gapValue } from '@gutenberg/utilities/gapClasses.js';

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
        textAlign,
        relative
    } = attributes;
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
                        onChange={(value) => setAttributes({ size: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Size (Small)', 'sleak')}
                        value={sizeSm}
                        onChange={(value) => setAttributes({ sizeSm: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Size (Medium)', 'sleak')}
                        value={sizeMd}
                        onChange={(value) => setAttributes({ sizeMd: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Size (Large)', 'sleak')}
                        value={sizeLg}
                        onChange={(value) => setAttributes({ sizeLg: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Size (Extra Large)', 'sleak')}
                        value={sizeXl}
                        onChange={(value) => setAttributes({ sizeXl: value === undefined ? null : value })}
                        min={0}
                        max={12}
                        allowReset={true}
                    />
                </PanelBody>

                <PanelBody title={__('Start Position', 'sleak')} initialOpen={false}>
                    <RangeControl
                        label={__('Start', 'sleak')}
                        value={start}
                        onChange={(value) => setAttributes({ start: value === undefined ? null : value })}
                        min={1}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Start (Small)', 'sleak')}
                        value={startSm}
                        onChange={(value) => setAttributes({ startSm: value === undefined ? null : value })}
                        min={1}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Start (Medium)', 'sleak')}
                        value={startMd}
                        onChange={(value) => setAttributes({ startMd: value === undefined ? null : value })}
                        min={1}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Start (Large)', 'sleak')}
                        value={startLg}
                        onChange={(value) => setAttributes({ startLg: value === undefined ? null : value })}
                        min={1}
                        max={12}
                        allowReset={true}
                    />
                    <RangeControl
                        label={__('Start (Extra Large)', 'sleak')}
                        value={startXl}
                        onChange={(value) => setAttributes({ startXl: value === undefined ? null : value })}
                        min={1}
                        max={12}
                        allowReset={true}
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

                <PanelBody title={__('Layout', 'sleak')} initialOpen={false}>
                    <ToggleControl
                        label={__('Position relative', 'sleak')}
                        checked={relative}
                        onChange={(value) => setAttributes({ relative: value })}
                    />
                </PanelBody>

                <PanelBody title={__('Spacing', 'sleak')} initialOpen={false}>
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
                </PanelBody>
            </InspectorControls>

            <GridColumn
                {...attributes}
                align={verticalAlign}
                blockProps={blockProps}
                slotConfig={{ template: [], templateLock: false }}
            />
        </>
    );
}