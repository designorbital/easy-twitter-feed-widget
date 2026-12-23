/**
 * X Posts: holds one X Post block per post, in core's Grid or Stack layout.
 */

/**
 * WordPress dependencies
 */
import { InnerBlocks } from '@wordpress/block-editor';
import { registerBlockType } from '@wordpress/blocks';

/**
 * Internal dependencies
 */
import metadata from './block.json';
import './style.scss';
import Edit from './edit';
import variations from './variations';
import { xLogo } from '../shared/logo';

registerBlockType( metadata.name, {
	icon: xLogo,
	edit: Edit,
	save: () => <InnerBlocks.Content />,
	variations,
} );
