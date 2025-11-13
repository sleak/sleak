/**
 * WordPress dependencies
 */
import { RichText } from '@wordpress/block-editor';

/**
 * Save function for dynamic block
 * Saves the RichText content so it's available in render.php as $content
 * The actual rendering is done server-side via render.php
 */
export default function Save({ attributes }) {
    const { label } = attributes;
    
    // Save the RichText content - this will be available as $content in render.php
    return <RichText.Content value={label} tagName="span" />;
}