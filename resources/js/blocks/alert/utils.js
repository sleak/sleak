import ClassFactory from '@utilities/classFactory';

export function getAlertAttributes(attributes) {
    const classes = new ClassFactory();

    const {
        themeColor = 'info',
        className
    } = attributes;

    // Base alert classes
    classes.apply('rounded-lg border p-4 contrast-more:ring-1 contrast-more:ring-black');

    // Type-based styling (themeColor maps to type in Laravel component)
    switch (themeColor) {
        case 'success':
            classes.apply('bg-green-50 border-green-200');
            break;
        case 'warning':
            classes.apply('bg-orange-50 border-orange-200');
            break;
        case 'error':
            classes.apply('bg-red-50 border-red-200');
            break;
        case 'info':
        default:
            classes.apply('bg-blue-50 border-blue-200');
            break;
    }

    // Add custom class if provided
    if (className) {
        classes.apply(className);
    }

    // Create alert attributes object
    const alertAttributes = {
        className: classes.get(),
        role: 'alert'
    };

    return {
        alertAttributes
    };
} 