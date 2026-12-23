/**
 * X Post: one post, saved as data and drawn by render.php.
 */

/**
 * WordPress dependencies
 */
import { registerBlockType } from '@wordpress/blocks';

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
	__experimentalLabel: ( { handle }, { context } ) =>
		handle && context === 'list-view' ? `@${ handle }` : undefined,
} );
