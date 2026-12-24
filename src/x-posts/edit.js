/**
 * WordPress dependencies
 */
import {
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis -- core's Query Loop uses the same picker; there is no stable one.
	__experimentalBlockVariationPicker as BlockVariationPicker,
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { createBlock } from '@wordpress/blocks';
import {
	Button,
	Modal,
	PanelBody,
	Placeholder,
	SelectControl,
	ToolbarButton,
} from '@wordpress/components';
import { useDispatch, useRegistry, useSelect } from '@wordpress/data';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import AddPosts from './add-posts';
import variations from './variations';
import { DesignModal, withDesignStyle } from '../shared/designs';
import { xLogo } from '../shared/logo';

const POST = 'easy-twitter-feed-widget/x-post';

/**
 * The settings: X Posts' own look, or X's.
 *
 * @param {Object}                       props               Props.
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Updates attributes.
 * @return {Element} Panel.
 */
function DisplayPanel( { attributes, setAttributes } ) {
	const { display, embedTheme } = attributes;

	return (
		<PanelBody title={ __( 'Display', 'easy-twitter-feed-widget' ) }>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Show posts as', 'easy-twitter-feed-widget' ) }
				help={
					display === 'embed'
						? __(
								'With photos and videos, in X’s own look. Loads a script from X on your page, which can set cookies.',
								'easy-twitter-feed-widget'
							)
						: __(
								'Fast and in your theme’s look. Nothing is loaded from X; photos and videos are a link.',
								'easy-twitter-feed-widget'
							)
				}
				value={ display }
				options={ [
					{
						value: 'cards',
						label: __( 'Cards', 'easy-twitter-feed-widget' ),
					},
					{
						value: 'embed',
						label: __(
							'X’s official embed',
							'easy-twitter-feed-widget'
						),
					},
				] }
				onChange={ ( value ) => setAttributes( { display: value } ) }
			/>
			{ display === 'embed' && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Colors', 'easy-twitter-feed-widget' ) }
					value={ embedTheme }
					options={ [
						{
							value: 'light',
							label: __( 'Light', 'easy-twitter-feed-widget' ),
						},
						{
							value: 'dark',
							label: __( 'Dark', 'easy-twitter-feed-widget' ),
						},
					] }
					onChange={ ( value ) =>
						setAttributes( { embedTheme: value } )
					}
				/>
			) }
		</PanelBody>
	);
}

/**
 * Editor view: choose a design, paste the links, then the posts.
 *
 * @param {Object}                       props               Props.
 * @param {string}                       props.name          Block name.
 * @param {string}                       props.clientId      Block client ID.
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Updates attributes.
 * @return {Element} Block in the editor.
 */
export default function Edit( { name, clientId, attributes, setAttributes } ) {
	// What the empty block shows: '' (the two buttons), 'blank' or 'links'.
	const [ step, setStep ] = useState( '' );
	const [ isChoosing, setChoosing ] = useState( false );
	const [ isAdding, setAdding ] = useState( false );
	const [ leftover, setLeftover ] = useState();
	const registry = useRegistry();
	const { replaceInnerBlocks } = useDispatch( blockEditorStore );
	const hasPosts = useSelect(
		( select ) => select( blockEditorStore ).getBlockCount( clientId ) > 0,
		[ clientId ]
	);
	const blockProps = useBlockProps( { className: 'doxf-posts' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		orientation:
			attributes.layout?.type === 'flex' ? 'vertical' : 'horizontal',
	} );

	const addPosts = ( posts, left ) => {
		const current = registry
			.select( blockEditorStore )
			.getBlocks( clientId );

		// Not insertBlocks(): WordPress refuses it while the block is empty,
		// because the area for the posts is not drawn yet.
		replaceInnerBlocks( clientId, [
			...current,
			...posts.map( ( post ) => {
				// A picture chosen for the author before is used again.
				const known = current.find(
					( block ) =>
						block.attributes.avatarUrl &&
						block.attributes.handle?.toLowerCase() ===
							post.handle.toLowerCase()
				)?.attributes;

				return createBlock( POST, {
					...post,
					avatarId: known?.avatarId,
					avatarUrl: known?.avatarUrl,
				} );
			} ),
		] );
		// The window stays open, or opens, for the links that are left.
		setLeftover( left );
		setAdding( !! left );
	};

	const designs = isChoosing && (
		<DesignModal
			name={ name }
			clientId={ clientId }
			onClose={ () => setChoosing( false ) }
			onChoose={ ( { layout, className } ) => {
				setAttributes( {
					layout,
					className: withDesignStyle(
						attributes.className,
						className
					),
				} );
				setStep( 'links' );
			} }
		/>
	);

	if ( ! hasPosts && step === 'blank' ) {
		return (
			<div { ...blockProps }>
				<BlockVariationPicker
					icon={ xLogo }
					label={ __(
						'X Posts (DesignOrbital)',
						'easy-twitter-feed-widget'
					) }
					instructions={ __(
						'Choose a layout to start from.',
						'easy-twitter-feed-widget'
					) }
					variations={ variations }
					onSelect={ ( variation ) => {
						setAttributes( variation.attributes );
						setStep( 'links' );
					} }
				/>
			</div>
		);
	}

	if ( ! hasPosts ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ xLogo }
					label={ __(
						'X Posts (DesignOrbital)',
						'easy-twitter-feed-widget'
					) }
					instructions={
						step === 'links'
							? undefined
							: __(
									'Show the posts you choose. Pick a ready-made design or start blank, then paste the links.',
									'easy-twitter-feed-widget'
								)
					}
				>
					{ step === 'links' ? (
						<AddPosts onAdd={ addPosts }>
							<Button
								__next40pxDefaultSize
								variant="tertiary"
								onClick={ () => setStep( '' ) }
							>
								{ __( 'Back', 'easy-twitter-feed-widget' ) }
							</Button>
						</AddPosts>
					) : (
						<>
							<Button
								__next40pxDefaultSize
								variant="primary"
								onClick={ () => setChoosing( true ) }
							>
								{ __( 'Choose', 'easy-twitter-feed-widget' ) }
							</Button>
							<Button
								__next40pxDefaultSize
								variant="secondary"
								onClick={ () => setStep( 'blank' ) }
							>
								{ __(
									'Start blank',
									'easy-twitter-feed-widget'
								) }
							</Button>
						</>
					) }
				</Placeholder>
				{ designs }
			</div>
		);
	}

	return (
		<>
			<BlockControls group="other">
				<ToolbarButton
					onClick={ () => {
						setLeftover();
						setAdding( true );
					} }
				>
					{ __( 'Add posts', 'easy-twitter-feed-widget' ) }
				</ToolbarButton>
				<ToolbarButton onClick={ () => setChoosing( true ) }>
					{ __( 'Change design', 'easy-twitter-feed-widget' ) }
				</ToolbarButton>
			</BlockControls>
			<InspectorControls>
				<DisplayPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>
			<div { ...innerBlocksProps } />
			{ designs }
			{ isAdding && (
				<Modal
					title={ __( 'Add posts', 'easy-twitter-feed-widget' ) }
					onRequestClose={ () => setAdding( false ) }
					size="medium"
				>
					<AddPosts onAdd={ addPosts } leftover={ leftover } />
				</Modal>
			) }
		</>
	);
}
