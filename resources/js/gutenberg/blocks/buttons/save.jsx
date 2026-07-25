/**
 * WordPress dependencies
 */
import { InnerBlocks } from '@wordpress/block-editor';

/**
 * Dynamic block — frontend rendered via render.php.
 */
export default function Save() {
    return <InnerBlocks.Content />;
}
