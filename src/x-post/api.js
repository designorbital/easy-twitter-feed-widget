/**
 * WordPress dependencies
 */
import apiFetch from '@wordpress/api-fetch';
import { addQueryArgs } from '@wordpress/url';

/**
 * Gets a post from X, through the plugin's route.
 *
 * @param {string} url Link of the post.
 * @return {Promise<Object>} Attributes of the X Post block.
 */
export const fetchPost = ( url ) =>
	apiFetch( { path: addQueryArgs( '/doxf/v1/post', { url } ) } );
