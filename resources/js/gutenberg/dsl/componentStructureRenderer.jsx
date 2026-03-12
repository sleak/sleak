/**
 * WordPress dependencies
 */
import { InnerBlocks, RichText } from '@wordpress/block-editor';
import { cloneElement, isValidElement, Fragment } from '@wordpress/element';
import { Icon } from '@gutenberg/utilities/icons.jsx';

/**
 * Render a component structure recursively
 * 
 * @param {Object} params - Render parameters
 * @param {Object} params.structure - The built structure object
 * @param {string|null} params.slotElement - The slot element key/path
 * @param {Object} params.structureBuilder - ComponentStructureBuilder instance
 * @param {Object} params.slotConfig - Slot configuration (template, allowedBlocks, etc.)
 * @param {Function} params.renderComponent - Optional callback to render components (defaults to Icon)
 * @param {Object} params.attributes - Block attributes
 * @param {Function} params.setAttributes - Function to update block attributes (for RichText)
 * @param {Function} params.renderRichText - Optional custom RichText renderer
 * @param {Object} params.componentAttributes - Component-level attributes to merge with root element
 * @param {Object} params.registry - Optional DSL component registry for resolving nested components
 * @param {Object} params.namedSlotProps - Optional named slot prop values (e.g. { icon: <SvgIcon /> })
 * @return {Array} Array of React elements
 */
export function renderComponentStructure({
    structure,
    slotElement,
    structureBuilder,
    slotConfig = {},
    renderComponent = null,
    attributes = {},
    setAttributes = null,
    renderRichText = null,
    componentAttributes = null,
    registry = {},
    namedSlotProps = {}
}) {
    const stripAnchorTags = (html) => {
        if (!html || typeof html !== 'string') {
            return html || '';
        }
        // Remove <a ...> but keep inner content (prevents nested links inside <a> buttons)
        return html.replace(/<a\b[^>]*>/gi, '').replace(/<\/a>/gi, '');
    };

    const defaultRenderComponent = (componentName, className = null) => {
        return <Icon name={componentName} className={className || undefined} />;
    };

    const componentRenderer = renderComponent || defaultRenderComponent;
    
    const defaultRenderRichText = (richTextConfig) => {
        if (!setAttributes || !richTextConfig?.attribute) {
            return null;
        }
        
        const value = stripAnchorTags(attributes[richTextConfig.attribute] || '');
        const placeholder = richTextConfig.placeholder || '';
        const allowedFormats = (richTextConfig.allowedFormats || []).filter((f) => f !== 'core/link');
        
        return (
            <RichText
                value={value}
                onChange={(newValue) => setAttributes({ [richTextConfig.attribute]: stripAnchorTags(newValue) })}
                placeholder={placeholder}
                allowedFormats={allowedFormats}
            />
        );
    };
    
    const richTextRenderer = renderRichText || defaultRenderRichText;

    /**
     * Recursively render a structure element
     * 
     * @param {Object} el - Element to render
     * @param {string} elKey - Element key
     * @param {string|null} elSlotElement - Slot element key/path
     * @param {Object|null} children - Child elements
     * @return {JSX.Element|null} Rendered element or null
     */
    const renderElement = (el, elKey, elSlotElement, children = null) => {
        const El = el.element;
        const elIsSlot = el.slot && (elKey === elSlotElement || el.path === elSlotElement);
        const elIsRichText = el.richText && el.richText.attribute;
        const elIsFragment = Boolean(el.fragment);
        const elPropSlot = el.propSlot || null;
        const elComponentRef = el.componentRef || el.component;
        const DslComp = registry[elComponentRef];

        // propSlot: render named slot content if provided, otherwise skip (implicitly conditional)
        if (elPropSlot) {
            const slotContent = namedSlotProps[elPropSlot];
            if (slotContent == null) {
                return null;
            }
            if (elIsFragment) {
                return <Fragment key={elKey}>{slotContent}</Fragment>;
            }
            const wrapperAttrs = {};
            if (el.classes) wrapperAttrs.className = el.classes;
            if (el.attributes && typeof el.attributes === 'object') {
                Object.keys(el.attributes).forEach(attrKey => {
                    const attrValue = el.attributes[attrKey];
                    if (attrValue !== null && attrValue !== undefined && attrValue !== false) {
                        if (typeof attrValue === 'boolean' && attrValue) {
                            wrapperAttrs[attrKey] = attrValue;
                        } else if (typeof attrValue !== 'boolean') {
                            wrapperAttrs[attrKey] = attrValue;
                        }
                    }
                });
            }
            return (
                <El key={elKey} {...wrapperAttrs}>
                    {slotContent}
                </El>
            );
        }

        // Build attributes object
        const elementAttributes = {};
        if (el.classes) {
            elementAttributes.className = el.classes;
        }
        
        // Add custom attributes if they exist
        if (el.attributes && typeof el.attributes === 'object') {
            Object.keys(el.attributes).forEach(attrKey => {
                const attrValue = el.attributes[attrKey];
                if (attrValue !== null && attrValue !== undefined && attrValue !== false) {
                    if (typeof attrValue === 'boolean') {
                        if (attrValue) {
                            elementAttributes[attrKey] = attrValue;
                        }
                    } else {
                        elementAttributes[attrKey] = attrValue;
                    }
                }
            });
        }

        // Resolve component rendering: DSL component from registry, or fallback to callback
        let componentContent = null;
        if (el.component || elComponentRef) {
            if (DslComp) {
                const mappedIconName = el.componentMapping && el.componentMappingKey
                    ? el.componentMapping[attributes[el.componentMappingKey]]
                    : null;
                componentContent = mappedIconName ? (
                    <DslComp className={el.componentClass} {...(el.componentProps || {})}>
                        <Icon name={mappedIconName} className="w-full h-full" />
                    </DslComp>
                ) : (
                    <DslComp className={el.componentClass} {...(el.componentProps || {})} />
                );
            } else {
                componentContent = componentRenderer(el.component || elComponentRef, el.componentClass);
            }
        }

        const inner = (
            <>
                {elIsRichText ? (
                    richTextRenderer(el.richText)
                ) : elIsSlot && !children ? (
                    // Slot with no children: render slot content or InnerBlocks
                    slotConfig.renderSlot ? (
                        slotConfig.renderSlot()
                    ) : (
                        <InnerBlocks 
                            template={slotConfig.template || []} 
                            allowedBlocks={slotConfig.allowedBlocks || null} 
                            templateLock={slotConfig.templateLock || null}
                            templateInsertUpdatesSelection={slotConfig.templateInsertUpdatesSelection || null}
                        />
                    )
                ) : componentContent}
                
                {children && Object.keys(children).map(childKey => {
                    const childElement = children[childKey];
                    
                    if (!structureBuilder.shouldRenderElement(childKey, children)) {
                        return null;
                    }
                    
                    return renderElement(childElement, childKey, elSlotElement, childElement.children);
                })}
            </>
        );

        if (elIsFragment) {
            return <Fragment key={elKey}>{inner}</Fragment>;
        }

        return (
            <El key={elKey} {...elementAttributes}>
                {inner}
            </El>
        );
    };

    // Render top-level structure elements
    const renderedElements = Object.keys(structure).map((key, index) => {
        const element = structure[key];
        
        if (!structureBuilder.shouldRenderElement(key)) {
            return null;
        }
        
        const rendered = renderElement(element, key, slotElement, element.children);
        
        // Merge component attributes with root element (first element)
        if (index === 0 && componentAttributes && rendered) {
            // Clone element and merge component attributes
            if (isValidElement(rendered)) {
                // Don't try to merge props into a Fragment
                if (rendered.type === Fragment) {
                    return rendered;
                }
                return cloneElement(rendered, {
                    ...componentAttributes,
                    ...rendered.props
                });
            }
        }
        
        return rendered;
    });
    
    return renderedElements;
}
