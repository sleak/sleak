/**
 * InlineStyleFactory class for managing inline styles.
 */
class InlineStyleFactory {
    constructor() {
        this.style = [];
        this.styleObject = {};
    }

    /**
     * Adds a new style entry.
     * @param {string} property - The CSS property.
     * @param {string} value - The CSS value.
     */
    add(property, value) {
        if (property !== '' && value !== '') {
            this.style.push({ prop: property, value: value });
            this.join();
        }
    }

    /**
     * Returns the combined style object.
     * @returns {Object} The combined style object.
     */
    get() {
        return this.styleObject;
    }

    /**
     * Checks if a particular property exists in the style entries.
     * @param {string} search - The property to search for.
     * @returns {boolean} True if the property exists, false otherwise.
     */
    isSet(search) {
        return this.style.some(styleEntry => styleEntry.prop === search);
    }

    /**
     * Converts CSS property names to camelCase for React.
     * @param {string} prop - The CSS property name.
     * @returns {string} The camelCase property name.
     */
    toCamelCase(prop) {
        // Don't convert custom properties
        if (prop.startsWith('--')) {
            return prop;
        }
        return prop.replace(/-([a-z])/g, (g) => g[1].toUpperCase());
    }

    /**
     * Combines the style entries into a React style object.
     */
    join() {
        this.styleObject = this.style.reduce((obj, styleEntry) => {
            const prop = this.toCamelCase(styleEntry.prop);
            let value = styleEntry.value;

            // Handle background-image URL
            if (prop === 'backgroundImage' && !value.startsWith('var(')) {
                // Remove any existing url() wrapper to prevent double wrapping
                value = value.replace(/^url\(|\)$/g, '');
                value = `url(${value})`;
            }

            obj[prop] = value;
            return obj;
        }, {});
    }
}

export default InlineStyleFactory;
