/**
 * The two layouts, for Start blank and for the block's settings. The editor
 * shows the active one's title as the name of the block.
 */

/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { grid, list } from '@wordpress/icons';

const scope = [ 'block', 'transform' ];

const variations = [
	{
		name: 'grid',
		title: __(
			'X Posts in columns (DesignOrbital)',
			'easy-twitter-feed-widget'
		),
		description: __(
			'Posts beside each other; fewer columns on small screens.',
			'easy-twitter-feed-widget'
		),
		icon: grid,
		attributes: { layout: { type: 'grid', minimumColumnWidth: '16rem' } },
		scope,
		isActive: ( { layout } ) => ! layout || layout.type === 'grid',
	},
	{
		name: 'list',
		title: __(
			'X Posts in a list (DesignOrbital)',
			'easy-twitter-feed-widget'
		),
		description: __(
			'Posts below each other.',
			'easy-twitter-feed-widget'
		),
		icon: list,
		attributes: {
			layout: {
				type: 'flex',
				orientation: 'vertical',
				justifyContent: 'stretch',
			},
		},
		scope,
		isActive: ( { layout } ) => layout?.type === 'flex',
	},
];

export default variations;
