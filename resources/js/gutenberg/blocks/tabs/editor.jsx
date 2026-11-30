import {
    useBlockProps,
    InnerBlocks,
    InspectorControls,
    RichText,
    useSettings,
} from '@wordpress/block-editor';
import { useSelect, useDispatch } from '@wordpress/data';
import { useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';
import { Tabs } from '@parity/components';
import { SchemaRenderer, useSelection } from '@parity/runtime';

const ALLOWED_BLOCKS = ['sleak/tab-item'];
const template = [
    ['sleak/tab-item', { id: 'tab-1', label: __('Tab 1', 'sleak') }]
];

const colorSlugMapping = {
    'brand-primary-subtle': 'primary',
    'brand-secondary-subtle': 'secondary',
    'brand-success-subtle': 'success',
    'brand-warning-subtle': 'warning',
    'brand-error-subtle': 'danger',
    'bg-subtle': 'gray',
};

function indicatorClassName(themeColor, track) {
    const schema = window.parity?.config?.tabs?.children?.indicator;

    if (! schema) {
        return '';
    }

    return new SchemaRenderer('tabs', { themeColor, track }, schema)
        .renderComponentAttributes()
        .className ?? '';
}

function optionClassName(themeColor, selected) {
    const schema = window.parity?.config?.tabs?.children?.option;

    if (! schema) {
        return '';
    }

    return new SchemaRenderer('tabs', { selected, themeColor }, schema)
        .renderComponentAttributes()
        .className ?? '';
}

function slugify(str) {
    if (!str || typeof str !== 'string') {
        return '';
    }

    return str
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

function stableTabId(clientId) {
    return `tab-${String(clientId).replace(/-/g, '').slice(0, 8)}`;
}

export default function Edit({ attributes, setAttributes, clientId }) {
    const { themeColor, className, defaultTab, track } = attributes;

    const { updateBlock, updateBlockAttributes } = useDispatch('core/block-editor');

    const [wpColorPalette = []] = useSettings('color.palette');
    const tabsColorPalette = Object.keys(colorSlugMapping)
        .map((wpSlug) => {
            const wpColor = wpColorPalette.find((c) => c.slug === wpSlug);
            if (!wpColor) return null;
            return {
                name: wpColor.name,
                slug: colorSlugMapping[wpSlug],
                color: wpColor.color,
                wpSlug,
            };
        })
        .filter(Boolean);

    const innerBlocks = useSelect(
        (select) => select('core/block-editor').getBlocks(clientId),
        [clientId]
    );

    const tabItems = innerBlocks.filter((block) => block.name === 'sleak/tab-item');
    const tabList = tabItems.map((block) => {
        const label = block.attributes?.label || '';
        const id = block.attributes?.id || slugify(label) || 'tab-item';

        return {
            block,
            clientId: block.clientId,
            id,
            label,
        };
    });

    const activeTabId = defaultTab || (tabList[0]?.id ?? null);
    const prevTabCountRef = useRef(tabList.length);
    const tabListRef = useRef(tabList);
    tabListRef.current = tabList;

    useEffect(() => {
        if (!defaultTab && tabList.length > 0 && tabList[0]?.id) {
            setAttributes({ defaultTab: tabList[0].id });
        }
    }, [defaultTab, tabList.length]);

    const missingTabIds = tabItems
        .filter((block) => ! block.attributes?.id)
        .map((block) => block.clientId)
        .join(',');

    useEffect(() => {
        if (! missingTabIds) {
            return;
        }

        let nextDefault = null;

        missingTabIds.split(',').forEach((blockId) => {
            const id = stableTabId(blockId);
            const block = tabItems.find((item) => item.clientId === blockId);
            const derived = slugify(block?.attributes?.label || '') || 'tab-item';

            updateBlockAttributes(blockId, { id });

            if (defaultTab === derived) {
                nextDefault = id;
            }
        });

        if (nextDefault) {
            setAttributes({ defaultTab: nextDefault });
        }
    }, [missingTabIds]);

    useEffect(() => {
        if (tabList.length > prevTabCountRef.current && tabList.length > 0) {
            const newTab = tabListRef.current[tabList.length - 1];
            setAttributes({ defaultTab: newTab.block.attributes?.id || stableTabId(newTab.clientId) });
        }
        prevTabCountRef.current = tabList.length;
    }, [tabList.length]);

    const { select, optionProps } = useSelection({
        component: 'tabs',
        attributes: { defaultTab: activeTabId },
        setAttributes,
    });

    const updateTabLabel = (blockClientId, newLabel) => {
        const item = tabList.find((t) => t.clientId === blockClientId);
        if (item) {
            updateBlock(blockClientId, {
                attributes: { ...item.block.attributes, label: newLabel }
            });
        }
    };

    const blockProps = useBlockProps();
    const activeClasses = optionClassName(themeColor, true);
    const inactiveClasses = optionClassName(themeColor, false);

    const tablist = (
        <>
            {/* The sliding pill. resources/js/core/pill.js positions it under the selected tab. */}
            <span
                data-pill=""
                aria-hidden="true"
                className={indicatorClassName(themeColor, track)}
            />
            {tabList.map((tab) => {
                const isActive = tab.id === activeTabId;
                return (
                    <button
                        key={tab.clientId}
                        {...optionProps(tab.id)}
                        className={isActive ? activeClasses : inactiveClasses}
                        onClick={() => select(tab.id)}
                        onFocus={() => select(tab.id)}
                    >
                        <RichText
                            tagName="span"
                            value={tab.label}
                            onChange={(value) => updateTabLabel(tab.clientId, value)}
                            placeholder={__('Tab label...', 'sleak')}
                            withoutInteractiveFormatting
                        />
                    </button>
                );
            })}
            <div className="shrink-0 ml-2 flex items-center">
                <InnerBlocks.ButtonBlockAppender />
            </div>
        </>
    );

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Tab settings', 'sleak')} initialOpen={true}>
                    <div style={{ marginBottom: '1rem' }}>
                        <label className="components-base-control__label" style={{ display: 'block', marginBottom: '0.5rem' }}>
                            {__('Theme color', 'sleak')}
                        </label>
                        <CircleSwatchPicker
                            options={tabsColorPalette}
                            value={themeColor}
                            onChange={(newValue) => setAttributes({ themeColor: newValue })}
                        />
                        <p className="components-base-control__help" style={{ marginTop: '0.5rem' }}>
                            {__('Color for the active tab.', 'sleak')}
                        </p>
                    </div>
                    <SelectControl
                        label={__('Track', 'sleak')}
                        value={track || 'subtle'}
                        options={[
                            { label: __('Grey', 'sleak'), value: 'subtle' },
                            { label: __('White', 'sleak'), value: 'page' },
                        ]}
                        onChange={(value) => setAttributes({ track: value })}
                        help={__('Background behind the tabs. A colored pill keeps its color.', 'sleak')}
                        __nextHasNoMarginBottom
                    />
                    <TextControl
                        label={__('Additional CSS class', 'sleak')}
                        value={className || ''}
                        onChange={(value) => setAttributes({ className: value })}
                        help={__('Add custom CSS classes to the tab container.', 'sleak')}
                    />
                </PanelBody>
            </InspectorControls>

            <Tabs
                themeColor={themeColor}
                track={track || 'subtle'}
                className={className}
                defaultTab={activeTabId}
                blockProps={blockProps}
                tablist={tablist}
            >
                <InnerBlocks
                    allowedBlocks={ALLOWED_BLOCKS}
                    template={template}
                    templateLock={false}
                />
            </Tabs>
        </>
    );
}
