import ClassFactory from '@utilities/classFactory';
import InlineStyleFactory from '@utilities/inlineStyleFactory';

/**
 * ComponentStructureBuilder - Builds component structure from config
 * 
 * Mirrors PHP ComponentStructureBuilder functionality for Gutenberg blocks
 */
export class ComponentStructureBuilder {
    constructor(componentName, attributes = {}, blockAttributes = {}) {
        this.componentName = componentName;
        this.config = window.componentConfig?.[componentName] || {};
        this.blockAttributes = blockAttributes; // Store block attributes for building component attributes
        
        // If blockAttributes are provided but attributes are empty, build structure attributes from block attributes
        if (Object.keys(blockAttributes).length > 0 && Object.keys(attributes).length === 0) {
            const attributeMapping = this.config.meta?.attributeMapping || {};
            const structureAttributes = {};
            
            // Convert block attributes to component properties using attributeMapping
            Object.keys(attributeMapping).forEach(componentPropName => {
                const blockAttrName = attributeMapping[componentPropName];
                if (blockAttributes[blockAttrName] !== undefined) {
                    structureAttributes[componentPropName] = blockAttributes[blockAttrName];
                }
            });
            
            // Also include unmapped attributes (if block and component use same name)
            Object.keys(blockAttributes).forEach(blockAttrName => {
                const isMapped = Object.values(attributeMapping).includes(blockAttrName);
                if (!isMapped && blockAttrName !== 'className') {
                    structureAttributes[blockAttrName] = blockAttributes[blockAttrName];
                }
            });
            
            this.attributes = structureAttributes;
        } else {
            this.attributes = attributes;
        }
        
        this.structure = this.config.structure || {};
        this.slotElement = this.config.meta?.slot || null;
        
        this.buildStructure();
    }

    /**
     * Build the structure from config
     */
    buildStructure() {
        const built = {};
        
        Object.keys(this.structure).forEach(key => {
            built[key] = this.buildElement(key, this.structure[key]);
        });
        
        this.structure = built;
    }

    /**
     * Build a single element from config
     * 
     * @param {string} key - Element key
     * @param {Object} config - Element config
     * @param {string} parentPath - Path to this element (for nested elements)
     * @return {Object} Built element
     */
    buildElement(key, config, parentPath = null) {
        const fullPath = parentPath ? `${parentPath}.${key}` : key;
        
        // Auto-detect if this is the default slot element (matches meta.slot)
        const isDefaultSlot = (fullPath === this.slotElement || key === this.slotElement);
        
        const isFragment = Boolean(config.fragment);

        // Resolve dynamic attributes
        const resolvedAttributes = this.resolveAttributes(config);
        
        const componentResolved = this.resolveComponent(config);
        const hasComponentRef = typeof config.component === 'string' && (config.componentMapping || config.componentMappingKey);

        const element = {
            key,
            path: fullPath,
            element: isFragment ? null : (config.element || 'div'),
            fragment: isFragment,
            classes: this.resolveClasses(config),
            attributes: resolvedAttributes,
            slot: isDefaultSlot, // Auto-detect from meta.slot
            conditional: config.conditional || null,
            component: hasComponentRef ? config.component : componentResolved,
            componentRef: hasComponentRef ? config.component : null,
            componentMapping: config.componentMapping || null,
            componentMappingKey: config.componentMappingKey || null,
            componentClass: config.componentClass || null, // Classes to apply to the component
            componentProps: config.componentProps || null,
            propSlot: config.propSlot || null,
            richText: config.richText || null, // RichText configuration
            children: null,
        };

        // Build nested children if they exist
        if (config.children && typeof config.children === 'object') {
            element.children = {};
            Object.keys(config.children).forEach(childKey => {
                element.children[childKey] = this.buildElement(childKey, config.children[childKey], fullPath);
            });
        }

        return element;
    }

    /**
     * Resolve classes for an element
     * 
     * @param {Object} config - Element config
     * @return {string} Resolved classes
     */
    resolveClasses(config) {
        const classes = new ClassFactory();
        
        // Static classes (string) - always applied
        if (typeof config.classes === 'string') {
            classes.apply(config.classes);
        }
        
        // Dynamic classes based on mapping
        if (config.classesMapping) {
            const mappingKeys = Array.isArray(config.classesMapping) 
                ? config.classesMapping 
                : [config.classesMapping];
            
            // Get values for all mapping keys
            const values = mappingKeys.map(key => this.attributes[key]);
            
            // Check for dynamicClasses
            if (config.dynamicClasses) {
                this.applyDynamicClasses(classes, config.dynamicClasses, values, mappingKeys);
            } else if (Array.isArray(config.classes) || (typeof config.classes === 'object' && config.classes !== null)) {
                // Fallback to classes object/array if dynamicClasses not set
                this.applyDynamicClasses(classes, config.classes, values, mappingKeys);
            }
        }
        
        return classes.get();
    }

    /**
     * Apply dynamic classes based on attribute values.
     * Always uses attribute name as the first key in dynamicClasses.
     * 
     * Format:
     * - Single: classesMapping => ['type'], dynamicClasses => {type: {info: 'classes'}}
     * - Multiple: classesMapping => ['type', 'size'], dynamicClasses => {type: {info: 'classes'}, size: {sm: 'classes'}}
     *   (combines classes from each attribute mapping)
     * 
     * @param {ClassFactory} classes - ClassFactory instance
     * @param {Object} dynamicClasses - Dynamic classes configuration
     * @param {Array} values - Array of attribute values
     * @param {Array} mappingKeys - Array of attribute keys
     * @return {void}
     */
    applyDynamicClasses(classes, dynamicClasses, values, mappingKeys) {
        // Loop through each attribute mapping and combine classes
        mappingKeys.forEach((attrName, index) => {
            const attrValue = values[index];
            
            
            // Check if this attribute name exists in dynamicClasses
            if (!dynamicClasses[attrName] || typeof dynamicClasses[attrName] !== 'object' || Array.isArray(dynamicClasses[attrName])) {
                return;
            }
            
            const attrClasses = dynamicClasses[attrName];

            if (attrClasses._passThrough) {
                if (attrValue !== null && attrValue !== undefined && attrValue !== false && attrValue !== '') {
                    classes.apply(String(attrValue));
                } else if (attrClasses.default && typeof attrClasses.default === 'string') {
                    classes.apply(attrClasses.default);
                }
                return;
            }
            
            // Handle boolean values: when PHP arrays with boolean keys are serialized to JSON,
            // PHP converts boolean keys to numeric indices (0 = false, 1 = true).
            // Pattern: {0: '', 1: 'dark'} where 0 = false, 1 = true
            let lookupKey = attrValue;

            const hasNumericBooleanPattern = (
                typeof attrValue === 'boolean' &&
                (attrClasses['0'] !== undefined || attrClasses['1'] !== undefined ||
                 attrClasses[0] !== undefined || attrClasses[1] !== undefined)
            );

            if (hasNumericBooleanPattern) {
                lookupKey = attrValue ? 1 : 0;
            } else if (typeof attrValue === 'boolean') {
                lookupKey = attrValue ? 'true' : 'false';
            } else if (typeof attrValue === 'number' && (attrValue === 0 || attrValue === 1)) {
                lookupKey = attrValue === 1 ? 'true' : 'false';
            } else if (typeof attrValue === 'string') {
                const s = attrValue.trim();
                if (s.toLowerCase() === 'true' || s === '1') {
                    lookupKey = 'true';
                } else if (s.toLowerCase() === 'false' || s === '0') {
                    lookupKey = 'false';
                } else {
                    lookupKey = s;
                }
            }
            
            // Skip only if attribute value is null or undefined (allow false and empty string)
            if (attrValue === null || attrValue === undefined) {
                // Check for default fallback
                if (attrClasses.default && typeof attrClasses.default === 'string') {
                    classes.apply(attrClasses.default);
                }
                return;
            }
            
            // Apply classes for this attribute value
            // Check the mapping even if value is false (false might map to '' which is valid)
            // Try both numeric and string keys (in case of mixed serialization)
            const classValue = attrClasses[lookupKey] !== undefined 
                ? attrClasses[lookupKey] 
                : (attrClasses[String(lookupKey)] !== undefined ? attrClasses[String(lookupKey)] : undefined);
            
            if (classValue !== undefined && typeof classValue === 'string') {
                // Only apply if not empty string
                if (classValue !== '') {
                    classes.apply(classValue);
                }
            } else if (attrClasses.default && typeof attrClasses.default === 'string') {
                // Fallback to default for this attribute
                classes.apply(attrClasses.default);
            }
        });
    }

    /**
     * Resolve component name for an element
     * 
     * @param {Object} config - Element config
     * @return {string|null} Component name or null
     */
    resolveComponent(config) {
        // If component is directly specified
        if (typeof config.component === 'string') {
            return config.component;
        }
        
        // If component mapping exists
        if (config.componentMapping && config.componentMappingKey) {
            const value = this.attributes[config.componentMappingKey];
            return config.componentMapping[value] || null;
        }
        
        return null;
    }

    /**
     * Check if an element should be rendered
     * 
     * @param {string} key - Element key
     * @param {Object} structure - Optional structure to check (for nested elements)
     * @return {boolean} Whether element should be rendered
     */
    shouldRenderElement(key, structure = null) {
        const structureToCheck = structure || this.structure;
        const element = structureToCheck[key];
        if (!element) {
            return false;
        }
        
        // Check conditional rendering
        if (element.conditional) {
            const value = this.attributes[element.conditional];
            return value !== null && value !== false && value !== '';
        }
        
        return true;
    }

    /**
     * Get the built structure
     * 
     * @return {Object} Built structure
     */
    getStructure() {
        return this.structure;
    }

    /**
     * Get the slot element key
     * 
     * @return {string|null} Slot element key or null
     */
    getSlotElement() {
        return this.slotElement;
    }

    /**
     * Get a specific element from structure
     * 
     * @param {string} key - Element key
     * @return {Object|null} Element or null
     */
    getElement(key) {
        return this.structure[key] || null;
    }

    /**
     * Resolve element attributes (static + dynamic)
     * 
     * @param {Object} config - Element config
     * @return {Object} Resolved attributes object
     */
    resolveAttributes(config) {
        const attributes = config.attributes || {};
        
        // Resolve dynamic attributes
        if (config.dynamicAttributes && typeof config.dynamicAttributes === 'object') {
            Object.keys(config.dynamicAttributes).forEach(attrName => {
                const attrConfig = config.dynamicAttributes[attrName];
                const sourceKey = attrConfig.source;
                const transform = attrConfig.transform || 'string';
                
                if (!sourceKey) {
                    return;
                }
                
                const value = this.getNestedValue(this.attributes, sourceKey);

                if (value === null || value === undefined || value === false || value === '') {
                    return;
                }

                const transformedValue = this.transformAttributeValue(value, transform);

                if (transformedValue !== null && transformedValue !== undefined && transformedValue !== false && transformedValue !== '') {
                    attributes[attrName] = transformedValue;
                }
            });
        }
        
        return attributes;
    }

    /**
     * Transform attribute value based on transform type
     * 
     * @param {*} value - Value to transform
     * @param {string} transform - Transform type
     * @return {*} Transformed value
     */
    transformAttributeValue(value, transform) {
        switch (transform) {
            case 'boolToString':
                return value ? 'true' : 'false';
            case 'bool':
                return Boolean(value);
            case 'string':
                return String(value);
            case 'truthy':
                return value ? 'true' : null;
            default:
                return value;
        }
    }

    /**
     * One attribute name may be a single map or stacked maps under "_layers" (multiple ->attribute() chains in PHP DSL).
     *
     * @param {*} attributeConfig
     * @return {Array<Object>}
     */
    expandAttributeConfigLayers(attributeConfig) {
        if (attributeConfig === null || attributeConfig === undefined) {
            return [];
        }
        if (typeof attributeConfig !== 'object' || Array.isArray(attributeConfig)) {
            return [];
        }
        if (Array.isArray(attributeConfig._layers)) {
            return attributeConfig._layers.slice();
        }
        return [attributeConfig];
    }

    /**
     * Build component-level attributes (classes and HTML attributes)
     * This handles base classes, attribute mappings, and custom className
     * 
     * @param {Object} options - Options for building attributes
     * @param {Object} options.additionalAttributes - Additional HTML attributes to add
     * @param {Function} options.customAttributeBuilder - Custom function to modify attributes
     * @return {Object} Component attributes object
     */
    buildComponentAttributes(options = {}) {
        const classes = new ClassFactory();

        // Base classes
        if (this.config.base) {
            classes.apply(this.config.base);
        }

        // Loop through attribute mappings defined in config
        if (this.config.attributes && typeof this.config.attributes === 'object') {
            const attributeMapping = this.config.meta?.attributeMapping || {};
            
            Object.keys(this.config.attributes).forEach(componentPropName => {
                const attributeConfig = this.config.attributes[componentPropName];
                const layers = this.expandAttributeConfigLayers(attributeConfig);

                layers.forEach(layer => {
                    if (!layer || typeof layer !== 'object' || Array.isArray(layer)) {
                        return;
                    }

                    const condition = layer._condition ?? null;
                    if (condition && !this.evaluateCondition(condition)) {
                        return;
                    }

                    let mapping = { ...layer };
                    delete mapping._condition;

                    // Handle responsive attributes (with base/sm/md/lg/xl/responsive structure)
                    if (mapping.base && mapping.responsive) {
                        const blockAttrName = attributeMapping[componentPropName] || componentPropName;
                        const value = this.blockAttributes[blockAttrName];

                        let baseMapping = mapping.base;
                        if (componentPropName === 'verticalSpacing' && window.componentConfig?.common?.verticalSpacingNested) {
                            baseMapping = window.componentConfig.common.verticalSpacingNested;
                        }

                        if (value !== null && value !== undefined && value !== false && value !== '' && baseMapping[value]) {
                            classes.apply(baseMapping[value]);
                        }

                        Object.keys(mapping.responsive).forEach(prop => {
                            const breakpoint = mapping.responsive[prop];
                            const responsiveValue = this.blockAttributes[prop];

                            let responsiveMapping = mapping[breakpoint];
                            if (prop.startsWith('verticalSpacing') && window.componentConfig?.common?.verticalSpacingNested) {
                                responsiveMapping = window.componentConfig.common.verticalSpacingNested;
                            }

                            if (responsiveValue !== null && responsiveValue !== undefined && responsiveValue !== false && responsiveValue !== '' && responsiveMapping && responsiveMapping[responsiveValue]) {
                                classes.apply(responsiveMapping[responsiveValue]);
                            }
                        });
                        return;
                    }

                    const blockAttrName = attributeMapping[componentPropName] || componentPropName;
                    const value = this.blockAttributes[blockAttrName];
                    const lookupValue = typeof value === 'boolean' ? (value ? 'true' : 'false') : value;

                    let mappingToUse = mapping;
                    if (componentPropName === 'verticalSpacing' && window.componentConfig?.common?.verticalSpacingNested) {
                        mappingToUse = window.componentConfig.common.verticalSpacingNested;
                    }

                    if (value !== null && value !== undefined && mappingToUse[lookupValue]) {
                        classes.apply(mappingToUse[lookupValue]);
                    }
                });
            });
        }

        // Handle attribute matrices (e.g., themeColor x themeType)
        if (this.config.attributeMatrices && Array.isArray(this.config.attributeMatrices)) {
            this.config.attributeMatrices.forEach(matrix => {
                const matrixCondition = matrix._condition;
                if (matrixCondition != null && !this.evaluateCondition(matrixCondition)) {
                    return;
                }

                const keys = matrix.keys || [];
                const map = matrix.map || {};
                
                if (keys.length === 0 || !map || typeof map !== 'object') {
                    return;
                }
                
                // Get values for all keys
                const values = keys.map(key => {
                    const rawValue = this.blockAttributes[key];
                    // Convert boolean to string for matrix lookup
                    return typeof rawValue === 'boolean' ? (rawValue ? 'true' : 'false') : rawValue;
                });
                
                // Lookup in matrix: first key -> second key -> classes
                let current = map;
                let found = true;
                
                for (let i = 0; i < values.length; i++) {
                    const value = values[i];
                    
                    if (value === null || value === undefined || value === false || value === '') {
                        // Try default for this dimension
                        if (current.default && typeof current.default === 'string') {
                            classes.apply(current.default);
                            found = false;
                            break;
                        }
                        if (current.default && typeof current.default === 'object') {
                            current = current.default;
                            continue;
                        }
                        found = false;
                        break;
                    }
                    
                    if (current[value] && typeof current[value] === 'object' && !Array.isArray(current[value])) {
                        current = current[value];
                    } else if (current[value] && typeof current[value] === 'string') {
                        // Found final class string
                        classes.apply(current[value]);
                        found = false;
                        break;
                    } else {
                        // Try default
                        if (current.default && typeof current.default === 'string') {
                            classes.apply(current.default);
                        } else if (current.default && typeof current.default === 'object') {
                            current = current.default;
                            continue;
                        }
                        found = false;
                        break;
                    }
                }
                
                // If we still have a string at the end, apply it
                if (found && typeof current === 'string') {
                    classes.apply(current);
                }
            });
        }

        // Apply conditional class rules
        if (this.config.classRules && Array.isArray(this.config.classRules)) {
            this.config.classRules.forEach(rule => {
                const condition = rule.condition;
                const ruleClasses = rule.classes;
                
                if (condition && ruleClasses && this.evaluateCondition(condition)) {
                    classes.apply(ruleClasses);
                }
            });
        }

        // Add custom class if provided
        if (this.blockAttributes.className) {
            classes.apply(this.blockAttributes.className);
        }

        // Build inline styles from styleRules
        const styles = new InlineStyleFactory();
        if (this.config.styleRules && Array.isArray(this.config.styleRules)) {
            this.config.styleRules.forEach(rule => {
                const cssProperty = rule.property;
                const sourceKey = rule.source;
                const transform = rule.transform || 'string';
                const defaultValue = rule.default;
                const styleCondition = rule.condition;

                if (!cssProperty || !sourceKey) {
                    return;
                }

                if (styleCondition !== null && styleCondition !== undefined && !this.evaluateCondition(styleCondition)) {
                    return;
                }

                let value = this.getNestedValue(this.blockAttributes, sourceKey);
                
                // Use default if value is empty
                if ((value === null || value === undefined || value === false || value === '') && defaultValue !== null && defaultValue !== undefined) {
                    value = defaultValue;
                }
                
                if (value === null || value === undefined || value === false || value === '') {
                    return;
                }
                
                // Apply transform
                const transformedValue = this.transformStyleValue(value, transform, cssProperty);
                
                if (transformedValue !== null && transformedValue !== '') {
                    styles.add(cssProperty, transformedValue);
                }
            });
        }

        // Create component attributes object
        const componentAttributes = {
            className: classes.get()
        };

        // Add style attribute if styles were built
        const styleObject = styles.get();
        if (styleObject && Object.keys(styleObject).length > 0) {
            componentAttributes.style = styleObject;
        }

        // Add component name attribute
        if (this.componentName) {
            componentAttributes['data-component'] = this.componentName;
        }

        // Handle component-level dynamic attributes
        if (this.config.dynamicAttributes && typeof this.config.dynamicAttributes === 'object') {
            Object.keys(this.config.dynamicAttributes).forEach(attrName => {
                const attrConfig = this.config.dynamicAttributes[attrName];
                
                // Handle attribute removal rules
                if (attrName === '_remove' && Array.isArray(attrConfig)) {
                    attrConfig.forEach(removeRule => {
                        const removeAttr = removeRule.attribute;
                        const whenCondition = removeRule.when;
                        
                        if (removeAttr && whenCondition) {
                            // Check if condition is truthy (supports dot notation like 'link.href')
                            const value = this.getNestedValue(this.blockAttributes, whenCondition);
                            if (value !== null && value !== undefined && value !== false && value !== '') {
                                delete componentAttributes[removeAttr];
                            }
                        }
                    });
                    return;
                }
                
                // Handle regular dynamic attributes
                const sourceKey = attrConfig.source;
                const transform = attrConfig.transform || 'string';
                const staticValue = attrConfig.value;
                
                // If static value is provided, use it when source is truthy
                if (staticValue !== undefined && staticValue !== null && sourceKey) {
                    const value = this.getNestedValue(this.blockAttributes, sourceKey);
                    if (value !== null && value !== undefined && value !== false && value !== '') {
                        componentAttributes[attrName] = staticValue;
                    }
                    return;
                }
                
                if (!sourceKey) {
                    return;
                }
                
                // Get value (supports dot notation like 'link.href')
                const value = this.getNestedValue(this.blockAttributes, sourceKey);

                if (value === null || value === undefined || value === false || value === '') {
                    return;
                }

                const transformedValue = this.transformAttributeValue(value, transform);

                if (transformedValue !== null && transformedValue !== undefined && transformedValue !== false && transformedValue !== '') {
                    componentAttributes[attrName] = transformedValue;
                }
            });
        }

        // Add additional attributes if provided
        if (options.additionalAttributes && typeof options.additionalAttributes === 'object') {
            Object.assign(componentAttributes, options.additionalAttributes);
        }

        // Allow custom attribute building
        if (options.customAttributeBuilder && typeof options.customAttributeBuilder === 'function') {
            return options.customAttributeBuilder(componentAttributes, this.blockAttributes, this.config);
        }

        return componentAttributes;
    }

    /**
     * Get nested value from object (supports dot notation like 'link.href')
     * 
     * @param {Object} obj - Object to get value from
     * @param {string} key - Dot-notation key (e.g., 'link.href')
     * @return {*} Value or null
     */
    getNestedValue(obj, key) {
        const parts = key.split('.');
        let value = obj;
        
        for (const part of parts) {
            if (value && typeof value === 'object') {
                value = value[part];
            } else {
                return null;
            }
        }
        
        return value;
    }

    /**
     * Transform attribute value based on transform type
     * 
     * @param {*} value - Value to transform
     * @param {string} transform - Transform type
     * @return {*} Transformed value
     */
    transformAttributeValue(value, transform) {
        switch (transform) {
            case 'boolToString':
                return value ? 'true' : 'false';
            case 'bool':
                return Boolean(value);
            case 'string':
                return String(value);
            case 'truthy':
                return value ? 'true' : null;
            default:
                return value;
        }
    }

    /**
     * Transform style value based on transform type
     * 
     * @param {*} value - Value to transform
     * @param {string} transform - Transform type
     * @param {string} cssProperty - CSS property name
     * @return {string|null} Transformed value
     */
    transformStyleValue(value, transform, cssProperty) {
        switch (transform) {
            case 'imageUrl':
                // In JS, imageObject should already be resolved to URL in editor
                // If value is numeric, it's an ID - but we can't resolve it here
                // The editor should pass the resolved URL
                if (typeof value === 'number') {
                    // Can't resolve image ID in builder - should be done in editor
                    return null;
                }
                return String(value);
            case 'cssUrl':
                // Remove existing url() wrapper if present
                const cleaned = String(value).replace(/^url\(|\)$/gi, '');
                return `url(${cleaned})`;
            case 'string':
                return String(value);
            default:
                return String(value);
        }
    }

    /**
     * Evaluate a condition structure
     * 
     * @param {Object|string} condition - Condition structure or simple property name
     * @return {boolean} Whether condition is true
     */
    evaluateCondition(condition) {
        // Simple string condition: check if property is truthy
        if (typeof condition === 'string') {
            const value = this.getNestedValue(this.blockAttributes, condition);
            return value !== null && value !== undefined && value !== false && value !== '';
        }
        
        // Structured condition
        if (!condition || typeof condition !== 'object' || Array.isArray(condition)) {
            return false;
        }
        
        const key = condition.key;
        const operator = condition.operator || 'truthy';
        const expectedValue = condition.value;
        
        if (!key) {
            return false;
        }
        
        const value = this.getNestedValue(this.blockAttributes, key);
        
        switch (operator) {
            case 'truthy':
                return value !== null && value !== undefined && value !== false && value !== '';
            case 'equals':
            case '==':
                return value === expectedValue;
            case 'notEquals':
            case '!=':
                return value !== expectedValue;
            case 'any':
                return this.evaluateAnyCondition(condition);
            case 'all':
                return this.evaluateAllCondition(condition);
            default:
                return false;
        }
    }

    /**
     * Evaluate "any" condition (at least one condition must be true)
     * 
     * @param {Object} condition - Condition structure
     * @return {boolean} Whether any condition is true
     */
    evaluateAnyCondition(condition) {
        const conditions = condition.conditions || [];
        
        for (let i = 0; i < conditions.length; i++) {
            if (this.evaluateCondition(conditions[i])) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Evaluate "all" condition (all conditions must be true)
     * 
     * @param {Object} condition - Condition structure
     * @return {boolean} Whether all conditions are true
     */
    evaluateAllCondition(condition) {
        const conditions = condition.conditions || [];
        
        for (let i = 0; i < conditions.length; i++) {
            if (!this.evaluateCondition(conditions[i])) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Build structure attributes from block attributes
     * Handles attribute mapping automatically
     * 
     * @return {Object} Structure attributes object
     */
    buildStructureAttributes() {
        const attributeMapping = this.config.meta?.attributeMapping || {};
        const structureAttributes = {};
        
        // Convert block attributes to component properties using attributeMapping
        Object.keys(attributeMapping).forEach(componentPropName => {
            const blockAttrName = attributeMapping[componentPropName];
            if (this.blockAttributes[blockAttrName] !== undefined) {
                structureAttributes[componentPropName] = this.blockAttributes[blockAttrName];
            }
        });
        
        // Also include unmapped attributes (if block and component use same name)
        Object.keys(this.blockAttributes).forEach(blockAttrName => {
            const isMapped = Object.values(attributeMapping).includes(blockAttrName);
            if (!isMapped && blockAttrName !== 'className') {
                structureAttributes[blockAttrName] = this.blockAttributes[blockAttrName];
            }
        });
        
        return structureAttributes;
    }

    /**
     * Get complete component data for Gutenberg blocks
     * This is a convenience method that returns everything needed for rendering
     * 
     * @param {Object} options - Options for building attributes
     * @return {Object} Complete component data
     */
    getComponentData(options = {}) {
        // Build structure attributes from block attributes
        const structureAttributes = this.buildStructureAttributes();
        
        // Update builder with structure attributes if they differ
        if (JSON.stringify(structureAttributes) !== JSON.stringify(this.attributes)) {
            this.attributes = structureAttributes;
            this.buildStructure();
        }

        // Build component attributes
        const componentAttributes = this.buildComponentAttributes(options);

        return {
            componentAttributes,
            structure: this.getStructure(),
            slotElement: this.getSlotElement(),
            structureBuilder: this
        };
    }
}
