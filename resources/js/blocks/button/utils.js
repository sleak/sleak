import ClassFactory from '@utilities/classFactory';

export function getButtonAttributes(attributes) {
    const classes = new ClassFactory();

    const {
        element,
        themeType = 'solid',
        themeColor,
        size = 'md',
        chevron,
        pill,
        type,
        display,
        link
    } = attributes;

    // Base button classes
    classes.apply('inline-flex items-center justify-center font-semibold transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 no-underline contrast-more:ring-1 contrast-more:ring-black');

    // Map WordPress color slugs to button color system
    // Map both the -500 slugs and the button color values for backward compatibility
    const colorMapping = {
        'primary-500': 'primary',
        'secondary-500': 'secondary',
        'green-500': 'success',
        'red-500': 'danger',
        'yellow-500': 'warning',
        // Also support direct button color values
        'primary': 'primary',
        'secondary': 'secondary',
        'success': 'success',
        'danger': 'danger',
        'warning': 'warning',
    };

    // Get mapped color value (defaults to original if no mapping exists)
    const mappedColor = themeColor ? (colorMapping[themeColor] || themeColor) : null;

    // Theme type and color combinations
    switch (mappedColor) {
        case 'primary':
            if (themeType === 'outline') {
                classes.apply('border border-primary-500 !text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600');
            } else {
                classes.apply('bg-primary-500 !text-white shadow-sm hover:bg-primary-600 focus-visible:outline-primary-600');
            }
            break;
        case 'secondary':
            if (themeType === 'outline') {
                classes.apply('border border-secondary-300 !text-secondary-700 hover:bg-secondary-50 focus-visible:outline-secondary-600');
            } else {
                classes.apply('bg-secondary-500 !text-white shadow-sm hover:bg-secondary-600 focus-visible:outline-secondary-600');
            }
            break;
        case 'success':
            if (themeType === 'outline') {
                classes.apply('border border-green-500 !text-green-600 hover:bg-green-50 focus-visible:outline-green-600');
            } else {
                classes.apply('bg-green-500 !text-white shadow-sm hover:bg-green-600 focus-visible:outline-green-600');
            }
            break;
        case 'danger':
            if (themeType === 'outline') {
                classes.apply('border border-red-500 !text-red-600 hover:bg-red-50 focus-visible:outline-red-600');
            } else {
                classes.apply('bg-red-500 !text-white shadow-sm hover:bg-red-500 focus-visible:outline-red-600');
            }
            break;
        case 'warning':
            if (themeType === 'outline') {
                classes.apply('border border-yellow-500 !text-yellow-600 hover:bg-yellow-50 focus-visible:outline-yellow-600');
            } else {
                classes.apply('bg-yellow-500 !text-white shadow-sm hover:bg-yellow-600 focus-visible:outline-yellow-600');
            }
            break;
        default:
            if (themeType === 'outline') {
                classes.apply('border border-gray-800 !text-gray-800 hover:bg-gray-100/50 dark:hover:bg-gray-900/20 focus-visible:outline-gray-600');
            } else {
                classes.apply('bg-gray-900 !text-white shadow-sm hover:bg-gray-700 focus-visible:outline-gray-600');
            }
    }

    // Pill styling
    if (pill) {
        classes.apply('rounded-full');
    } else {
        classes.apply('rounded-lg');
    }

    // Size mapping
    switch (size) {
        case 'xs':
            classes.apply('px-3 py-1.5 text-xs');
            break;
        case 'sm':
            classes.apply('px-4 py-2.5 text-sm');
            break;
        case 'md':
            classes.apply('px-6 py-3 text-sm');
            break;
        case 'lg':
            classes.apply('px-7 py-3.5 text-base');
            break;
        case 'xl':
            classes.apply('px-9 py-4 text-lg');
            break;
    }

    // Chevron styling
    if (chevron) {
        classes.apply('gap-x-1');
    }

    // Create button attributes object
    const buttonAttributes = {
        className: classes.get()
    };

    // Add type attribute
    if (type) {
        buttonAttributes.type = type;
    }

    // Handle link attributes
    if (link?.href) {
        buttonAttributes.href = link.href;
        buttonAttributes.role = 'button';
        delete buttonAttributes.type;
    }

    if (link?.title) {
        buttonAttributes.title = link.title;
    }
    if (link?.target) {
        buttonAttributes.target = link.target;
    }
    if (link?.rel) {
        buttonAttributes.rel = link.rel;
    }
    if (link?.download) {
        buttonAttributes.download = link.download;
    }


    // Add display attribute
    if (display) {
        buttonAttributes['data-display'] = display;
    }

    return {
        TagName: link?.href ? 'a' : element || 'button',
        buttonAttributes
    };
} 