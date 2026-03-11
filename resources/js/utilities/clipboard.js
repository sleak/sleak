const { __ } = wp.i18n;

/**
 * Update button feedback text (either .copy-text element or entire button)
 * @param {string} buttonId - The ID of the button element
 * @param {string} successText - Text to show when copied
 * @param {number} duration - Duration in ms to show success feedback
 */
function updateButtonFeedback(buttonId, successText, duration) {
    const button = document.getElementById(buttonId);
    if (!button) {
        return;
    }

    // Check if button has a .copy-text element
    const copyTextElement = button.querySelector('.copy-text');
    
    if (copyTextElement) {
        // Replace only the .copy-text element's text
        const originalText = copyTextElement.textContent;
        copyTextElement.textContent = successText;
        
        setTimeout(() => {
            copyTextElement.textContent = originalText;
        }, duration);
    } else {
        // Replace entire button text (fallback)
        const originalText = button.textContent;
        button.textContent = successText;
        
        setTimeout(() => {
            button.textContent = originalText;
        }, duration);
    }
}

/**
 * Copy text from an input field to clipboard
 * @param {string} inputId - The ID of the input element containing text to copy
 * @param {Object} options - Optional configuration
 * @param {string} options.buttonId - Optional button ID to show feedback on
 * @param {string} options.successText - Text to show on button when copied (default: 'Copied!')
 * @param {number} options.duration - Duration in ms to show success feedback (default: 2000)
 * @returns {Promise<boolean>} - Returns true if copy was successful, false otherwise
 */
export function copyToClipboard(inputId, options = {}) {
    const {
        buttonId = null,
        successText = __('Copied!', 'sleak'),
        duration = 2000
    } = options;

    const input = document.getElementById(inputId);
    if (!input) {
        console.warn(`Clipboard: Input element with ID "${inputId}" not found`);
        return Promise.resolve(false);
    }
    
    input.select();
    input.setSelectionRange(0, 99999); // For mobile devices
    
    return navigator.clipboard.writeText(input.value).then(() => {
        // Show feedback on button if provided
        if (buttonId) {
            updateButtonFeedback(buttonId, successText, duration);
        }
        
        return true;
    }).catch(() => {
        // Fallback for older browsers
        try {
            input.select();
            document.execCommand('copy');
            
            // Show feedback on button if provided
            if (buttonId) {
                updateButtonFeedback(buttonId, successText, duration);
            }
            
            return true;
        } catch (e) {
            console.error('Clipboard: Failed to copy text', e);
            return false;
        }
    });
}

/**
 * Copy share link to clipboard (specific implementation for share links)
 * @param {string} componentId - The Livewire component ID
 */
export function copyShareLink(componentId) {
    return copyToClipboard(
        `share-link-input-${componentId}`,
        {
            buttonId: `copy-button-${componentId}`,
            successText: __('Copied!', 'sleak'),
            duration: 2000
        }
    );
}

// Make functions available globally for use in onclick handlers
if (typeof window !== 'undefined') {
    window.copyToClipboard = copyToClipboard;
    window.copyShareLink = copyShareLink;
}
