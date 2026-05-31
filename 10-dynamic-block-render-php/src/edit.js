/**
 * Lesson 10 — editor component.
 *
 * ServerSideRender calls the REST endpoint that runs render.php, so the editor
 * shows exactly what the visitor will see. InspectorControls expose the
 * attributes that feed the WP_Query.
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const { numberOfBooks, showDate } = attributes;
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'lesson-10' ) }>
					<RangeControl
						label={ __( 'Number of books', 'lesson-10' ) }
						value={ numberOfBooks }
						min={ 1 }
						max={ 10 }
						onChange={ ( value ) =>
							setAttributes( { numberOfBooks: value } )
						}
					/>
					<ToggleControl
						label={ __( 'Show date', 'lesson-10' ) }
						checked={ showDate }
						onChange={ ( value ) =>
							setAttributes( { showDate: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<ServerSideRender
				block="lesson-10/latest-books"
				attributes={ attributes }
			/>
		</div>
	);
}
