/**
 * Settings → Easy Twitter Feed Widget: a sidebar with the plugin's screens. A new
 * feature gets its own entry in NAV, once it works.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { createRoot, useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import {
	chevronLeft,
	chevronRight,
	home,
	Icon,
	settings,
} from '@wordpress/icons';

/**
 * Internal dependencies
 */
import Dashboard from './dashboard';
import Settings from './settings';
import './admin.scss';

// Sidebar groups. A group without a heading sits at the top.
const NAV = [
	{
		items: [
			{
				id: 'dashboard',
				label: __( 'Dashboard', 'easy-twitter-feed-widget' ),
				icon: home,
				Component: Dashboard,
			},
		],
	},
	{
		heading: __( 'Manage', 'easy-twitter-feed-widget' ),
		items: [
			{
				id: 'settings',
				label: __( 'Settings', 'easy-twitter-feed-widget' ),
				icon: settings,
				Component: Settings,
			},
		],
	},
];

const SCREENS = NAV.flatMap( ( { items } ) => items );

const COLLAPSED_KEY = 'doxf-admin-sidebar-collapsed';

const screenFromHash = () =>
	SCREENS.find( ( { id } ) => `#/${ id }` === window.location.hash ) ??
	SCREENS[ 0 ];

const readCollapsed = () => {
	try {
		return window.localStorage.getItem( COLLAPSED_KEY ) === '1';
	} catch {
		return false;
	}
};

const writeCollapsed = ( value ) => {
	try {
		window.localStorage.setItem( COLLAPSED_KEY, value ? '1' : '0' );
	} catch {
		// The sidebar simply starts expanded next time.
	}
};

/**
 * The admin page.
 *
 * @return {Element} Page content.
 */
function App() {
	const [ screen, setScreen ] = useState( screenFromHash );
	const [ isCollapsed, setCollapsed ] = useState( readCollapsed );
	const { Component } = screen;
	const name = __( 'Easy Twitter Feed Widget', 'easy-twitter-feed-widget' );

	useEffect( () => {
		const onHashChange = () => {
			setScreen( screenFromHash() );
			window.scrollTo( 0, 0 );
		};
		window.addEventListener( 'hashchange', onHashChange );
		return () => window.removeEventListener( 'hashchange', onHashChange );
	}, [] );

	return (
		<div className={ `doxf-app${ isCollapsed ? ' is-collapsed' : '' }` }>
			<div className="doxf-app__sidebar">
				<div className="doxf-app__brand">{ name }</div>
				<nav aria-label={ name }>
					{ NAV.map( ( { heading, items } ) => (
						<div
							className="doxf-app__nav-group"
							key={ items[ 0 ].id }
						>
							{ heading && (
								<h2 className="doxf-app__nav-heading">
									{ heading }
								</h2>
							) }
							{ items.map( ( { id, label, icon } ) => (
								<a
									key={ id }
									href={ `#/${ id }` }
									className="doxf-app__link"
									title={ isCollapsed ? label : undefined }
									aria-label={ label }
									aria-current={
										screen.id === id ? 'page' : undefined
									}
								>
									<Icon icon={ icon } />
									<span className="doxf-app__link-label">
										{ label }
									</span>
								</a>
							) ) }
						</div>
					) ) }
				</nav>
				<Button
					className="doxf-app__collapse"
					icon={ isCollapsed ? chevronRight : chevronLeft }
					label={
						isCollapsed
							? __( 'Expand sidebar', 'easy-twitter-feed-widget' )
							: __(
									'Collapse sidebar',
									'easy-twitter-feed-widget'
								)
					}
					aria-expanded={ ! isCollapsed }
					onClick={ () => {
						writeCollapsed( ! isCollapsed );
						setCollapsed( ! isCollapsed );
					} }
				/>
			</div>
			<div className="doxf-app__content">
				<Component />
			</div>
		</div>
	);
}

const container = document.getElementById( 'doxf-admin' );

if ( container ) {
	createRoot( container ).render( <App /> );
}
