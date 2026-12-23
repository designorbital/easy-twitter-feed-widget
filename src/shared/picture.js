/**
 * WordPress dependencies
 */
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import './editor.scss';

/**
 * The round picture, or what stands in for it.
 *
 * @param {Object}  props          Props.
 * @param {string}  props.url      Picture address.
 * @param {Element} props.children Shown without a picture.
 * @return {Element} Picture.
 */
export function Picture( { url, children } ) {
	return url ? (
		<img className="doxf-picture" src={ url } alt="" />
	) : (
		<span className="doxf-picture" aria-hidden="true">
			{ children }
		</span>
	);
}

/**
 * Buttons that choose, replace and remove the picture.
 *
 * @param {Object}                    props           Props.
 * @param {number}                    props.avatarId  Media Library ID.
 * @param {string}                    props.avatarUrl Picture address.
 * @param {(picture: Object) => void} props.onChange  Receives `avatarId` and `avatarUrl`.
 * @return {Element} Buttons.
 */
export function PictureControl( { avatarId, avatarUrl, onChange } ) {
	return (
		<MediaUploadCheck>
			<div className="doxf-picture-control">
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ avatarId }
					onSelect={ ( { id, url, sizes } ) =>
						onChange( {
							avatarId: id,
							avatarUrl: sizes?.thumbnail?.url ?? url,
						} )
					}
					render={ ( { open } ) => (
						<Button
							__next40pxDefaultSize
							variant="secondary"
							onClick={ open }
						>
							{ avatarUrl
								? __(
										'Replace picture',
										'easy-twitter-feed-widget'
									)
								: __(
										'Choose picture',
										'easy-twitter-feed-widget'
									) }
						</Button>
					) }
				/>
				{ avatarUrl && (
					<Button
						__next40pxDefaultSize
						variant="tertiary"
						isDestructive
						onClick={ () =>
							onChange( {
								avatarId: undefined,
								avatarUrl: undefined,
							} )
						}
					>
						{ __( 'Remove', 'easy-twitter-feed-widget' ) }
					</Button>
				) }
			</div>
		</MediaUploadCheck>
	);
}
