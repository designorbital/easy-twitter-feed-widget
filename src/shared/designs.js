/**
 * Choosing a ready design, shared by the blocks: the window with every pattern
 * made for the block. A design changes the look only, never the content.
 */

/**
 * WordPress dependencies
 */
import {
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis -- core's Query Loop uses the same pattern list; there is no stable one.
	__experimentalBlockPatternsList as BlockPatternsList,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { Modal } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import './editor.scss';

/**
 * Returns a block's class names with the block style of a design.
 *
 * @param {string} current Class names of the block.
 * @param {string} design  Class names of the design.
 * @return {string|undefined} Class names.
 */
export function withDesignStyle( current = '', design = '' ) {
	const own = current
		.split( /\s+/ )
		.filter( ( name ) => name && ! name.startsWith( 'is-style-' ) );

	return [ ...own, design ].filter( Boolean ).join( ' ' ) || undefined;
}

/**
 * The design window.
 *
 * @param {Object}                       props          Props.
 * @param {string}                       props.name     Block name.
 * @param {string}                       props.clientId Block client ID.
 * @param {(attributes: Object) => void} props.onChoose Receives the design's block attributes.
 * @param {() => void}                   props.onClose  Closes the window.
 * @return {Element} Modal.
 */
export function DesignModal( { name, clientId, onChoose, onClose } ) {
	const patterns = useSelect(
		( select ) => {
			const { getBlockRootClientId, getPatternsByBlockTypes } =
				select( blockEditorStore );

			return getPatternsByBlockTypes(
				name,
				getBlockRootClientId( clientId )
			).filter( ( pattern ) => pattern.blocks?.[ 0 ]?.name === name );
		},
		[ name, clientId ]
	);

	return (
		<Modal
			title={ __( 'Choose a design', 'easy-twitter-feed-widget' ) }
			onRequestClose={ onClose }
			isFullScreen
		>
			<div className="doxf-designs">
				<BlockPatternsList
					blockPatterns={ patterns }
					onClickPattern={ ( pattern, blocks ) => {
						onChoose( blocks[ 0 ].attributes );
						onClose();
					} }
				/>
			</div>
		</Modal>
	);
}
