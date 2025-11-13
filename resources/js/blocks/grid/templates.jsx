/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { SVG, Path } from '@wordpress/components';

export const TEMPLATES = [
    {
        name: '1',
        title: __('1 Column', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H9V34H39Z" /></SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {
                    size: 12,
                },
                [
                    ['core/heading', { level: 2, content: __('Single column layout', 'sleak') }],
                    ['core/paragraph', { content: __('This is a single column layout. You can add any content here including text, images, buttons, and other blocks. This example text will help you see how your content will look in this layout.', 'sleak') }],
                ]
            ],
        ],
    },
    {
        name: '6-6',
        title: __('2 Columns (6:6)', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H25V34H39ZM23 34H9V14H23V34Z" /></SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 6,
                },
                [
                    ['core/heading', { level: 2, content: __('Left Column', 'sleak') }],
                    ['core/paragraph', { content: __('This is the left column in a two-column layout. On mobile devices, this content will stack above the right column. On medium screens and larger, both columns will display side by side.', 'sleak') }],
                ]
            ],
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 6,
                },
                [
                    ['core/heading', { level: 2, content: __('Right Column', 'sleak') }],
                    ['core/paragraph', { content: __('This is the right column in a two-column layout. You can add different types of content here such as images, forms, or additional text content to complement the left column.', 'sleak') }],
                ]
            ],
        ],
    },
    {
        name: '4-8',
        title: __('2 Columns (4:8)', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H20V34H39ZM18 34H9V14H18V34Z" /></SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 6,
                    startLg: 4,
                },
                [
                    ['core/heading', { level: 3, content: __('Column', 'sleak') }],
                    ['core/paragraph', { content: __('This is a smaller sidebar column. It\'s perfect for navigation, contact information, or supplementary content that doesn\'t need as much space as the main content area.', 'sleak') }]
                ]
            ],
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 6,
                    startLg: 8,
                },
                [
                    ['core/heading', { level: 2, content: __('Column', 'sleak') }],
                    ['core/paragraph', { content: __('You can add multiple paragraphs, images, and other content blocks here to create rich, engaging content for your visitors.', 'sleak') }]
                ]
            ],
        ],
    },
    {
        name: '8-4',
        title: __('2 Columns (8:4)', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H30V34H39ZM28 34H9V14H28V34Z" /></SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 6,
                    startLg: 8,
                },
                [
                    ['core/heading', { level: 2, content: __('Column', 'sleak') }],
                    ['core/paragraph', { content: __('This is the primary content area that takes up most of the available space. It\'s perfect for detailed articles, product descriptions, or any content that needs to be the main focus of the page.', 'sleak') }],
                ]
            ],
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 6,
                    startLg: 4,
                },
                [
                    ['core/heading', { level: 3, content: __('Column', 'sleak') }],
                    ['core/paragraph', { content: __('This smaller column is great for quick links, contact details, or related content that supports the main article without taking up too much space.', 'sleak') }]
                ]
            ],
        ],
    },
    {
        name: '4-4-4',
        title: __('3 Columns (4:4:4)', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><Path fillRule="evenodd" d="M41 14a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v20a2 2 0 0 0 2 2h30a2 2 0 0 0 2-2V14zM28.5 34h-9V14h9v20zm2 0V14H39v20h-8.5zm-13 0H9V14h8.5v20z" /></SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 4,
                },
                [
                    ['core/heading', { level: 3, content: __('Column One', 'sleak') }],
                    ['core/paragraph', { content: __('This is the first column in a three-column layout. Each column gets equal space and can contain different types of content such as features, services, or product highlights.', 'sleak') }]
                ]
            ],
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 4,
                },
                [
                    ['core/heading', { level: 3, content: __('Column Two', 'sleak') }],
                    ['core/paragraph', { content: __('This is the second column. Three-column layouts are great for comparing features, displaying testimonials, or organizing content into logical groups.', 'sleak') }]
                ]
            ],
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 4,
                },
                [
                    ['core/heading', { level: 3, content: __('Column Three', 'sleak') }],
                    ['core/paragraph', { content: __('This is the third column. On mobile devices, all three columns will stack vertically for better readability and user experience.', 'sleak') }]
                ]
            ],
        ],
    },
    {
        name: 'custom',
        title: __('Custom', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H9V34H39Z" /></SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {},
                [
                    ['core/heading', { level: 2, content: __('Custom Layout', 'sleak') }],
                    ['core/paragraph', { content: __('This is a custom grid layout. You can add as many columns as you need and customize their sizes and positioning to create the perfect layout for your content.', 'sleak') }]
                ]
            ],
        ],
    },
];

/**
 * Get template array for a given template name
 *
 * @param {string} templateName - Name of the template
 * @return {Array} Template array
 */
export const getColumnsTemplate = (templateName) => {
    const template = TEMPLATES.find((t) => t.name === templateName);
    return template ? template.template : [];
};

/**
 * Get template lock status for a given template name
 *
 * @param {string} templateName - Name of the template
 * @return {boolean} Template lock status
 */
export const getColumnsTemplateLock = (templateName) => {
    const template = TEMPLATES.find((t) => t.name === templateName);
    return template ? template.templateLock : false;
};

