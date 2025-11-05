class ClassFactory {
    constructor() {
        this.classes = [];
        this.classString = '';
    }

    /**
     * Adds one or more class names to the list.
     * @param {string|string[]} classNames - A single class name or an array of class names.
     */
    add(classNames = '') {
        const classArray = typeof classNames === 'string' ? [classNames] : classNames;
        classArray.forEach(className => {
            if (className && !this.classes.includes(className)) {
                this.classes.push(className.trim());
            }
        });

        this.join();
    }

    /**
     * Applies Tailwind CSS classes (alias for add()).
     * @param {string|string[]} classNames - A single class name or an array of class names.
     */
    apply(classNames = '') {
        this.add(classNames);
    }

    /**
     * Retrieves the concatenated string of class names.
     */
    get() {
        return this.classString;
    }

 

    /**
     * Removes a class name from the list.
     * @param {string} remove - The class name to remove.
     */
    remove(remove) {
        const index = this.classes.indexOf(remove);
        if (index !== -1) {
            this.classes.splice(index, 1);
            this.join();
            return true;
        }
        return false;
    }

    /**
     * Joins all class names into a single string and updates classString.
     */
    join() {
        if (this.classes.length) {
            this.classString = this.classes.join(' ').trim();
        }
    }
}

export default ClassFactory;
