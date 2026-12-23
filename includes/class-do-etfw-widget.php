<?php
/**
 * The classic widget, with the ID, settings and class names it always had.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Easy Twitter Feed Widget.
 */
class DO_ETFW_Widget extends WP_Widget {

	/**
	 * Settings of a new widget. Saved widgets rely on them: a setting that was
	 * never changed can be missing.
	 *
	 * @var array
	 */
	protected $default_instance;

	/**
	 * Choices of the "Timeline Type" field.
	 *
	 * @var string[]
	 */
	protected $twitter_timeline_type;

	/**
	 * Choices of the "Theme" field.
	 *
	 * @var string[]
	 */
	protected $twitter_widget_theme;

	/**
	 * Sets up the widget.
	 */
	public function __construct() {
		$this->default_instance = array(
			'title'                       => __( 'Follow me on Twitter', 'easy-twitter-feed-widget' ),
			'twitter_timeline_type'       => 'username',
			'twitter_widget_username'     => 'DesignOrbital',
			'twitter_widget_id'           => '',
			'twitter_widget_width'        => '',
			'twitter_widget_height'       => 400,
			'twitter_widget_tweet_limit'  => null,
			'twitter_widget_theme'        => 'light',
			'twitter_widget_link_color'   => '#3b94d9',
			'twitter_widget_border_color' => '#f5f5f5',
			'twitter_widget_chrome'       => array(),
		);

		$this->twitter_timeline_type = array(
			'username'  => __( 'Username', 'easy-twitter-feed-widget' ),
			'widget-id' => __( 'Widget ID', 'easy-twitter-feed-widget' ),
		);

		$this->twitter_widget_theme = array(
			'light' => __( 'Light', 'easy-twitter-feed-widget' ),
			'dark'  => __( 'Dark', 'easy-twitter-feed-widget' ),
		);

		parent::__construct(
			'do-etfw',
			/** This filter exists since version 0.6. */
			apply_filters( 'do_etfw_widget_name', __( 'Twitter Timeline (Easy Twitter Feed Widget)', 'easy-twitter-feed-widget' ) ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- kept from older versions.
			array(
				'classname'                   => 'widget-do-etfw',
				'description'                 => __( 'A Follow on X card, or X’s own timeline.', 'easy-twitter-feed-widget' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Returns the username a card can show.
	 *
	 * A widget made with a Widget ID can still hold the field's default, our own
	 * username, without its owner ever having chosen it.
	 *
	 * @param array $instance Widget settings.
	 * @return string Username; empty when none was chosen.
	 */
	protected function get_card_handle( $instance ) {
		$handle = doxf_sanitize_handle( $instance['twitter_widget_username'] );

		if ( 'widget-id' === $instance['twitter_timeline_type'] && $this->default_instance['twitter_widget_username'] === $handle ) {
			return '';
		}

		return $handle;
	}

	/**
	 * Shows the widget.
	 *
	 * @param array $args     Theme's widget HTML.
	 * @param array $instance Widget settings.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->default_instance );
		$options  = doxf_get_widget_options();
		$content  = 'timeline' === $options['display'] ? $this->get_timeline( $instance ) : $this->get_card( $instance );

		if ( ! $content ) {
			return;
		}

		if ( 'timeline' === $options['display'] && $options['twitter_script'] ) {
			doxf_enqueue_x_script();
		}

		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core filter.

		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- theme HTML, and content escaped where it is made.
		echo $args['before_widget'];

		if ( ! empty( $title ) ) {
			echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title'];
		}

		echo $content;
		echo $args['after_widget'];
		// phpcs:enable
	}

	/**
	 * Returns the Follow on X card.
	 *
	 * @param array $instance Widget settings.
	 * @return string HTML; without a username, a note for people who can fix it.
	 */
	protected function get_card( $instance ) {
		$card = doxf_get_follow_card( array( 'handle' => $this->get_card_handle( $instance ) ) );

		if ( ! $card ) {
			return current_user_can( 'edit_theme_options' )
				? '<p>' . esc_html__( 'Easy Twitter Feed Widget: enter your X username in this widget to show a Follow card. Only you can see this note.', 'easy-twitter-feed-widget' ) . '</p>'
				: '';
		}

		wp_enqueue_style( generate_block_asset_handle( 'easy-twitter-feed-widget/follow', 'style' ) );

		$width = absint( $instance['twitter_widget_width'] );

		return sprintf(
			'<div class="doxf-follow is-style-%1$s"%2$s>%3$s</div>',
			'dark' === $instance['twitter_widget_theme'] ? 'dark' : 'centered',
			$width ? ' style="max-width:' . $width . 'px"' : '',
			$card
		);
	}

	/**
	 * Returns the link X's script turns into a timeline.
	 *
	 * @param array $instance Widget settings.
	 * @return string HTML.
	 */
	protected function get_timeline( $instance ) {
		$data = array(
			'width'        => $instance['twitter_widget_width'],
			'height'       => $instance['twitter_widget_height'],
			'tweet-limit'  => $instance['twitter_widget_tweet_limit'],
			'theme'        => $instance['twitter_widget_theme'],
			'link-color'   => $instance['twitter_widget_link_color'],
			'border-color' => $instance['twitter_widget_border_color'],
			'chrome'       => implode( ' ', (array) $instance['twitter_widget_chrome'] ),
		);
		$html = '<a class="twitter-timeline"';

		foreach ( array_filter( $data ) as $name => $value ) {
			$html .= ' data-' . $name . '="' . esc_attr( $value ) . '"';
		}

		if ( 'username' === $instance['twitter_timeline_type'] ) {
			$html .= ' href="' . esc_url( 'https://twitter.com/' . $instance['twitter_widget_username'] ) . '"';
		} else {
			$html .= ' data-widget-id="' . esc_attr( $instance['twitter_widget_id'] ) . '"';
		}

		return $html . '>' . esc_html__( 'Tweets by @', 'easy-twitter-feed-widget' ) . esc_html( $instance['twitter_widget_username'] ) . '</a>';
	}

	/**
	 * Handles updating settings for the current widget instance.
	 *
	 * @param array $new_instance New settings for this instance as input by the user via
	 *                            WP_Widget::form().
	 * @param array $old_instance Old settings for this instance.
	 * @return array Settings to save.
	 */
	public function update( $new_instance, $old_instance ) {
		$new_instance = wp_parse_args( (array) $new_instance, $this->default_instance );

		// Instance.
		$instance = $old_instance;

		// Sanitization.
		$instance['title'] = sanitize_text_field( $new_instance['title'] );

		$instance['twitter_timeline_type'] = $new_instance['twitter_timeline_type'];
		if ( ! array_key_exists( $instance['twitter_timeline_type'], $this->twitter_timeline_type ) ) {
			$instance['twitter_timeline_type'] = $this->default_instance['twitter_timeline_type'];
		}

		$instance['twitter_widget_username'] = sanitize_text_field( $new_instance['twitter_widget_username'] );
		$instance['twitter_widget_id']       = sanitize_text_field( $new_instance['twitter_widget_id'] );

		$twitter_widget_width = absint( $new_instance['twitter_widget_width'] );
		if ( $twitter_widget_width ) {
			// From publish.twitter.com: 220 to 1200 wide.
			$instance['twitter_widget_width'] = min( max( $twitter_widget_width, 220 ), 1200 );
		} else {
			$instance['twitter_widget_width'] = '';
		}

		$twitter_widget_height = absint( $new_instance['twitter_widget_height'] );
		if ( $twitter_widget_height ) {
			// From publish.twitter.com: at least 200 high.
			$instance['twitter_widget_height'] = max( $twitter_widget_height, 200 );
		} else {
			$instance['twitter_widget_height'] = '';
		}

		$twitter_widget_tweet_limit             = absint( $new_instance['twitter_widget_tweet_limit'] );
		$instance['twitter_widget_tweet_limit'] = ( $twitter_widget_tweet_limit ? $twitter_widget_tweet_limit : null );

		$instance['twitter_widget_theme'] = $new_instance['twitter_widget_theme'];
		if ( ! array_key_exists( $instance['twitter_widget_theme'], $this->twitter_widget_theme ) ) {
			$instance['twitter_widget_theme'] = $this->default_instance['twitter_widget_theme'];
		}

		$instance['twitter_widget_link_color']   = sanitize_hex_color( $new_instance['twitter_widget_link_color'] );
		$instance['twitter_widget_border_color'] = sanitize_hex_color( $new_instance['twitter_widget_border_color'] );

		$instance['twitter_widget_chrome'] = array();
		$chrome_settings                   = array(
			'noheader',
			'nofooter',
			'noborders',
			'noscrollbar',
			'transparent',
		);
		if ( is_array( $new_instance['twitter_widget_chrome'] ) ) {
			foreach ( $new_instance['twitter_widget_chrome'] as $chrome ) {
				if ( in_array( $chrome, $chrome_settings, true ) ) {
					$instance['twitter_widget_chrome'][] = $chrome;
				}
			}
		}

		return $instance;
	}

	/**
	 * Prints one text field.
	 *
	 * @param array  $instance Widget settings.
	 * @param string $key      Setting.
	 * @param string $label    Label.
	 * @param string $help     Help text.
	 * @param array  $attr     Input attributes, such as `type` and `min`.
	 */
	protected function print_field( $instance, $key, $label, $help = '', $attr = array() ) {
		$html = '';

		foreach ( array_merge( array( 'type' => 'text' ), $attr ) as $name => $value ) {
			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}

		printf(
			'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" value="%4$s"%5$s />%6$s</p>',
			esc_attr( $this->get_field_id( $key ) ),
			esc_html( $label ),
			esc_attr( $this->get_field_name( $key ) ),
			esc_attr( (string) $instance[ $key ] ),
			$html, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			$help ? '<br /><small>' . esc_html( $help ) . '</small>' : ''
		);
	}

	/**
	 * Prints one select field.
	 *
	 * @param array    $instance Widget settings.
	 * @param string   $key      Setting.
	 * @param string   $label    Label.
	 * @param string[] $choices  Choices.
	 */
	protected function print_select( $instance, $key, $label, $choices ) {
		printf(
			'<p><label for="%1$s">%2$s</label><select class="widefat" id="%1$s" name="%3$s">',
			esc_attr( $this->get_field_id( $key ) ),
			esc_html( $label ),
			esc_attr( $this->get_field_name( $key ) )
		);

		foreach ( $choices as $value => $text ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $value ),
				selected( $instance[ $key ], $value, false ),
				esc_html( $text )
			);
		}

		echo '</select></p>';
	}

	/**
	 * Prints the settings form.
	 *
	 * @param array $instance Widget settings.
	 */
	public function form( $instance ) {
		$instance    = wp_parse_args( (array) $instance, $this->default_instance );
		$is_timeline = 'timeline' === doxf_get_widget_options()['display'];

		printf(
			'<p><strong>%1$s</strong> %2$s <a href="%3$s">%4$s</a></p>',
			$is_timeline ? esc_html__( 'This widget shows X’s timeline.', 'easy-twitter-feed-widget' ) : esc_html__( 'This widget shows a Follow on X card.', 'easy-twitter-feed-widget' ),
			$is_timeline ? esc_html__( 'X often leaves it empty for visitors.', 'easy-twitter-feed-widget' ) : esc_html__( 'X’s free timeline no longer loads reliably.', 'easy-twitter-feed-widget' ),
			esc_url( admin_url( 'options-general.php?page=' . DOXF_ADMIN_PAGE . '#/settings' ) ),
			esc_html__( 'Change this in the settings', 'easy-twitter-feed-widget' )
		);

		if ( ! $is_timeline && ! $this->get_card_handle( $instance ) ) {
			printf( '<p class="notice notice-warning notice-alt">%s</p>', esc_html__( 'Enter your X username to show the card.', 'easy-twitter-feed-widget' ) );
		}

		$this->print_field( $instance, 'title', __( 'Title:', 'easy-twitter-feed-widget' ) );
		$this->print_field( $instance, 'twitter_widget_username', __( 'X username:', 'easy-twitter-feed-widget' ) );
		$this->print_field(
			$instance,
			'twitter_widget_width',
			__( 'Maximum Width:', 'easy-twitter-feed-widget' ),
			__( 'px; 220 to 1200', 'easy-twitter-feed-widget' ),
			array(
				'type' => 'number',
				'min'  => 220,
				'max'  => 1200,
			)
		);
		$this->print_select( $instance, 'twitter_widget_theme', __( 'Theme:', 'easy-twitter-feed-widget' ), $this->twitter_widget_theme );

		printf( '<p><strong>%s</strong></p>', esc_html__( 'Only for X’s timeline', 'easy-twitter-feed-widget' ) );

		$this->print_select( $instance, 'twitter_timeline_type', __( 'Timeline Type:', 'easy-twitter-feed-widget' ), $this->twitter_timeline_type );
		$this->print_field( $instance, 'twitter_widget_id', __( 'Widget ID:', 'easy-twitter-feed-widget' ), __( 'It can be empty, if you are using Timeline Type "Username".', 'easy-twitter-feed-widget' ) );
		$this->print_field(
			$instance,
			'twitter_widget_height',
			__( 'Height:', 'easy-twitter-feed-widget' ),
			__( 'px; at least 200', 'easy-twitter-feed-widget' ),
			array(
				'type' => 'number',
				'min'  => 200,
			)
		);
		$this->print_field(
			$instance,
			'twitter_widget_tweet_limit',
			__( 'Number of Tweets Shown:', 'easy-twitter-feed-widget' ),
			'',
			array(
				'type' => 'number',
				'min'  => 1,
				'max'  => 20,
			)
		);
		$this->print_field( $instance, 'twitter_widget_link_color', __( 'Link Color (hex):', 'easy-twitter-feed-widget' ) );
		$this->print_field( $instance, 'twitter_widget_border_color', __( 'Border Color (hex):', 'easy-twitter-feed-widget' ) );

		$chrome = array(
			'noheader'    => __( 'No Header', 'easy-twitter-feed-widget' ),
			'nofooter'    => __( 'No Footer', 'easy-twitter-feed-widget' ),
			'noborders'   => __( 'No Borders', 'easy-twitter-feed-widget' ),
			'noscrollbar' => __( 'No Scrollbar', 'easy-twitter-feed-widget' ),
			'transparent' => __( 'Transparent Background', 'easy-twitter-feed-widget' ),
		);

		printf( '<fieldset><legend>%s</legend>', esc_html__( 'Layout Options:', 'easy-twitter-feed-widget' ) );

		foreach ( $chrome as $value => $label ) {
			printf(
				'<label><input type="checkbox" name="%1$s[]" value="%2$s"%3$s /> %4$s</label><br />',
				esc_attr( $this->get_field_name( 'twitter_widget_chrome' ) ),
				esc_attr( $value ),
				checked( in_array( $value, (array) $instance['twitter_widget_chrome'], true ), true, false ),
				esc_html( $label )
			);
		}

		echo '</fieldset>';
	}
}
