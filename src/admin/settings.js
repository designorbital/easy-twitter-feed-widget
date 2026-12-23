/**
 * The Settings screen. The blocks have their settings in the editor, so this
 * holds only the old widget's options.
 */

/**
 * WordPress dependencies
 */
import apiFetch from '@wordpress/api-fetch';
import { Notice, RadioControl, ToggleControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

const data = window.doxfAdmin;

function WidgetCard() {
	const [ options, setOptions ] = useState( data.widget );
	const [ status, setStatus ] = useState( '' );

	const save = ( change ) => {
		// Kept for when the user comes back to this screen.
		const keep = ( value ) => {
			data.widget = value;
			setOptions( value );
		};
		const value = { ...options, ...change };

		keep( value );
		setStatus( 'saving' );
		apiFetch( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: {
				do_etfw_options: {
					display: value.display,
					twitter_script: value.twitter_script ? 1 : 0,
				},
			},
		} ).then(
			() => setStatus( 'saved' ),
			() => {
				keep( options );
				setStatus( 'error' );
			}
		);
	};

	return (
		<section className="doxf-card">
			<h2>
				{ __(
					'Old Easy Twitter Feed widget',
					'easy-twitter-feed-widget'
				) }
			</h2>
			<p>
				{ __(
					'Only for widgets made before version 1.0.0. For anything new, use the X Posts and Follow on X blocks.',
					'easy-twitter-feed-widget'
				) }
			</p>
			<RadioControl
				label={ __( 'The widget shows', 'easy-twitter-feed-widget' ) }
				selected={ options.display }
				disabled={ status === 'saving' }
				options={ [
					{
						value: 'card',
						label: __(
							'A Follow on X card (recommended)',
							'easy-twitter-feed-widget'
						),
						description: __(
							'Always works, and loads nothing from X.',
							'easy-twitter-feed-widget'
						),
					},
					{
						value: 'timeline',
						label: __(
							'X’s own timeline',
							'easy-twitter-feed-widget'
						),
						description: __(
							'As before version 1.0.0. X often shows visitors only a link or an empty space, and we cannot change that. Check it in a private window.',
							'easy-twitter-feed-widget'
						),
					},
				] }
				onChange={ ( display ) => save( { display } ) }
			/>
			{ options.display === 'timeline' && (
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __(
						'Load X’s script',
						'easy-twitter-feed-widget'
					) }
					help={ __(
						'Turn it off only if your theme already loads it.',
						'easy-twitter-feed-widget'
					) }
					checked={ options.twitter_script }
					disabled={ status === 'saving' }
					onChange={ ( value ) => save( { twitter_script: value } ) }
				/>
			) }
			<div role="status">
				{ status === 'saved' &&
					__( 'Saved.', 'easy-twitter-feed-widget' ) }
			</div>
			{ status === 'error' && (
				<Notice status="error" isDismissible={ false }>
					{ __(
						'Could not save. Please try again.',
						'easy-twitter-feed-widget'
					) }
				</Notice>
			) }
		</section>
	);
}

/**
 * The Settings screen.
 *
 * @return {Element} Screen.
 */
export default function Settings() {
	return (
		<>
			<header className="doxf-app__header">
				<h1>{ __( 'Settings', 'easy-twitter-feed-widget' ) }</h1>
				<p>
					{ __(
						'Posts, designs and colors are in the block editor, in the settings of each block.',
						'easy-twitter-feed-widget'
					) }
				</p>
			</header>
			<WidgetCard />
		</>
	);
}
