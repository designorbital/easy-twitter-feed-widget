/**
 * WordPress dependencies
 */
import {
	BlockControls,
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	Placeholder,
	TextControl,
	ToolbarButton,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import { DesignModal, withDesignStyle } from '../shared/designs';
import { xLogo } from '../shared/logo';
import { Picture, PictureControl } from '../shared/picture';

// Same rule as doxf_sanitize_handle() in PHP.
const cleanHandle = ( value ) => {
	const handle = value
		.trim()
		.replace( /^(https?:\/\/)?(www\.|mobile\.)?(x|twitter)\.com\//i, '' )
		.replace( /^@+/, '' )
		.replace( /[/?].*$/, '' );

	return /^\w{1,20}$/.test( handle ) ? handle : '';
};

/**
 * The username field. An unfinished or wrong name is not saved.
 *
 * @param {Object}                  props          Props.
 * @param {string}                  props.value    Text in the field.
 * @param {(value: string) => void} props.onChange Receives the text.
 * @return {Element} Field.
 */
function HandleField( { value, onChange } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ __( 'X username', 'easy-twitter-feed-widget' ) }
			help={
				value && ! cleanHandle( value )
					? __(
							'Use only letters, numbers and underscores.',
							'easy-twitter-feed-widget'
						)
					: undefined
			}
			placeholder="@name"
			value={ value }
			onChange={ onChange }
		/>
	);
}

/**
 * Editor view: a username first, then the card.
 *
 * @param {Object}                       props               Props.
 * @param {string}                       props.name          Block name.
 * @param {string}                       props.clientId      Block client ID.
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Updates attributes.
 * @return {Element} Block in the editor.
 */
export default function Edit( { name, clientId, attributes, setAttributes } ) {
	const { handle, text, buttonText, avatarId, avatarUrl } = attributes;
	const [ field, setField ] = useState( handle );
	const [ isChoosing, setChoosing ] = useState( false );
	const blockProps = useBlockProps( {
		className: handle ? 'doxf-follow' : undefined,
	} );

	const designs = isChoosing && (
		<DesignModal
			name={ name }
			clientId={ clientId }
			onClose={ () => setChoosing( false ) }
			onChoose={ ( { className } ) =>
				setAttributes( {
					handle: handle || cleanHandle( field ),
					className: withDesignStyle(
						attributes.className,
						className
					),
				} )
			}
		/>
	);

	if ( ! handle ) {
		const isReady = !! cleanHandle( field );

		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ xLogo }
					label={ __(
						'Follow on X (DesignOrbital)',
						'easy-twitter-feed-widget'
					) }
					instructions={ __(
						'Enter your X username, then choose a ready-made design or start blank.',
						'easy-twitter-feed-widget'
					) }
				>
					<div className="doxf-form">
						<HandleField value={ field } onChange={ setField } />
						<div className="doxf-form__actions">
							<Button
								__next40pxDefaultSize
								variant="primary"
								disabled={ ! isReady }
								accessibleWhenDisabled
								onClick={ () => setChoosing( true ) }
							>
								{ __( 'Choose', 'easy-twitter-feed-widget' ) }
							</Button>
							<Button
								__next40pxDefaultSize
								variant="secondary"
								disabled={ ! isReady }
								accessibleWhenDisabled
								onClick={ () =>
									setAttributes( {
										handle: cleanHandle( field ),
									} )
								}
							>
								{ __(
									'Start blank',
									'easy-twitter-feed-widget'
								) }
							</Button>
						</div>
					</div>
				</Placeholder>
				{ designs }
			</div>
		);
	}

	return (
		<>
			<BlockControls group="other">
				<ToolbarButton onClick={ () => setChoosing( true ) }>
					{ __( 'Change design', 'easy-twitter-feed-widget' ) }
				</ToolbarButton>
			</BlockControls>
			<InspectorControls>
				<PanelBody
					title={ __( 'Profile', 'easy-twitter-feed-widget' ) }
				>
					<div className="doxf-form">
						<HandleField
							value={ field }
							onChange={ ( value ) => {
								setField( value );
								if ( cleanHandle( value ) ) {
									setAttributes( {
										handle: cleanHandle( value ),
									} );
								}
							} }
						/>
						<PictureControl
							avatarId={ avatarId }
							avatarUrl={ avatarUrl }
							onChange={ setAttributes }
						/>
					</div>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Picture url={ avatarUrl }>{ xLogo }</Picture>
				<div className="doxf-follow__body">
					<div className="doxf-follow__profile">
						<RichText
							tagName="span"
							className="doxf-name"
							aria-label={ __(
								'Name',
								'easy-twitter-feed-widget'
							) }
							placeholder={ __(
								'Your name',
								'easy-twitter-feed-widget'
							) }
							allowedFormats={ [] }
							disableLineBreaks
							value={ attributes.name }
							onChange={ ( value ) =>
								setAttributes( { name: value } )
							}
						/>
						<span className="doxf-handle">@{ handle }</span>
					</div>
					<RichText
						tagName="p"
						className="doxf-follow__text"
						aria-label={ __( 'Text', 'easy-twitter-feed-widget' ) }
						placeholder={ __(
							'What do you post about?',
							'easy-twitter-feed-widget'
						) }
						allowedFormats={ [
							'core/bold',
							'core/italic',
							'core/link',
						] }
						disableLineBreaks
						value={ text }
						onChange={ ( value ) =>
							setAttributes( { text: value } )
						}
					/>
				</div>
				<div className="doxf-follow__button wp-element-button">
					{ xLogo }
					<RichText
						tagName="span"
						aria-label={ __(
							'Button text',
							'easy-twitter-feed-widget'
						) }
						placeholder={ __(
							'Follow',
							'easy-twitter-feed-widget'
						) }
						allowedFormats={ [] }
						disableLineBreaks
						value={ buttonText }
						onChange={ ( value ) =>
							setAttributes( { buttonText: value } )
						}
					/>
				</div>
			</div>
			{ designs }
		</>
	);
}
