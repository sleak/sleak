/**
 * WordPress dependencies
 */
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import ClassFactory from '@utilities/classFactory';

/**
 * Save function that renders on the frontend
 */
export default function Save({ attributes }) {
    const { wrap, gap, verticalAlign, justify } = attributes;
    const classes = new ClassFactory();

    // Base flex container
    classes.apply('flex');
    
    if (wrap) {
        classes.apply('flex-wrap');
    }
    
    if (gap) {
        classes.apply(`gap-${gap}`);
    }
    
    // Map justify values to Tailwind classes
    if (justify) {
        const justifyMap = {
            'left': 'justify-start',
            'center': 'justify-center',
            'right': 'justify-end',
            'space-between': 'justify-between',
            'space-around': 'justify-around',
            'space-evenly': 'justify-evenly',
        };
        classes.apply(justifyMap[justify] || `justify-${justify}`);
    }
    
    // Map verticalAlign values to Tailwind classes
    if (verticalAlign) {
        const alignMap = {
            'top': 'items-start',
            'center': 'items-center',
            'bottom': 'items-end',
            'stretch': 'items-stretch',
            'baseline': 'items-baseline',
        };
        
        classes.apply(alignMap[verticalAlign] || `items-${verticalAlign}`);
    }

    const blockProps = useBlockProps.save({
        className: classes.get()
    });

    return (
        <div {...blockProps}>
            <InnerBlocks.Content />
        </div>
    );
}