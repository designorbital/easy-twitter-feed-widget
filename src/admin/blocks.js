/**
 * The Blocks screen: what each block does, with its pages.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { page, seen } from '@wordpress/icons';

/**
 * A block's pages, as small icons with a tooltip. Nothing without pages.
 *
 * @param {Object} props       Props.
 * @param {string} props.title Block title.
 * @param {Object} props.links URLs keyed by `preview` and `docs`.
 * @return {?Element} Links.
 */
function CardLinks( { title, links } ) {
	const items = [
		{
			href: links.preview,
			icon: seen,
			text: __( 'Live Preview', 'easy-twitter-feed-widget' ),
			label: sprintf(
				/* translators: %s: block title. */
				__(
					'Live Preview of %s (opens in a new tab)',
					'easy-twitter-feed-widget'
				),
				title
			),
		},
		{
			href: links.docs,
			icon: page,
			text: __( 'Documentation', 'easy-twitter-feed-widget' ),
			label: sprintf(
				/* translators: %s: block title. */
				__(
					'Documentation of %s (opens in a new tab)',
					'easy-twitter-feed-widget'
				),
				title
			),
		},
	].filter( ( { href } ) => href );

	if ( ! items.length ) {
		return null;
	}

	return (
		<ul className="doxf-block__links">
			{ items.map( ( { href, icon, text, label } ) => (
				<li key={ text }>
					<Button
						size="small"
						icon={ icon }
						iconSize={ 20 }
						href={ href }
						target="_blank"
						rel="noopener noreferrer"
						label={ text }
						showTooltip
						aria-label={ label }
					/>
				</li>
			) ) }
		</ul>
	);
}

/**
 * The Blocks screen.
 *
 * @return {Element} Screen.
 */
export default function Blocks() {
	return (
		<>
			<header className="doxf-app__header">
				<h1>{ __( 'Blocks', 'easy-twitter-feed-widget' ) }</h1>
				<p>
					{ __(
						'Find them in the block editor under DesignOrbital Blocks.',
						'easy-twitter-feed-widget'
					) }
				</p>
			</header>
			<div className="doxf-blocks">
				{ window.doxfAdmin.blocks.map(
					( { name, title, description, links, isInner } ) => (
						<section key={ name } className="doxf-card">
							<div className="doxf-block__head">
								<h2>{ title }</h2>
								<CardLinks title={ title } links={ links } />
							</div>
							<p>{ description }</p>
							{ isInner && (
								<p className="doxf-block__note">
									{ __(
										'Works inside the X Posts block.',
										'easy-twitter-feed-widget'
									) }
								</p>
							) }
						</section>
					)
				) }
			</div>
		</>
	);
}
