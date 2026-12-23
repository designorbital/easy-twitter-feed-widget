/**
 * WordPress dependencies
 */
import { Button, Notice, TextareaControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import { fetchPost } from '../x-post/api';

const MAX_LINKS = 20;

/**
 * The form for one or more post links. Links that fail stay in the field.
 *
 * @param {Object}                 props          Props.
 * @param {(posts: Array) => void} props.onAdd    Receives the attributes of the posts, and the links and errors left over, if any.
 * @param {Object}                 props.leftover Links and errors of an earlier try.
 * @param {Element}                props.children More buttons.
 * @return {Element} Form.
 */
export default function AddPosts( { onAdd, leftover, children } ) {
	const [ links, setLinks ] = useState( leftover?.links ?? '' );
	const [ errors, setErrors ] = useState( leftover?.errors ?? [] );
	const [ isBusy, setBusy ] = useState( false );

	const submit = async ( event ) => {
		event.preventDefault();
		setBusy( true );
		setErrors( [] );

		const list = [ ...new Set( links.split( /\s+/ ).filter( Boolean ) ) ];
		const results = await Promise.allSettled(
			list.slice( 0, MAX_LINKS ).map( fetchPost )
		);
		const failed = results.flatMap( ( { reason }, index ) =>
			reason ? [ { link: list[ index ], text: reason.message } ] : []
		);

		const left = [
			...failed.map( ( { link } ) => link ),
			...list.slice( MAX_LINKS ),
		].join( '\n' );

		setLinks( left );
		setErrors( failed );
		setBusy( false );

		const posts = results.flatMap( ( { value } ) =>
			value ? [ value ] : []
		);
		if ( posts.length ) {
			onAdd( posts, left ? { links: left, errors: failed } : undefined );
		}
	};

	return (
		<form className="doxf-form" onSubmit={ submit }>
			<TextareaControl
				__nextHasNoMarginBottom
				label={ __( 'Links of the posts', 'easy-twitter-feed-widget' ) }
				help={ __(
					'One link per line, up to 20 at a time. On X, open a post’s Share menu and choose Copy link.',
					'easy-twitter-feed-widget'
				) }
				placeholder="https://x.com/name/status/123"
				rows={ 4 }
				value={ links }
				onChange={ setLinks }
			/>
			{ errors.length > 0 && (
				<Notice status="error" isDismissible={ false }>
					{ errors.map( ( { link, text } ) => (
						<div key={ link }>
							<strong>{ link }</strong> { text }
						</div>
					) ) }
				</Notice>
			) }
			<div className="doxf-form__actions">
				<Button
					__next40pxDefaultSize
					type="submit"
					variant="primary"
					isBusy={ isBusy }
					disabled={ isBusy || ! links.trim() }
					accessibleWhenDisabled
				>
					{ __( 'Add posts', 'easy-twitter-feed-widget' ) }
				</Button>
				{ children }
			</div>
		</form>
	);
}
