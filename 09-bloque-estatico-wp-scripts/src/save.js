/**
 * Lesson 09 — save component.
 *
 * Returns the static markup serialized into post_content. It is what gets
 * served on the frontend for a static block (no React at runtime).
 */
import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { message, tone } = attributes;
	const blockProps = useBlockProps.save( {
		className: `lesson-09-notice is-tone-${ tone }`,
	} );

	return (
		<div { ...blockProps }>
			<RichText.Content tagName="p" value={ message } />
		</div>
	);
}
