/**
 * WordPress dependencies
 */
import {
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	ExternalLink,
	Notice,
	PanelBody,
	Placeholder,
	TextControl,
	ToolbarButton,
} from '@wordpress/components';
import { useDispatch, useRegistry } from '@wordpress/data';
import { dateI18n, getSettings } from '@wordpress/date';
import { safeHTML } from '@wordpress/dom';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { update } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import { fetchPost } from './api';
import { xLogo } from '../shared/logo';
import { Picture, PictureControl } from '../shared/picture';

/**
 * The post as a card, like render.php prints it. Its links do nothing here.
 *
 * @param {Object} props            Props.
 * @param {Object} props.attributes Block attributes.
 * @return {Element} Card.
 */
function Card( { attributes } ) {
	const { name, handle, text, date, lang, mediaUrl, avatarUrl } = attributes;

	return (
		<>
			<div className="doxf-post__header">
				<span className="doxf-post__author">
					<Picture url={ avatarUrl }>
						{ Array.from( name || handle )[ 0 ] }
					</Picture>
					<span>
						<span className="doxf-name">{ name || handle }</span>
						<span className="doxf-handle">@{ handle }</span>
					</span>
				</span>
				{ xLogo }
			</div>
			<div
				className="doxf-post__text"
				lang={ lang || undefined }
				dir="auto"
				// Saved text of X's service; the site cleans it again.
				dangerouslySetInnerHTML={ { __html: safeHTML( text ) } }
				inert="true"
			/>
			{ mediaUrl && (
				<span className="doxf-post__media">
					{ __(
						'View photo or video on X',
						'easy-twitter-feed-widget'
					) }
				</span>
			) }
			<div className="doxf-post__footer">
				{ date && (
					<span>
						{ dateI18n(
							getSettings().formats.date,
							`${ date }T12:00:00Z`,
							'UTC'
						) }
					</span>
				) }
				<span>{ __( 'View on X', 'easy-twitter-feed-widget' ) }</span>
			</div>
		</>
	);
}

/**
 * Editor view: a field for the link, then the card.
 *
 * @param {Object}                       props               Props.
 * @param {string}                       props.clientId      Block client ID.
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Updates attributes.
 * @param {Object}                       props.context       Values of the X Posts block.
 * @return {Element} Block in the editor.
 */
export default function Edit( {
	clientId,
	attributes,
	setAttributes,
	context,
} ) {
	const { url, handle, avatarId, avatarUrl } = attributes;
	const isEmbed = context[ 'doxf/display' ] === 'embed';
	const [ link, setLink ] = useState( '' );
	const [ isBusy, setBusy ] = useState( false );
	const [ error, setError ] = useState( '' );
	const registry = useRegistry();
	const { updateBlockAttributes } = useDispatch( blockEditorStore );
	const blockProps = useBlockProps( {
		className: isEmbed ? 'doxf-post is-embed' : 'doxf-post',
	} );

	// Every post of the same person in the X Posts block, this one included.
	const getPostsOf = ( person ) => {
		const { getBlock, getBlockRootClientId } =
			registry.select( blockEditorStore );
		const siblings =
			getBlock( getBlockRootClientId( clientId ) )?.innerBlocks ?? [];

		return siblings.filter(
			( block ) =>
				block.attributes.handle?.toLowerCase() === person.toLowerCase()
		);
	};

	const load = ( address ) => {
		setBusy( true );
		setError( '' );
		fetchPost( address )
			.then( ( post ) => {
				const known = getPostsOf( post.handle ).find(
					( block ) => block.attributes.avatarUrl
				);

				setAttributes( {
					...post,
					avatarId: known?.attributes.avatarId,
					avatarUrl: known?.attributes.avatarUrl,
				} );
			} )
			.catch( ( { message } ) => setError( message ) )
			.finally( () => setBusy( false ) );
	};

	const notice = error && (
		<Notice status="error" onRemove={ () => setError( '' ) }>
			{ error }
		</Notice>
	);

	if ( ! url ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ xLogo }
					label={ __(
						'X Post (DesignOrbital)',
						'easy-twitter-feed-widget'
					) }
				>
					<form
						className="doxf-form"
						onSubmit={ ( event ) => {
							event.preventDefault();
							load( link );
						} }
					>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Link of the post',
								'easy-twitter-feed-widget'
							) }
							placeholder="https://x.com/name/status/123"
							value={ link }
							onChange={ setLink }
						/>
						{ notice }
						<div className="doxf-form__actions">
							<Button
								__next40pxDefaultSize
								type="submit"
								variant="primary"
								isBusy={ isBusy }
								disabled={ isBusy || ! link.trim() }
								accessibleWhenDisabled
							>
								{ __( 'Add post', 'easy-twitter-feed-widget' ) }
							</Button>
						</div>
					</form>
				</Placeholder>
			</div>
		);
	}

	return (
		<>
			<BlockControls group="other">
				<ToolbarButton
					icon={ update }
					label={ __(
						'Get the post from X again',
						'easy-twitter-feed-widget'
					) }
					disabled={ isBusy }
					onClick={ () => load( url ) }
				/>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Post', 'easy-twitter-feed-widget' ) }>
					<div className="doxf-form">
						<ExternalLink href={ url }>
							{ __(
								'Open the post on X',
								'easy-twitter-feed-widget'
							) }
						</ExternalLink>
						{ ! isEmbed && (
							<>
								<p style={ { margin: 0 } }>
									{ __(
										'X asks for the author’s picture beside a post. Its free service does not send it, so choose it here once: it is used for all their posts in this block.',
										'easy-twitter-feed-widget'
									) }
								</p>
								<PictureControl
									avatarId={ avatarId }
									avatarUrl={ avatarUrl }
									onChange={ ( picture ) =>
										updateBlockAttributes(
											getPostsOf( handle ).map(
												( block ) => block.clientId
											),
											picture
										)
									}
								/>
							</>
						) }
					</div>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ notice }
				<Card attributes={ attributes } />
				{ isEmbed && (
					<p className="doxf-post__note">
						{ __(
							'On your site, X shows this post in its own look.',
							'easy-twitter-feed-widget'
						) }
					</p>
				) }
			</div>
		</>
	);
}
