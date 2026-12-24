/**
 * The Get started screen: the first steps with each block.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * The Get started screen.
 *
 * @return {Element} Screen.
 */
export default function GetStarted() {
	return (
		<>
			<header className="doxf-app__header">
				<h1>{ __( 'Get started', 'easy-twitter-feed-widget' ) }</h1>
				<p>
					{ __(
						'Show posts you choose, or invite people to follow you.',
						'easy-twitter-feed-widget'
					) }
				</p>
			</header>
			<div className="doxf-columns">
				<section className="doxf-card">
					<h2>
						{ __( 'Show X posts', 'easy-twitter-feed-widget' ) }
					</h2>
					<ol>
						<li>
							{ __(
								'Add the X Posts block to a page, template or footer.',
								'easy-twitter-feed-widget'
							) }
						</li>
						<li>
							{ __(
								'Choose a design, or start blank.',
								'easy-twitter-feed-widget'
							) }
						</li>
						<li>
							{ __(
								'Paste the links of the posts, one per line.',
								'easy-twitter-feed-widget'
							) }
						</li>
						<li>
							{ __(
								'Select a post to add its author’s picture.',
								'easy-twitter-feed-widget'
							) }
						</li>
					</ol>
					<Button
						__next40pxDefaultSize
						variant="secondary"
						href={ window.doxfAdmin.newPageUrl }
					>
						{ __( 'Add a new page', 'easy-twitter-feed-widget' ) }
					</Button>
				</section>
				<section className="doxf-card">
					<h2>
						{ __(
							'Invite people to follow you',
							'easy-twitter-feed-widget'
						) }
					</h2>
					<ol>
						<li>
							{ __(
								'Add the Follow on X block.',
								'easy-twitter-feed-widget'
							) }
						</li>
						<li>
							{ __(
								'Enter your X username.',
								'easy-twitter-feed-widget'
							) }
						</li>
						<li>
							{ __(
								'Choose a design, then type your name and text on the card.',
								'easy-twitter-feed-widget'
							) }
						</li>
					</ol>
				</section>
			</div>
		</>
	);
}
