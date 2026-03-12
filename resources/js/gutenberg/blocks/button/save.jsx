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
    const safeLabel = typeof label === 'string'
        ? label.replace(/<a\b[^>]*>/gi, '').replace(/<\/a>/gi, '')
        : label;
    
    return <RichText.Content value={safeLabel} tagName="span" />;
}