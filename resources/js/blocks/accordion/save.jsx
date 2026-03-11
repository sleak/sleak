/**
 * WordPress dependencies
 */
import { InnerBlocks } from '@wordpress/block-editor';
/**
 * Save function that renders on the frontend
 */
export default function Save({ attributes }) {    
    return (
        <InnerBlocks.Content />
    );
}

