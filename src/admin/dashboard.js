/**
 * The Dashboard screen: the first steps and help.
 */

/**
 * WordPress dependencies
 */
import { Button, ExternalLink } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { blockDefault, Icon, lifesaver, page, seen } from '@wordpress/icons';

const data = window.doxfAdmin;

// A card without a link is left out.
const HELP = [
	{
		href: data.links.docs,
		icon: page,
		title: __( 'Documentation', 'easy-twitter-feed-widget' ),
		text: __(
			'Step-by-step help with posts and designs.',
			'easy-twitter-feed-widget'
		),
		link: __( 'Read the docs', 'easy-twitter-feed-widget' ),
	},
	{
		href: data.links.preview,
		icon: seen,
		title: __( 'Live Preview', 'easy-twitter-feed-widget' ),
		text: __(
			'See every design before you use it.',
			'easy-twitter-feed-widget'
		),
		link: __( 'View the designs', 'easy-twitter-feed-widget' ),
	},
	{
		href: data.links.contact,
		icon: lifesaver,
		title: __( 'Need help?', 'easy-twitter-feed-widget' ),
		text: __(
			'Questions, or something not working? Send us a message.',
			'easy-twitter-feed-widget'
		),
		link: __( 'Contact us', 'easy-twitter-feed-widget' ),
	},
	{
		href: data.hasStarterBlocks ? '' : data.links.starterBlocks,
		icon: blockDefault,
		title: __( 'More free blocks', 'easy-twitter-feed-widget' ),
		text: __(
			'DesignOrbital Starter Blocks adds sliders, counters, a countdown and more.',
			'easy-twitter-feed-widget'
		),
		link: __( 'See Starter Blocks', 'easy-twitter-feed-widget' ),
	},
].filter( ( { href } ) => href );

/**
 * The Dashboard screen.
 *
 * @return {Element} Screen.
 */
export default function Dashboard() {
	return (
		<>
			<header className="doxf-app__header">
				<h1>{ __( 'Dashboard', 'easy-twitter-feed-widget' ) }</h1>
			</header>
			<section className="doxf-card doxf-welcome">
				<h2>
					{ __(
						'Welcome to Easy Twitter Feed Widget',
						'easy-twitter-feed-widget'
					) }
				</h2>
				<p>
					{ __(
						'Show posts from X (formerly Twitter) that you choose, and a card that invites people to follow you. No API key needed.',
						'easy-twitter-feed-widget'
					) }
				</p>
				<div className="doxf-welcome__actions">
					<Button
						__next40pxDefaultSize
						variant="primary"
						href={ data.newPageUrl }
					>
						{ __(
							'Try it on a new page',
							'easy-twitter-feed-widget'
						) }
					</Button>
					<span>
						{ sprintf(
							/* translators: %s: plugin version number. */
							__( 'Version %s', 'easy-twitter-feed-widget' ),
							data.version
						) }
					</span>
				</div>
			</section>
			{ data.hasWidget && (
				<section className="doxf-card doxf-notice-card">
					<h2>
						{ __(
							'Your Easy Twitter Feed widget',
							'easy-twitter-feed-widget'
						) }
					</h2>
					<p>
						{ data.widget.display === 'timeline'
							? __(
									'It shows X’s free timeline, which often stays empty for visitors.',
									'easy-twitter-feed-widget'
								)
							: __(
									'X’s free timeline no longer loads reliably: many visitors saw only a link or an empty space. The widget now shows a Follow on X card instead.',
									'easy-twitter-feed-widget'
								) }
					</p>
					<div className="doxf-welcome__actions">
						<a href={ data.widgetsUrl }>
							{ __(
								'Check your widget',
								'easy-twitter-feed-widget'
							) }
						</a>
						<a href="#/settings">
							{ __(
								'Card or timeline',
								'easy-twitter-feed-widget'
							) }
						</a>
					</div>
				</section>
			) }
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
			<div className="doxf-help-cards">
				{ HELP.map( ( { href, icon, title, text, link } ) => (
					<section key={ title } className="doxf-card">
						<h2>
							<Icon icon={ icon } size={ 24 } />
							{ title }
						</h2>
						<p>{ text }</p>
						<ExternalLink href={ href }>{ link }</ExternalLink>
					</section>
				) ) }
			</div>
		</>
	);
}
