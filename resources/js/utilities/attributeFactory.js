/**
 * AttributeFactory - Builds HTML/React attribute objects
 *
 * Mirrors PHP AttributeFactory concept for JS. Use for building
 * attribute objects to spread onto DOM elements or React components.
 */
class AttributeFactory {
    constructor() {
        this.attributes = {};
    }

    /**
     * Add an attribute.
     * For React compatibility: 'class' is stored as 'className'
     *
     * @param {string} name - Attribute name (use 'class' for className in React)
     * @param {string|number|boolean} value - Attribute value
     * @returns {AttributeFactory}
     */
    add(name = '', value = '') {
        if (name && value !== '' && value !== undefined && value !== null) {
            const key = name === 'class' ? 'className' : name;
            if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
                this.attributes[key] = JSON.stringify(value);
            } else {
                this.attributes[key] = String(value);
            }
        }
        return this;
    }

    /**
     * Add a data attribute (data-{name})
     *
     * @param {string} name - Data attribute name (without 'data-' prefix)
     * @param {string|number|boolean} value - Attribute value
     * @returns {AttributeFactory}
     */
    data(name = '', value = '') {
        if (name && value !== '' && value !== undefined && value !== null) {
            const key = `data-${name}`;
            if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
                this.attributes[key] = JSON.stringify(value);
            } else {
                this.attributes[key] = String(value);
            }
        }
        return this;
    }

    /**
     * Remove an attribute
     *
     * @param {string} name - Attribute name (use 'className' or 'data-component' etc.)
     * @returns {AttributeFactory}
     */
    remove(name) {
        if (name) {
            const key = name === 'class' ? 'className' : name;
            delete this.attributes[key];
        }
        return this;
    }

    /**
     * Get attributes as object (for React spreading)
     *
     * @returns {Object}
     */
    toArray() {
        return { ...this.attributes };
    }

    /**
     * Alias for toArray() - returns props suitable for React element spreading
     *
     * @returns {Object}
     */
    toProps() {
        return this.toArray();
    }
}

export default AttributeFactory;
