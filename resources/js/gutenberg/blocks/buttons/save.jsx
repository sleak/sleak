import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import { Buttons } from '@gutenberg/components';

export default function Save({ attributes }) {
    const { wrap, gap, verticalAlign, justify } = attributes;
    const blockProps = useBlockProps.save();

    return (
        <Buttons
            wrap={wrap}
            gap={gap}
            verticalAlign={verticalAlign}
            justify={justify}
            blockProps={blockProps}
        >
            <InnerBlocks.Content />
        </Buttons>
    );
}
