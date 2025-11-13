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
import ClassFactory from '@utilities/classFactory';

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

    // Get config from localized script
    const config = window.sleakConfig?.gridColumn || {};
    
    const classes = new ClassFactory();

    // Size
    if (size !== null && size !== undefined) {
        if (config.size && config.size[size] !== undefined) {
            classes.apply(config.size[size]);
        }
    }

    // Responsive sizes
    const responsiveSizes = {sizeSm: 'sizeSm', sizeMd: 'sizeMd', sizeLg: 'sizeLg', sizeXl: 'sizeXl'};

    Object.keys(responsiveSizes).forEach((prop) => {
        const value = attributes[prop];
        const configKey = responsiveSizes[prop];
        if (value !== null && value !== undefined) {
            if (config[configKey] && config[configKey][value] !== undefined) {
                classes.apply(config[configKey][value]);
            }
        }
    });

    // Start
    if (start !== null && start !== undefined) {
        if (config.start && config.start[start] !== undefined) {
            classes.apply(config.start[start]);
        }
    }

    // Responsive starts
    const responsiveStarts = {startSm: 'startSm', startMd: 'startMd', startLg: 'startLg', startXl: 'startXl'};

    Object.keys(responsiveStarts).forEach((prop) => {
        const value = attributes[prop];
        const configKey = responsiveStarts[prop];
        if (value !== null && value !== undefined) {
            if (config[configKey] && config[configKey][value] !== undefined) {
                classes.apply(config[configKey][value]);
            }
        }
    });

    // Order
    if (order && config.order && config.order[order] !== undefined) {
        classes.apply(config.order[order]);
    }

    // Responsive orders
    const responsiveOrders = {
        orderSm: 'orderSm',
        orderMd: 'orderMd',
        orderLg: 'orderLg',
        orderXl: 'orderXl',
    };

    Object.keys(responsiveOrders).forEach((prop) => {
        const value = attributes[prop];
        const configKey = responsiveOrders[prop];
        if (value && config[configKey] && config[configKey][value] !== undefined) {
            classes.apply(config[configKey][value]);
        }
    });

    // Vertical spacing with space-nested-y- classes (for Gutenberg editor wrapper divs)
    if (!noVerticalSpacing && verticalSpacing !== null && verticalSpacing !== undefined) {
        switch (verticalSpacing) {
            case 0:
                classes.apply('space-nested-y-0');
                break;
            case 1:
                classes.apply('space-nested-y-1');
                break;
            case 2:
                classes.apply('space-nested-y-2');
                break;
            case 3:
                classes.apply('space-nested-y-3');
                break;
            case 4:
                classes.apply('space-nested-y-4');
                break;
            case 5:
                classes.apply('space-nested-y-5');
                break;
            case 6:
                classes.apply('space-nested-y-6');
                break;
            case 7:
                classes.apply('space-nested-y-7');
                break;
            case 8:
                classes.apply('space-nested-y-8');
                break;
            case 9:
                classes.apply('space-nested-y-9');
                break;
            case 10:
                classes.apply('space-nested-y-10');
                break;
            case 11:
                classes.apply('space-nested-y-11');
                break;
            case 12:
                classes.apply('space-nested-y-12');
                break;
        }
    }

    // Align
    if (verticalAlign && config.align && config.align[verticalAlign]) {
        classes.apply(config.align[verticalAlign]);
    }

    // Justify
    if (justify && config.justify && config.justify[justify]) {
        classes.apply(config.justify[justify]);
    }

    // Text align
    if (textAlign && config.textAlign && config.textAlign[textAlign]) {
        classes.apply(config.textAlign[textAlign]);
    }

    // Add block className if present
    if (blockProps.className) {
        classes.apply(blockProps.className);
    }

    const updatedBlockProps = {
        ...blockProps,
        className: classes.get()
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