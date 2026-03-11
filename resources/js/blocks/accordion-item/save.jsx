/**
 * WordPress dependencies
 */
import { InnerBlocks } from '@wordpress/block-editor';

/**
 * Save function - saves InnerBlocks content, rendering handled by render.php
 */
export default function Save() {    
    return (
        <InnerBlocks.Content />
    );
}

