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
import { PanelBody, TextControl } from '@wordpress/components';
import CircleSwatchPicker from '@gutenberg/shared/CircleSwatchPicker';
import { Tabs } from '@parity/components';
import { selectionTablistProps, useSelection } from '@parity/runtime';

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

const themeColorClasses = {
    primary: 'bg-brand-primary-subtle focus-visible:ring-accent',
    secondary: 'bg-brand-secondary-subtle focus-visible:ring-brand-secondary',
    success: 'bg-brand-success-subtle focus-visible:ring-brand-success',
    warning: 'bg-brand-warning-subtle focus-visible:ring-brand-warning',
    danger: 'bg-brand-error-subtle focus-visible:ring-brand-error',
    gray: 'bg-subtle focus-visible:ring-border-subtle',
};

const activeBase = 'inline-flex shrink-0 items-center gap-compact px-5 py-3 rounded-subtle font-medium transition-colors duration-150 text-contrast cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-0';
const inactiveBase = 'inline-flex shrink-0 items-center gap-compact font-medium text-primary cursor-pointer underline underline-offset-3 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-border-subtle focus-visible:ring-offset-0 py-3 rounded-subtle transition-colors duration-150';
const tablistBase = 'flex items-center gap-relaxed py-3 overflow-x-auto';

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

export default function Edit({ attributes, setAttributes, clientId }) {
    const { themeColor, className, defaultTab } = attributes;

    const { updateBlock } = useDispatch('core/block-editor');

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

    useEffect(() => {
        if (tabList.length > prevTabCountRef.current && tabList.length > 0) {
            const newTab = tabListRef.current[tabList.length - 1];
            setAttributes({ defaultTab: newTab.id });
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
    const activeClasses = `${activeBase} ${themeColorClasses[themeColor] || themeColorClasses.primary}`;

    const tablist = (
        <div
            {...(tabList.length > 0 ? selectionTablistProps('tabs') : {})}
            aria-label={tabList.length > 0 ? __('Tabs', 'sleak') : undefined}
            className={tablistBase}
        >
            {tabList.map((tab) => {
                const isActive = tab.id === activeTabId;
                return (
                    <button
                        key={tab.id}
                        {...optionProps(tab.id)}
                        className={isActive ? activeClasses : inactiveBase}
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
        </div>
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
