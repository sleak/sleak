/**
 * WordPress dependencies
 */
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

/**
 * Internal dependencies
 */
import { getGapClass } from '@gutenberg/utilities/gapClasses.js';

export default function Save({ attributes }) {
    const { gap } = attributes;
    const blockProps = useBlockProps.save({
        className: `flex flex-col ${getGapClass(gap)}`,
    });

    return (
        <div {...blockProps}>
            <InnerBlocks.Content />
        </div>
    );
}
