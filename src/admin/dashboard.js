/**
 * The Dashboard screen: the first step, what the plugin offers, and help.
 */

/**
 * WordPress dependencies
 */
import { Button, ExternalLink } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import {
	Icon,
	lifesaver,
	page,
	seen,
	starEmpty as star,
} from '@wordpress/icons';

/**
 * The help cards. A card without a link is left out.
 *
 * @return {Element} Cards.
 */
function HelpCards() {
	const { docs, preview, contact, review } = window.doxfAdmin.links;
	const cards = [
		{
			href: docs,
			icon: page,
			title: __( 'Documentation', 'easy-twitter-feed-widget' ),
			text: __(
				'Step-by-step help with posts and designs.',
				'easy-twitter-feed-widget'
			),
			link: __( 'Read the docs', 'easy-twitter-feed-widget' ),
		},
		{
			href: preview,
			icon: seen,
			title: __( 'Live Preview', 'easy-twitter-feed-widget' ),
			text: __(
				'See every design before you use it.',
				'easy-twitter-feed-widget'
			),
			link: __( 'View the designs', 'easy-twitter-feed-widget' ),
		},
		{
			href: contact,
			icon: lifesaver,
			title: __( 'Need help?', 'easy-twitter-feed-widget' ),
			text: __(
				'Questions, or something not working? Send us a message.',
				'easy-twitter-feed-widget'
			),
			link: __( 'Contact us', 'easy-twitter-feed-widget' ),
		},
		{
			href: review,
			icon: star,
			title: __( 'Enjoying the plugin?', 'easy-twitter-feed-widget' ),
			text: __(
				'An honest review helps other people find it and helps us improve it.',
				'easy-twitter-feed-widget'
			),
			link: __( 'Write a review', 'easy-twitter-feed-widget' ),
		},
	].filter( ( { href } ) => href );

	return (
		<div className="doxf-help-cards">
			{ cards.map( ( { href, icon, title, text, link } ) => (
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
	);
}

/**
 * The Dashboard screen.
 *
 * @return {Element} Screen.
 */
export default function Dashboard() {
	const { version, links, hasStarterBlocks, hasWidget, widget, widgetsUrl } =
		window.doxfAdmin;

	return (
		<>
			<header className="doxf-app__header">
				<h1>{ __( 'Dashboard', 'easy-twitter-feed-widget' ) }</h1>
			</header>
			<div className="doxf-dashboard">
				<div className="doxf-dashboard__main">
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
								href="#/get-started"
							>
								{ __(
									'Get started',
									'easy-twitter-feed-widget'
								) }
							</Button>
							<span>
								{ sprintf(
									/* translators: %s: plugin version number. */
									__(
										'Version %s',
										'easy-twitter-feed-widget'
									),
									version
								) }
							</span>
						</div>
					</section>
					{ hasWidget && (
						<section className="doxf-card doxf-notice-card">
							<h2>
								{ __(
									'Your Easy Twitter Feed widget',
									'easy-twitter-feed-widget'
								) }
							</h2>
							<p>
								{ widget.display === 'timeline'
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
								<a href={ widgetsUrl }>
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
					{ ! hasStarterBlocks && links.starterBlocks && (
						<section className="doxf-card">
							<h2>
								{ __(
									'More free blocks',
									'easy-twitter-feed-widget'
								) }
							</h2>
							<p>
								{ __(
									'DesignOrbital Starter Blocks adds sliders, counters, a countdown and more.',
									'easy-twitter-feed-widget'
								) }
							</p>
							<ExternalLink href={ links.starterBlocks }>
								{ __(
									'See Starter Blocks',
									'easy-twitter-feed-widget'
								) }
							</ExternalLink>
						</section>
					) }
				</div>
				<HelpCards />
			</div>
		</>
	);
}
