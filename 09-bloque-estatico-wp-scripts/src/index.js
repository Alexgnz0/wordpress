/**
 * Lesson 09 — block entry point.
 *
 * registerBlockType reads the metadata from the imported block.json and wires
 * the edit (editor UI) and save (serialized markup) components.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';
import save from './save';

import './style.scss';
import './editor.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save,
} );
