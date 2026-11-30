import { defineComponent } from '@core/components/registry.js';
export function combobox(config = {}) {
    // Ensure config is an object
    if (!config || typeof config !== 'object') {
        config = {};
    }
    
    return {
        multiple: config.multiple || false,
        searchable: config.searchable || false,
        allOptions: config.options || [],
        options: config.options || [],
        displayOptions: config.options || [],
        isOpen: false,
        openedWithKeyboard: false,
        selectedOption: config.initialSelected || null,
        selectedOptions: [],
        placeholder: config.placeholder || 'Please Select',
        wireModel: config.wireModel || null,

        init() {
            // Initialize display options
            if (this.searchable) {
                this.displayOptions = this.allOptions;
            } else {
                this.displayOptions = this.options;
            }

            // Initialize selected values for multiple mode
            if (this.multiple && config.initialSelected) {
                if (Array.isArray(config.initialSelected) && config.initialSelected.length > 0) {
                    // Check if it's an array of option objects or just values
                    if (typeof config.initialSelected[0] === 'object' && config.initialSelected[0] !== null) {
                        // Extract values from option objects
                        this.selectedOptions = config.initialSelected.map(opt => opt.value || opt.label);
                    } else {
                        // It's already an array of values
                        this.selectedOptions = config.initialSelected;
                    }
                    this.updateHiddenField();
                }
            }
        },

        getDisplayText() {
            if (this.multiple) {
                const count = this.selectedOptions.length;
                if (count === 0) return this.placeholder;
                
                // Get labels for selected values
                const selectedLabels = this.selectedOptions.map(val => {
                    const option = this.allOptions.find(opt => opt.value === val);
                    return option ? option.label : val;
                });
                
                // Join with comma
                return selectedLabels.join(', ');
            } else {
                return this.selectedOption ? this.selectedOption.label : this.placeholder;
            }
        },

        setLabelText() {
            // Alias for getDisplayText for multi-select compatibility
            return this.getDisplayText();
        },

        toggle() {
            if (this.isOpen || this.openedWithKeyboard) {
                this.isOpen = false;
                this.openedWithKeyboard = false;
            } else {
                this.openWithKeyboard();
            }
        },

        openWithKeyboard() {
            this.isOpen = true;
            this.openedWithKeyboard = true;
            this.$nextTick(() => {
                if (this.$refs.optionsList) {
                    this.$focus.within(this.$refs.optionsList).first();
                }
            });
        },

        setSelectedOption(option) {
            if (!this.multiple) {
                this.selectedOption = option;
                this.isOpen = false;
                this.openedWithKeyboard = false;
                if (this.$refs.hiddenTextField) {
                    this.$refs.hiddenTextField.value = option.value;
                    this.$refs.hiddenTextField.dispatchEvent(new Event('input', { bubbles: true }));
                }
                if (this.wireModel && this.$wire) {
                    this.$wire.set(this.wireModel, option.value);
                }
            }
        },

        handleOptionToggle(option) {
            if (!this.multiple) return;
            
            // Handle checkbox toggle
            if (typeof option === 'object' && option !== null && 'value' in option) {
                // Option object passed
                const index = this.selectedOptions.indexOf(option.value);
                if (index > -1) {
                    this.selectedOptions.splice(index, 1);
                } else {
                    this.selectedOptions.push(option.value);
                }
            } else if (option && 'checked' in option) {
                // Checkbox element passed (from $el)
                if (option.checked) {
                    this.selectedOptions.push(option.value);
                } else {
                    this.selectedOptions = this.selectedOptions.filter(
                        (opt) => opt !== option.value,
                    );
                }
            }
            
            this.updateHiddenField();
            // Don't close dropdown in multi-select mode - user can select multiple options
        },

        isSelected(option) {
            if (!this.multiple) return false;
            return this.selectedOptions.includes(option.value);
        },

        updateHiddenField() {
            if (this.$refs.hiddenTextField) {
                if (this.multiple) {
                    this.$refs.hiddenTextField.value = this.selectedOptions.join(',');
                } else if (this.selectedOption) {
                    this.$refs.hiddenTextField.value = this.selectedOption.value;
                }
                this.$refs.hiddenTextField.dispatchEvent(new Event('input', { bubbles: true }));
            }
            if (this.wireModel && this.$wire) {
                const value = this.multiple
                    ? this.selectedOptions.join(',')
                    : (this.selectedOption ? this.selectedOption.value : '');
                this.$wire.set(this.wireModel, value);
            }
        },

        getFilteredOptions(query) {
            if (!this.searchable) return;
            
            this.displayOptions = this.allOptions.filter((option) =>
                option.label.toLowerCase().includes(query.toLowerCase()),
            );
            
            if (this.displayOptions.length === 0) {
                if (this.$refs.noResultsMessage) {
                    this.$refs.noResultsMessage.classList.remove('hidden');
                }
            } else {
                if (this.$refs.noResultsMessage) {
                    this.$refs.noResultsMessage.classList.add('hidden');
                }
            }
        },

        getSearchInput() {
            // Handle both direct input reference and input component wrapper
            if (this.$refs.searchField) {
                // If it's the input element directly
                if (this.$refs.searchField.tagName === 'INPUT') {
                    return this.$refs.searchField;
                }
                // If it's a wrapper (from input component), find the input inside
                const input = this.$refs.searchField.querySelector('input');
                return input || this.$refs.searchField;
            }
            return null;
        },

        highlightFirstMatchingOption(pressedKey) {
            // Skip if Enter key is pressed
            if (pressedKey === 'Enter') return;

            // Skip if searchable and search field is focused
            const searchInput = this.getSearchInput();
            if (this.searchable && searchInput && document.activeElement === searchInput) {
                return;
            }

            const option = this.displayOptions.find((item) =>
                item.label.toLowerCase().startsWith(pressedKey.toLowerCase()),
            );
            
            if (option) {
                const index = this.displayOptions.indexOf(option);
                const allOptions = this.$el.querySelectorAll('.combobox-option');
                if (allOptions[index]) {
                    allOptions[index].focus();
                }
            }
        },

        handleKeydownOnOptions(event) {
            if (!this.searchable) return;
            
            // If the user presses backspace or the alpha-numeric keys, focus on the search field
            if ((event.keyCode >= 65 && event.keyCode <= 90) || (event.keyCode >= 48 && event.keyCode <= 57) || event.keyCode === 8) {
                const searchInput = this.getSearchInput();
                if (searchInput) {
                    searchInput.focus();
                }
            }
        },
    };
}

export const descriptor = defineComponent('combobox', combobox);
