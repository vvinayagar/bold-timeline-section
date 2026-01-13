<?php
/**
 * Plugin Name: Bold Timeline Section
 * Description: Adds a bold, animated timeline section with rotating years and image/description layout.
 * Version: 1.0.0
 * Created By: VIN TECH NETWORK
 * Contributor: S.GANESAN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BTS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BTS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BTS_OPTION_KEY', 'bts_timeline_settings' );

add_action( 'init', 'bts_register_assets' );
add_action( 'elementor/frontend/before_register_scripts', 'bts_register_assets' );
add_action( 'elementor/editor/before_enqueue_scripts', 'bts_register_assets' );
add_action( 'elementor/widgets/register', 'bts_register_elementor_widget' );

add_action( 'admin_menu', 'bts_register_settings_page' );
add_action( 'admin_init', 'bts_register_settings' );
add_shortcode( 'bold_timeline', 'bts_render_timeline_shortcode' );

function bts_register_assets() {
	wp_register_style(
		'bts-timeline',
		BTS_PLUGIN_URL . 'assets/css/timeline.css',
		array(),
		'1.0.0'
	);
	wp_register_style(
		'bts-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
		array(),
		'6.5.0'
	);
	wp_register_script(
		'bts-gsap',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js',
		array(),
		'3.14.1',
		true
	);
	wp_register_script(
		'bts-gsap-scroll-trigger',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/ScrollTrigger.min.js',
		array( 'bts-gsap' ),
		'3.14.1',
		true
	);
	wp_register_script(
		'bts-gsap-scroll-to',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/ScrollToPlugin.min.js',
		array( 'bts-gsap' ),
		'3.14.1',
		true
	);
	wp_register_script(
		'bts-timeline',
		BTS_PLUGIN_URL . 'assets/js/timeline.js',
		array( 'bts-gsap', 'bts-gsap-scroll-trigger', 'bts-gsap-scroll-to' ),
		'1.0.0',
		true
	);
}

function bts_register_elementor_widget( $widgets_manager ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	if ( ! class_exists( '\Bold_Timeline_Elementor_Widget' ) ) {
		require_once BTS_PLUGIN_DIR . 'includes/class-bts-elementor-widget.php';
	}

	if ( ! class_exists( '\Bold_Timeline_Elementor_Widget' ) ) {
		return;
	}

	$widgets_manager->register( new \Bold_Timeline_Elementor_Widget() );
}

function bts_register_settings_page() {
	add_options_page(
		'Bold Timeline',
		'Bold Timeline',
		'manage_options',
		'bold-timeline',
		'bts_render_settings_page'
	);
}

function bts_register_settings() {
	register_setting( 'bts_timeline_group', BTS_OPTION_KEY, 'bts_sanitize_settings' );
}

function bts_sanitize_settings( $input ) {
	$clean = array(
		'title'           => '',
		'padding'         => array(
			'top'    => 40,
			'right'  => 40,
			'bottom' => 40,
			'left'   => 40,
		),
		'items'           => array(),
		'default_image'   => '',
		'year_mode'       => 'memory',
		'year_font'       => 'Space Grotesk, "Inter", sans-serif',
		'section_height'   => '100vh',
		'separator_height' => '70%',
		'separator_width'  => '4px',
		'separator_color'  => '#111111',
		'button_icon_up'   => 'fa-whiteboard fa-semibold fa-angle-up',
		'button_icon_down' => 'fa-whiteboard fa-semibold fa-angle-down',
		'button_icon_color'=> '#111111',
	);

	if ( isset( $input['title'] ) ) {
		$clean['title'] = sanitize_text_field( $input['title'] );
	}

	if ( isset( $input['padding'] ) && is_array( $input['padding'] ) ) {
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $input['padding'][ $side ] ) ) {
				$clean['padding'][ $side ] = max( 0, min( 300, intval( $input['padding'][ $side ] ) ) );
			}
		}
	}

	if ( isset( $input['default_image'] ) ) {
		$clean['default_image'] = esc_url_raw( $input['default_image'] );
	}

	if ( isset( $input['year_mode'] ) && in_array( $input['year_mode'], array( 'horizontal', 'wheel', 'line', 'memory' ), true ) ) {
		$clean['year_mode'] = $input['year_mode'];
	}

	if ( isset( $input['year_font'] ) ) {
		$clean['year_font'] = sanitize_text_field( $input['year_font'] );
	}

	if ( isset( $input['section_height'] ) ) {
		$clean['section_height'] = sanitize_text_field( $input['section_height'] );
	}

	if ( isset( $input['separator_height'] ) ) {
		$clean['separator_height'] = sanitize_text_field( $input['separator_height'] );
	}

	if ( isset( $input['separator_width'] ) ) {
		$clean['separator_width'] = sanitize_text_field( $input['separator_width'] );
	}

	if ( isset( $input['separator_color'] ) ) {
		$color = sanitize_hex_color( $input['separator_color'] );
		if ( $color ) {
			$clean['separator_color'] = $color;
		}
	}

	if ( isset( $input['button_icon_up'] ) ) {
		$clean['button_icon_up'] = sanitize_text_field( $input['button_icon_up'] );
	}

	if ( isset( $input['button_icon_down'] ) ) {
		$clean['button_icon_down'] = sanitize_text_field( $input['button_icon_down'] );
	}

	if ( isset( $input['button_icon_color'] ) ) {
		$color = sanitize_hex_color( $input['button_icon_color'] );
		if ( $color ) {
			$clean['button_icon_color'] = $color;
		}
	}

	if ( isset( $input['items'] ) && is_array( $input['items'] ) ) {
		foreach ( $input['items'] as $item ) {
		if (
			empty( $item['year'] )
			&& empty( $item['description'] )
			&& empty( $item['image'] )
			&& empty( $item['headline'] )
			&& empty( $item['top_sub_title'] )
		) {
			continue;
		}

		$clean['items'][] = array(
			'year'        => isset( $item['year'] ) ? sanitize_text_field( $item['year'] ) : '',
			'top_sub_title' => isset( $item['top_sub_title'] ) ? sanitize_text_field( $item['top_sub_title'] ) : '',
			'headline'    => isset( $item['headline'] ) ? sanitize_text_field( $item['headline'] ) : '',
			'image'       => isset( $item['image'] ) ? esc_url_raw( $item['image'] ) : '',
			'description' => isset( $item['description'] ) ? wp_kses_post( $item['description'] ) : '',
		);
		}
	}

	return $clean;
}

function bts_render_settings_page() {
	$options = get_option( BTS_OPTION_KEY );
	$options = is_array( $options ) ? $options : array();
	$title   = isset( $options['title'] ) ? $options['title'] : '';
	$padding         = isset( $options['padding'] ) && is_array( $options['padding'] ) ? $options['padding'] : array();
	$items           = isset( $options['items'] ) && is_array( $options['items'] ) ? $options['items'] : array();
	$default_image    = isset( $options['default_image'] ) ? $options['default_image'] : '';
	$year_mode       = isset( $options['year_mode'] ) ? $options['year_mode'] : 'memory';
	$year_font       = isset( $options['year_font'] ) ? $options['year_font'] : 'Space Grotesk, "Inter", sans-serif';
	$section_height  = isset( $options['section_height'] ) ? $options['section_height'] : '100vh';
	$separator_height = isset( $options['separator_height'] ) ? $options['separator_height'] : '70%';
	$separator_width = isset( $options['separator_width'] ) ? $options['separator_width'] : '4px';
	$separator_color = isset( $options['separator_color'] ) ? $options['separator_color'] : '#111111';
	$button_icon_up  = isset( $options['button_icon_up'] ) ? $options['button_icon_up'] : 'fa-whiteboard fa-semibold fa-angle-up';
	$button_icon_down = isset( $options['button_icon_down'] ) ? $options['button_icon_down'] : 'fa-whiteboard fa-semibold fa-angle-down';
	$button_icon_color = sanitize_hex_color( isset( $options['button_icon_color'] ) ? $options['button_icon_color'] : '#111111' );
	$button_icon_color = $button_icon_color ? $button_icon_color : '#111111';

	$padding_defaults = array(
		'top'    => 40,
		'right'  => 40,
		'bottom' => 40,
		'left'   => 40,
	);
	$padding = array_merge( $padding_defaults, $padding );

	wp_enqueue_media();
	wp_enqueue_script(
		'bts-admin',
		BTS_PLUGIN_URL . 'assets/js/admin.js',
		array( 'jquery' ),
		'1.0.0',
		true
	);
	wp_enqueue_style(
		'bts-admin',
		BTS_PLUGIN_URL . 'assets/css/admin.css',
		array(),
		'1.0.0'
	);
	?>
	<div class="wrap">
		<h1>Bold Timeline</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'bts_timeline_group' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="bts-title">Section Title</label></th>
					<td>
						<input type="text" id="bts-title" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[title]" value="<?php echo esc_attr( $title ); ?>" class="regular-text">
					</td>
				</tr>
				<tr>
					<th scope="row">Padding (px)</th>
					<td class="bts-padding-fields">
						<label>
							Top
							<input type="number" min="0" max="300" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[padding][top]" value="<?php echo esc_attr( $padding['top'] ); ?>">
						</label>
						<label>
							Right
							<input type="number" min="0" max="300" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[padding][right]" value="<?php echo esc_attr( $padding['right'] ); ?>">
						</label>
						<label>
							Bottom
							<input type="number" min="0" max="300" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[padding][bottom]" value="<?php echo esc_attr( $padding['bottom'] ); ?>">
						</label>
						<label>
							Left
							<input type="number" min="0" max="300" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[padding][left]" value="<?php echo esc_attr( $padding['left'] ); ?>">
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-default-image">Default Image</label></th>
					<td>
						<input type="text" id="bts-default-image" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[default_image]" value="<?php echo esc_attr( $default_image ); ?>" class="regular-text bts-default-image">
						<button type="button" class="button bts-select-default-image">Select</button>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-year-mode">Year Mode</label></th>
					<td>
						<select id="bts-year-mode" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[year_mode]">
							<option value="horizontal" <?php selected( $year_mode, 'horizontal' ); ?>>Horizontal (default)</option>
							<option value="wheel" <?php selected( $year_mode, 'wheel' ); ?>>Rotating wheel</option>
							<option value="line" <?php selected( $year_mode, 'line' ); ?>>GSAP line scroll</option>
							<option value="memory" <?php selected( $year_mode, 'memory' ); ?>>Memory lane</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-year-font">Year Font</label></th>
					<td>
						<input type="text" id="bts-year-font" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[year_font]" value="<?php echo esc_attr( $year_font ); ?>" class="regular-text">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-section-height">Section Height</label></th>
					<td>
						<input type="text" id="bts-section-height" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[section_height]" value="<?php echo esc_attr( $section_height ); ?>" class="regular-text" placeholder="100vh">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-separator-height">Separator Height</label></th>
					<td>
						<input type="text" id="bts-separator-height" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[separator_height]" value="<?php echo esc_attr( $separator_height ); ?>" class="regular-text" placeholder="70%">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-separator-width">Separator Width</label></th>
					<td>
						<input type="text" id="bts-separator-width" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[separator_width]" value="<?php echo esc_attr( $separator_width ); ?>" class="regular-text" placeholder="4px">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-separator-color">Separator Color</label></th>
					<td>
						<input type="color" id="bts-separator-color" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[separator_color]" value="<?php echo esc_attr( $separator_color ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-button-icon-up">Button Icon Up (classes)</label></th>
					<td>
						<input type="text" id="bts-button-icon-up" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[button_icon_up]" value="<?php echo esc_attr( $button_icon_up ); ?>" class="regular-text">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-button-icon-down">Button Icon Down (classes)</label></th>
					<td>
						<input type="text" id="bts-button-icon-down" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[button_icon_down]" value="<?php echo esc_attr( $button_icon_down ); ?>" class="regular-text">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bts-button-icon-color">Icon Color</label></th>
					<td>
						<input type="color" id="bts-button-icon-color" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[button_icon_color]" value="<?php echo esc_attr( $button_icon_color ); ?>">
					</td>
				</tr>
			</table>

			<h2>Timeline Items</h2>
			<div class="bts-items" data-prototype="<?php echo esc_attr( bts_get_item_row_html( '__INDEX__', array() ) ); ?>">
				<?php
				if ( empty( $items ) ) {
					echo bts_get_item_row_html( 0, array() );
				} else {
					foreach ( $items as $index => $item ) {
						echo bts_get_item_row_html( $index, $item );
					}
				}
				?>
			</div>
			<p>
				<button type="button" class="button button-secondary bts-add-item">Add Year</button>
			</p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function bts_get_item_row_html( $index, $item ) {
	$year        = isset( $item['year'] ) ? $item['year'] : '';
	$image       = isset( $item['image'] ) ? $item['image'] : '';
	$description = isset( $item['description'] ) ? $item['description'] : '';
	$headline    = isset( $item['headline'] ) ? $item['headline'] : '';
	$top_sub_title = isset( $item['top_sub_title'] ) ? $item['top_sub_title'] : '';

	ob_start();
	?>
	<div class="bts-item">
		<div class="bts-item-header">
			<strong>Year Item</strong>
			<button type="button" class="button-link-delete bts-remove-item">Remove</button>
		</div>
		<p>
			<label>Year<br>
				<input type="text" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[items][<?php echo esc_attr( $index ); ?>][year]" value="<?php echo esc_attr( $year ); ?>" class="regular-text">
			</label>
		</p>
		<p>
			<label>Top Sub Title<br>
				<input type="text" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[items][<?php echo esc_attr( $index ); ?>][top_sub_title]" value="<?php echo esc_attr( $top_sub_title ); ?>" class="regular-text">
			</label>
		</p>
		<p>
			<label>Event Title<br>
				<input type="text" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[items][<?php echo esc_attr( $index ); ?>][headline]" value="<?php echo esc_attr( $headline ); ?>" class="regular-text">
			</label>
		</p>
		<p>
			<label>Image URL<br>
				<input type="text" name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[items][<?php echo esc_attr( $index ); ?>][image]" value="<?php echo esc_attr( $image ); ?>" class="regular-text bts-image-url">
				<button type="button" class="button bts-select-image">Select</button>
			</label>
		</p>
		<p>
			<label>Description<br>
				<textarea name="<?php echo esc_attr( BTS_OPTION_KEY ); ?>[items][<?php echo esc_attr( $index ); ?>][description]" rows="4" class="large-text"><?php echo esc_textarea( $description ); ?></textarea>
			</label>
		</p>
		<hr>
	</div>
	<?php
	return ob_get_clean();
}

function bts_render_timeline_shortcode() {
	$options = get_option( BTS_OPTION_KEY );
	if ( empty( $options['items'] ) || ! is_array( $options['items'] ) ) {
		return '';
	}

	$items   = array_values( array_filter( $options['items'] ) );
	$title   = isset( $options['title'] ) ? $options['title'] : '';
	$padding = isset( $options['padding'] ) && is_array( $options['padding'] ) ? $options['padding'] : array();
	$padding = array_merge(
		array(
			'top'    => 40,
			'right'  => 40,
			'bottom' => 40,
			'left'   => 40,
		),
		$padding
	);

	$default_image   = isset( $options['default_image'] ) ? $options['default_image'] : '';
	$year_mode       = isset( $options['year_mode'] ) ? $options['year_mode'] : 'horizontal';
	$year_font       = isset( $options['year_font'] ) ? $options['year_font'] : 'Space Grotesk, "Inter", sans-serif';
	$section_height  = bts_sanitize_measurement( isset( $options['section_height'] ) ? $options['section_height'] : '', '100vh' );
	$separator_height = bts_sanitize_measurement( isset( $options['separator_height'] ) ? $options['separator_height'] : '', '70%' );
	$separator_width = bts_sanitize_measurement( isset( $options['separator_width'] ) ? $options['separator_width'] : '', '4px' );
	$separator_color = sanitize_hex_color( isset( $options['separator_color'] ) ? $options['separator_color'] : '#111111' );
	$separator_color = $separator_color ? $separator_color : '#111111';
	$button_icon_up  = isset( $options['button_icon_up'] ) ? $options['button_icon_up'] : 'fa-whiteboard fa-semibold fa-angle-up';
	$button_icon_down = isset( $options['button_icon_down'] ) ? $options['button_icon_down'] : 'fa-whiteboard fa-semibold fa-angle-down';

	wp_enqueue_style( 'bts-timeline' );
	wp_enqueue_script( 'bts-timeline' );
	wp_enqueue_style( 'bts-fontawesome' );

	$style = sprintf(
		'padding:%dpx %dpx %dpx %dpx; height:%s; --bts-btn-icon-color:%s;',
		intval( $padding['top'] ),
		intval( $padding['right'] ),
		intval( $padding['bottom'] ),
		intval( $padding['left'] ),
		esc_attr( $section_height ),
		esc_attr( $button_icon_color )
	);

	$data = array();
	foreach ( $items as $item ) {
		$data[] = array(
			'year'        => isset( $item['year'] ) ? $item['year'] : '',
			'top_sub_title' => isset( $item['top_sub_title'] ) ? $item['top_sub_title'] : '',
			'headline'    => isset( $item['headline'] ) ? $item['headline'] : '',
			'image'       => isset( $item['image'] ) ? $item['image'] : '',
			'description' => isset( $item['description'] ) ? $item['description'] : '',
		);
	}

	$json = wp_json_encode( $data );
	if ( false === $json ) {
		$json = '[]';
	}

	$year_style      = 'font-family:' . esc_attr( $year_font ) . ';';
	$separator_style = sprintf( '--bts-sep-height:%s; --bts-sep-width:%s; --bts-sep-color:%s;', $separator_height, $separator_width, $separator_color );

	return bts_render_timeline_markup(
		array(
			'title'             => $title,
			'style'             => $style,
			'data'              => $json,
			'items_array'       => $data,
			'year_style'        => $year_style,
			'separator_style'   => $separator_style,
			'year_mode'         => $year_mode,
			'default_image'     => $default_image,
			'button_icon_up'    => $button_icon_up,
			'button_icon_down'  => $button_icon_down,
			'button_icon_color' => $button_icon_color,
		)
	);
}

function bts_sanitize_measurement( $value, $default ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^\d+(\.\d+)?(px|vh|vw|%)$/', $value ) ) {
		return $value;
	}
	return $default;
}

function bts_render_timeline_markup( $args = array() ) {
	$title            = isset( $args['title'] ) ? $args['title'] : '';
	$style            = isset( $args['style'] ) ? $args['style'] : '';
	$data             = isset( $args['data'] ) ? $args['data'] : '[]';
	$items_array      = isset( $args['items_array'] ) && is_array( $args['items_array'] ) ? $args['items_array'] : array();
	$year_style       = isset( $args['year_style'] ) ? $args['year_style'] : '';
	$separator_style  = isset( $args['separator_style'] ) ? $args['separator_style'] : '';
	$year_mode        = isset( $args['year_mode'] ) ? $args['year_mode'] : 'memory';
	$year_mode        = in_array( $year_mode, array( 'horizontal', 'wheel', 'line', 'memory' ), true ) ? $year_mode : 'horizontal';
	$default_image    = isset( $args['default_image'] ) ? esc_url( $args['default_image'] ) : '';
	$icon_up          = isset( $args['button_icon_up'] ) ? sanitize_text_field( $args['button_icon_up'] ) : 'fa-whiteboard fa-semibold fa-angle-up';
	$icon_down        = isset( $args['button_icon_down'] ) ? sanitize_text_field( $args['button_icon_down'] ) : 'fa-whiteboard fa-semibold fa-angle-down';

	if ( 'memory' === $year_mode ) {
		return bts_render_memory_lane_markup( $args );
	}

	ob_start();
	?>
	<section class="bts-timeline" style="<?php echo esc_attr( $style ); ?>" data-items="<?php echo esc_attr( $data ); ?>" data-year-mode="<?php echo esc_attr( $year_mode ); ?>" data-default-image="<?php echo esc_attr( $default_image ); ?>">
		<?php if ( ! empty( $title ) ) : ?>
			<h2 class="bts-title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<div class="bts-inner">
			<div class="bts-left">
				<button type="button" class="bts-btn bts-btn-up" aria-label="Previous year">
					<span class="bts-btn-icon"><i class="<?php echo esc_attr( $icon_up ); ?>" aria-hidden="true"></i></span>
				</button>
				<div class="bts-year-wrapper bts-mode-<?php echo esc_attr( $year_mode ); ?>">
					<div class="bts-year-text">
						<span class="bts-year-value" aria-live="polite" style="<?php echo esc_attr( $year_style ); ?>"></span>
					</div>
					<div class="bts-year-wheel" aria-hidden="true">
						<div class="bts-year-wheel-track" style="<?php echo esc_attr( $year_style ); ?>">
							<?php foreach ( $items_array as $wheel_item ) : ?>
								<span class="bts-year-wheel-item"><?php echo esc_html( isset( $wheel_item['year'] ) ? $wheel_item['year'] : '' ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
				<button type="button" class="bts-btn bts-btn-down" aria-label="Next year">
					<span class="bts-btn-icon"><i class="<?php echo esc_attr( $icon_down ); ?>" aria-hidden="true"></i></span>
				</button>
			</div>
			<div class="bts-separator">
				<span class="bts-separator-line" style="<?php echo esc_attr( $separator_style ); ?>"></span>
			</div>
			<div class="bts-right">
				<div class="bts-media">
					<img class="bts-image" src="" alt="">
				</div>
				<div class="bts-description"></div>
			</div>
		</div>
	</section>
	<?php

	return ob_get_clean();
}


function bts_render_memory_lane_markup( $args = array() ) {
    $title           = isset( $args['title'] ) ? $args['title'] : '';
    $style           = isset( $args['style'] ) ? $args['style'] : '';
    $data            = isset( $args['data'] ) ? $args['data'] : '[]';
    $separator_style = isset( $args['separator_style'] ) ? $args['separator_style'] : '';
    $year_style      = isset( $args['year_style'] ) ? $args['year_style'] : '';
    $default_image   = isset( $args['default_image'] ) ? esc_url( $args['default_image'] ) : '';
    $items           = is_array( $args['items_array'] ) ? $args['items_array'] : array();

    if ( empty( $items ) ) {
        $decoded = json_decode( $data, true );
        if ( is_array( $decoded ) ) {
            $items = $decoded;
        }
    }

    if ( empty( $items ) ) {
        return '';
    }

    $kicker  = esc_html__( 'Personal Archive', 'bold-timeline-section' );
    $tagline = esc_html__( 'Scroll the years to reveal the snapshots and places that still feel vivid today.', 'bold-timeline-section' );
    $intro   = $title ? $title : esc_html__( 'Memory Lane', 'bold-timeline-section' );

    ob_start();
    ?>
    <section class="bts-timeline bts-memory-lane" style="<?php echo esc_attr( $style ); ?>" data-items="<?php echo esc_attr( $data ); ?>" data-year-mode="memory" data-default-image="<?php echo esc_attr( $default_image ); ?>">
        <div class="memories">
            <div class="container memories__container">
                <div class="memories__intro">
                    <p class="memories__kicker"><?php echo esc_html( $kicker ); ?></p>
                    <h2><?php echo esc_html( $intro ); ?></h2>
                    <p><?php echo esc_html( $tagline ); ?></p>
                </div>
                <div class="memories__layout row g-0">
                    <div class="col-12 col-lg-4">
                        <ul class="list-years" style="<?php echo esc_attr( $year_style ); ?>">
                            <?php foreach ( $items as $index => $item ) : ?>
                                <?php
                                $year     = isset( $item['year'] ) && '' !== $item['year'] ? $item['year'] : sprintf( esc_html__( 'Year %s', 'bold-timeline-section' ), $index + 1 );
                                ?>
                                <li>
                                    <a href="#" data-index="<?php echo esc_attr( $index ); ?>">
                                        <span class="year"><?php echo esc_html( $year ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-8">
                        <div class="memory-stage">
                            <?php foreach ( $items as $index => $item ) : ?>
                                <?php
                                $year        = isset( $item['year'] ) && '' !== $item['year'] ? $item['year'] : sprintf( esc_html__( 'Year %s', 'bold-timeline-section' ), $index + 1 );
                                $headline    = isset( $item['headline'] ) ? $item['headline'] : '';
                                $top_sub_title = isset( $item['top_sub_title'] ) ? $item['top_sub_title'] : '';
                                $description = isset( $item['description'] ) ? $item['description'] : '';
                                $image       = isset( $item['image'] ) && '' !== $item['image'] ? esc_url( $item['image'] ) : $default_image;
                                $eyebrow     = '' !== $top_sub_title ? $top_sub_title : $year;
                                if ( '' === $headline ) {
                                    $headline = $year;
                                }
                                ?>
                                <div class="memory-card" data-index="<?php echo esc_attr( $index ); ?>" data-bg="<?php echo esc_attr( $image ); ?>">
                                    <p class="memory-card__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
                                    <h3><?php echo esc_html( $headline ); ?></h3>
                                    <?php if ( $description ) : ?>
                                        <div class="memory-card__summary"><?php echo wp_kses_post( $description ); ?></div>
                                    <?php endif; ?>
                                    <div class="memory-card__meta">
                                        <?php if ( $year ) : ?>
                                            <span><?php echo esc_html( $year ); ?></span>
                                        <?php endif; ?>
                                        <?php if ( $headline ) : ?>
                                            <span><?php echo esc_html( $headline ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <input type="hidden" class="img-get" value="<?php echo esc_attr( $image ); ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php

    return ob_get_clean();
}

