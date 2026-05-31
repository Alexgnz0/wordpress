/**
 * Lesson 10 — dynamic block entry point.
 *
 * No save component is provided: a dynamic block is rendered server-side via
 * the "render" file declared in block.json, so save returns null.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
