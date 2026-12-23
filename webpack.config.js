/**
 * Webpack config: the `@wordpress/scripts` defaults, which build every block
 * found in src/ (block.json), plus the inserter category's logo and the admin
 * page.
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: () => ( {
		...defaultConfig.entry(),
		'editor/index': path.resolve( __dirname, 'src/editor/index.js' ),
		'admin/index': path.resolve( __dirname, 'src/admin/index.js' ),
	} ),
};
