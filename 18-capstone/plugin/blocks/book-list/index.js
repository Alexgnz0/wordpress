/**
 * Editor script for the "Book List" dynamic block.
 *
 * The block renders on the server (see BookListBlock::render), so the editor
 * side only needs a registration with a simple controls + ServerSideRender
 * preview. Built with @wordpress/scripts: `wp-scripts build blocks/book-list`.
 *
 * TODO (exercise): replace the placeholder edit() with a real <InspectorControls>
 *   panel exposing the `count` attribute through a RangeControl, and preview the
 *   output with <ServerSideRender block="book-reviews/book-list" />.
 */
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';

registerBlockType( metadata.name, {
	edit() {
		const blockProps = useBlockProps();

		return (
			<div { ...blockProps }>
				<ServerSideRender block={ metadata.name } />
				<p>{ __( 'Book List (preview)', 'lesson-18' ) }</p>
			</div>
		);
	},
	// Dynamic block: nothing is saved to post content but the attributes.
	save() {
		return null;
	},
} );
