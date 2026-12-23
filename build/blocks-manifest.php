<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// This file is generated. Do not modify it manually.
return array(
	'follow' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'easy-twitter-feed-widget/follow',
		'version' => '1.0.0',
		'title' => 'Follow on X',
		'category' => 'designorbital-starter-blocks',
		'icon' => 'twitter',
		'description' => 'A small card with your name, picture and a button to follow you on X (Twitter).',
		'keywords' => array(
			'twitter',
			'social',
			'profile',
			'button'
		),
		'textdomain' => 'easy-twitter-feed-widget',
		'attributes' => array(
			'handle' => array(
				'type' => 'string',
				'default' => ''
			),
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => ''
			),
			'avatarUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'avatarId' => array(
				'type' => 'number'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'left',
				'center',
				'right',
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalFontWeight' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Card',
				'isDefault' => true
			),
			array(
				'name' => 'centered',
				'label' => 'Centered'
			),
			array(
				'name' => 'soft',
				'label' => 'Soft'
			),
			array(
				'name' => 'dark',
				'label' => 'Dark'
			),
			array(
				'name' => 'line',
				'label' => 'One line'
			),
			array(
				'name' => 'button',
				'label' => 'Button only'
			)
		),
		'example' => array(
			'viewportWidth' => 420,
			'attributes' => array(
				'handle' => 'WordPress',
				'name' => 'WordPress',
				'text' => 'News, releases and stories from the WordPress community.'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'x-post' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'easy-twitter-feed-widget/x-post',
		'version' => '1.0.0',
		'title' => 'X Post',
		'category' => 'designorbital-starter-blocks',
		'icon' => 'twitter',
		'description' => 'One post from X, chosen by its link.',
		'keywords' => array(
			'twitter',
			'tweet'
		),
		'textdomain' => 'easy-twitter-feed-widget',
		'parent' => array(
			'easy-twitter-feed-widget/x-posts'
		),
		'attributes' => array(
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'handle' => array(
				'type' => 'string',
				'default' => ''
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			),
			'date' => array(
				'type' => 'string',
				'default' => ''
			),
			'lang' => array(
				'type' => 'string',
				'default' => ''
			),
			'mediaUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'avatarUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'avatarId' => array(
				'type' => 'number'
			)
		),
		'usesContext' => array(
			'doxf/display',
			'doxf/embedTheme'
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalFontWeight' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'x-posts' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'easy-twitter-feed-widget/x-posts',
		'version' => '1.0.0',
		'title' => 'X Posts',
		'category' => 'designorbital-starter-blocks',
		'icon' => 'twitter',
		'description' => 'Show posts from X (Twitter) that you choose, as fast cards in your theme’s look. Paste the links of the posts; no API key needed.',
		'keywords' => array(
			'twitter',
			'tweet',
			'feed',
			'x post'
		),
		'textdomain' => 'easy-twitter-feed-widget',
		'attributes' => array(
			'display' => array(
				'type' => 'string',
				'enum' => array(
					'cards',
					'embed'
				),
				'default' => 'cards'
			),
			'embedTheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light'
			)
		),
		'allowedBlocks' => array(
			'easy-twitter-feed-widget/x-post'
		),
		'providesContext' => array(
			'doxf/display' => 'display',
			'doxf/embedTheme' => 'embedTheme'
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'layout' => array(
				'default' => array(
					'type' => 'grid',
					'minimumColumnWidth' => '16rem'
				),
				'allowSwitching' => false,
				'allowInheriting' => false
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				),
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalFontWeight' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Cards',
				'isDefault' => true
			),
			array(
				'name' => 'soft',
				'label' => 'Soft'
			),
			array(
				'name' => 'lines',
				'label' => 'Lines'
			),
			array(
				'name' => 'bubble',
				'label' => 'Bubbles'
			),
			array(
				'name' => 'quote',
				'label' => 'Large'
			),
			array(
				'name' => 'compact',
				'label' => 'Compact'
			)
		),
		'example' => array(
			'viewportWidth' => 640,
			'innerBlocks' => array(
				array(
					'name' => 'easy-twitter-feed-widget/x-post',
					'attributes' => array(
						'handle' => 'MarsCuriosity',
						'name' => 'Curiosity Rover',
						'url' => 'https://x.com/MarsCuriosity/status/232348380431544320',
						'text' => 'I&#039;m safely on the surface of Mars. GALE CRATER I AM IN YOU!!!',
						'date' => '2012-08-06',
						'lang' => 'en'
					)
				),
				array(
					'name' => 'easy-twitter-feed-widget/x-post',
					'attributes' => array(
						'handle' => 'Philae2014',
						'name' => 'Philae Lander',
						'url' => 'https://x.com/Philae2014/status/532564514051735552',
						'text' => 'Touchdown! My new address: 67P!',
						'date' => '2014-11-12',
						'lang' => 'en'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
