/**
 * WordPress dependencies
 */
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

/**
 * Internal dependencies
 */
import { getGapClass } from '@gutenberg/utilities/gapClasses.js';

export default function Save({ attributes }) {
    const { gap, wrap } = attributes;
    const wrapClass = wrap ? 'flex-wrap' : 'flex-nowrap';
    const blockProps = useBlockProps.save({
        className: `flex flex-row ${getGapClass(gap)} ${wrapClass}`,
    });

    return (
        <div {...blockProps}>
            <InnerBlocks.Content />
        </div>
    );
}
