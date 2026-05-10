/**
 * Factory for creating DSL-driven React components
 * 
 * Wraps ComponentStructureBuilder + renderComponentStructure into reusable
 * React components for Gutenberg blocks.
 */
import { ComponentStructureBuilder } from './componentStructureBuilder';
import { renderComponentStructure } from './componentStructureRenderer';

/**
 * Create a DSL component for the given component name
 * 
 * @param {string} componentName - Name of the component (e.g. 'button', 'icon')
 * @param {Object} defaultOptions - Default options for the component
 * @param {Object} registry - Shared registry for resolving nested DSL components
 * @returns {Function} React component
 */
export function createDslComponent(componentName, defaultOptions = {}, registry = {}) {
    const SLOT_PROP_NAMES = ['icon', 'badge', 'after', 'before', 'image', 'bodyTrail'];

    function DslComponent({
        children,
        editable,
        setAttributes,
        slotConfig = {},
        className: extraClassName,
        blockProps: injectedBlockProps,
        ...props
    }) {
        // Exclude named slot props and blockProps from builder
        const structureProps = Object.fromEntries(
            Object.entries(props).filter(([key]) => !SLOT_PROP_NAMES.includes(key) && key !== 'blockProps')
        );

        const structureBuilder = new ComponentStructureBuilder(componentName, {}, structureProps);
        const { componentAttributes, structure, slotElement, structureBuilder: builder } = structureBuilder.getComponentData();

        const config = window.componentConfig?.[componentName] || {};
        const RootTag = config.meta?.element || 'div';

        const mergedAttributes = { ...componentAttributes };
        if (extraClassName) {
            mergedAttributes.className = [mergedAttributes.className, extraClassName].filter(Boolean).join(' ');
        }

        // Merge Gutenberg blockProps onto root so the component controls width/selection (for grid-column, etc.)
        if (injectedBlockProps) {
            const { className: blockClassName, style: blockStyle, ...restBlockProps } = injectedBlockProps;
            Object.assign(mergedAttributes, restBlockProps);
            if (blockClassName) {
                mergedAttributes.className = [mergedAttributes.className, blockClassName].filter(Boolean).join(' ');
            }
            if (blockStyle) {
                mergedAttributes.style = { ...(mergedAttributes.style || {}), ...blockStyle };
            }
        }

        const slotConfigResolved = { ...slotConfig };
        if (children !== undefined && slotConfig.renderSlot === undefined) {
            slotConfigResolved.renderSlot = () => children;
        }

        const renderedStructure = renderComponentStructure({
            structure,
            slotElement,
            structureBuilder: builder,
            slotConfig: slotConfigResolved,
            attributes: props,
            setAttributes: editable ? setAttributes : null,
            componentAttributes: null,
            registry,
            namedSlotProps: extractNamedSlotProps(props, SLOT_PROP_NAMES),
        });

        return (
            <RootTag {...mergedAttributes}>
                {renderedStructure}
            </RootTag>
        );
    }

    return DslComponent;
}

/**
 * Extract named slot props from props object (icon, badge, after, etc.)
 * These are passed as React props and map to propSlot elements
 */
function extractNamedSlotProps(props, slotNames) {
    const namedSlotProps = {};
    slotNames.forEach((name) => {
        if (props[name] !== undefined && props[name] !== null) {
            namedSlotProps[name] = props[name];
        }
    });
    return namedSlotProps;
}
