/**
 * Follow on X: a card with a button, drawn by render.php.
 */

/**
 * WordPress dependencies
 */
import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import metadata from './block.json';
import './style.scss';
import Edit from './edit';
import { xLogo } from '../shared/logo';

registerBlockType( metadata.name, {
	icon: xLogo,
	edit: Edit,
	save: () => null,
	example: {
		viewportWidth: 420,
		attributes: {
			handle: 'WordPress',
			name: 'WordPress',
			text: __(
				'News, releases and stories from the WordPress community.',
				'easy-twitter-feed-widget'
			),
			buttonText: __( 'Follow', 'easy-twitter-feed-widget' ),
		},
	},
} );
