/**
 * WordPress dependencies
 */
import { 
    useBlockProps, 
    InnerBlocks, 
    InspectorControls,
    BlockControls,
    BlockVerticalAlignmentToolbar,
    store as blockEditorStore
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { 
    PanelBody, 
    RangeControl,
    Button
} from '@wordpress/components';
import { SVG, Path } from '@wordpress/components';
import { useDispatch } from '@wordpress/data';
import ClassFactory from '@utilities/classFactory';

const ALLOWED_BLOCKS = ['sleak/grid-column'];

const TEMPLATES = [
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
        name: 'centered-2',
        title: __('2 Columns (Centered)', 'sleak'),
        icon: <SVG width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H9V34H39Z" fill="#E5E5E5"/>
            <Path fillRule="evenodd" clipRule="evenodd" d="M39 12C40.1046 12 41 12.8954 41 14V34C41 35.1046 40.1046 36 39 36H9C7.89543 36 7 35.1046 7 34V14C7 12.8954 7.89543 12 9 12H39ZM39 34V14H9V34H39Z" fill="none" stroke="#000" strokeWidth="1.5"/>
            <Path fillRule="evenodd" clipRule="evenodd" d="M32 14H16V24H32V14Z" fill="#000"/>
            <Path fillRule="evenodd" clipRule="evenodd" d="M39 26H9V34H39V26Z" fill="#000"/>
        </SVG>,
        templateLock: false,
        template: [
            [
                'sleak/grid-column',
                {
                    size: 12,
                    sizeMd: 8,
                    startMd: 3,
                    sizeXl: 6,
                    startXl: 4,
                },
                [
                    ['core/heading', { level: 2, content: __('Title column', 'sleak') }],
                    ['core/paragraph', { content: __('This is the main content area in a centered two-column layout. The content is centered and takes up a reasonable amount of space for optimal readability.', 'sleak') }]
                ]
            ],
            [
                'sleak/grid-column',
                {
                    size: 12,
                },
                [
                    ['core/heading', { level: 3, content: __('Main content area', 'sleak') }],
                    ['core/paragraph', { content: __('This is the main content area.', 'sleak') }]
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

const getColumnsTemplate = (templateName) => {
    const template = TEMPLATES.find((t) => t.name === templateName);
    return template ? template.template : [];
};

const getColumnsTemplateLock = (templateName) => {
    const template = TEMPLATES.find((t) => t.name === templateName);
    return template ? template.templateLock : false;
};

/**
 * Edit function that renders in the admin
 */
export default function Edit({ attributes, setAttributes, clientId }) {
    const { replaceInnerBlocks } = useDispatch(blockEditorStore);
    const blockProps = useBlockProps();
    
    const {
        gap,
        gapSm,
        gapMd,
        gapLg,
        gapXl,
        verticalAlign,
        template: selectedTemplateName = '1'
    } = attributes;

    // Get config from localized script
    const config = window.sleakConfig?.grid || {};
    
    const classes = new ClassFactory();

    // Base grid class
    classes.apply('grid');

    // Column count (default to 12 if not specified)
    if (config.cols && config.cols[12]) {
        classes.apply(config.cols[12]);
    }

    // Responsive gaps
    const responsiveGaps = {gapSm: 'gapSm', gapMd: 'gapMd', gapLg: 'gapLg', gapXl: 'gapXl'};

    // Base gap
    if (gap !== false && gap !== null && gap !== undefined) {
        if (config.gap && config.gap[gap] !== undefined) {
            classes.apply(config.gap[gap]);
        }
    }

    // Loop through responsive gaps
    Object.keys(responsiveGaps).forEach((prop) => {
        const value = attributes[prop];
        const configKey = responsiveGaps[prop];
        if (value !== false && value !== null && value !== undefined) {
            if (config[configKey] && config[configKey][value] !== undefined) {
                classes.apply(config[configKey][value]);
            }
        }
    });

    // Align classes
    if (verticalAlign && config.align && config.align[verticalAlign]) {
        classes.apply(config.align[verticalAlign]);
    }

    // Add block className if present
    if (blockProps.className) {
        classes.apply(blockProps.className);
    }

    const updatedBlockProps = {
        ...blockProps,
        className: classes.get()
    };

    const onTemplateChange = (newSelectedTemplateName) => {
        const selectedTemplate = TEMPLATES.find(t => t.name === newSelectedTemplateName);
        
        if (selectedTemplate) {
            setAttributes({ template: newSelectedTemplateName });
        }
    };

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={verticalAlign}
                    onChange={(verticalAlign) => setAttributes({ verticalAlign })}
                />
            </BlockControls>

            <InspectorControls>
                <PanelBody title={__('Gap Settings', 'sleak')} initialOpen={true}>
                    <RangeControl
                        label={__('Gap', 'sleak')}
                        value={gap}
                        onChange={(value) => setAttributes({ gap: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Gap (Small)', 'sleak')}
                        value={gapSm}
                        onChange={(value) => setAttributes({ gapSm: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Gap (Medium)', 'sleak')}
                        value={gapMd}
                        onChange={(value) => setAttributes({ gapMd: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Gap (Large)', 'sleak')}
                        value={gapLg}
                        onChange={(value) => setAttributes({ gapLg: value })}
                        min={0}
                        max={12}
                    />
                    <RangeControl
                        label={__('Gap (Extra Large)', 'sleak')}
                        value={gapXl}
                        onChange={(value) => setAttributes({ gapXl: value })}
                        min={0}
                        max={12}
                    />
                </PanelBody>
            </InspectorControls>

            {!selectedTemplateName ? (
                <div {...updatedBlockProps}>
                    <div style={{ 
                        padding: '40px', 
                        textAlign: 'center',
                        background: '#f0f0f0',
                        borderRadius: '4px',
                        gridColumn: 'auto / span 12'
                    }}>
                        <h3 style={{ margin: '0 0 20px' }}>{__('Choose a layout', 'sleak')}</h3>
                        <div style={{ 
                            display: 'grid', 
                            gridTemplateColumns: 'repeat(auto-fit, minmax(120px, 1fr))',
                            gap: '16px',
                            maxWidth: '600px',
                            margin: '0 auto',
                        }}>
                            {TEMPLATES.map((template) => (
                                <Button
                                    key={template.name}
                                    onClick={() => onTemplateChange(template.name)}
                                    style={{
                                        display: 'flex',
                                        flexDirection: 'column',
                                        alignItems: 'center',
                                        gap: '8px',
                                        padding: '16px',
                                        height: 'auto',
                                        background: '#fff',
                                        border: '1px solid #ddd',
                                        borderRadius: '4px'
                                    }}
                                >
                                    <div style={{ 
                                        width: '48px', 
                                        height: '48px',
                                        display: 'flex',
                                        alignItems: 'center',
                                        justifyContent: 'center'
                                    }}>
                                        {template.icon}
                                    </div>
                                    <span style={{ fontSize: '12px' }}>{template.title}</span>
                                </Button>
                            ))}
                        </div>
                    </div>
                </div>
            ) : (
                <div {...updatedBlockProps}>
                    <InnerBlocks
                        allowedBlocks={ALLOWED_BLOCKS}
                        template={getColumnsTemplate(selectedTemplateName)}
                        templateLock={getColumnsTemplateLock(selectedTemplateName)}
                    />
                </div>
            )}
        </>
    );
}