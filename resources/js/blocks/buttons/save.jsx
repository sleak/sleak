/**
 * WordPress dependencies
 */
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import { getButtonsAttributes } from './attributes';

/**
 * Save function that renders on the frontend
 */
export default function Save({ attributes }) {
    const config = window.componentConfig?.buttons || {};
    const commonConfig = window.componentConfig?.common || {};
    
    const buttonsAttributes = getButtonsAttributes(attributes, config, commonConfig);

    const blockProps = useBlockProps.save({
        className: buttonsAttributes.className
    });

    return (
        <div {...blockProps}>
            <InnerBlocks.Content />
        </div>
    );
}