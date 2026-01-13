<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Bold_Timeline_Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'bold_timeline';
	}

	public function get_title() {
		return 'Bold Timeline';
	}

	public function get_icon() {
		return 'eicon-timeline';
	}

	public function get_categories() {
		return array( 'basic' );
	}

	public function get_style_depends() {
		return array( 'bts-fontawesome', 'bts-timeline' );
	}

	public function get_script_depends() {
		return array( 'bts-timeline' );
	}

	public function _register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => 'Timeline Settings',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => 'Section Title',
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Our Story',
				'label_block' => true,
			)
		);

		$this->add_control(
			'padding',
			array(
				'label'           => 'Padding',
				'type'            => Controls_Manager::DIMENSIONS,
				'size_units'      => array( 'px' ),
				'selectors'       => array(),
				'default'         => array(
					'top'      => '40',
					'right'    => '40',
					'bottom'   => '40',
					'left'     => '40',
					'isLinked' => false,
					'unit'     => 'px',
				),
				'separator'       => 'before',
				'label_block'     => false,
				'device_args'     => array(),
				'show_label'      => true,
			)
		);

		$this->add_control(
			'year_font',
			array(
				'label'       => 'Year Font Family',
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Space Grotesk, "Inter", sans-serif',
				'label_block' => true,
			)
		);

		$this->add_control(
			'container_height',
			array(
				'label'      => 'Section Height',
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 400,
						'max' => 2000,
					),
					'vh' => array(
						'min' => 40,
						'max' => 140,
					),
				),
				'default'    => array(
					'unit' => 'vh',
					'size' => 100,
				),
			)
		);

		$this->add_control(
			'separator_height',
			array(
				'label'      => 'Separator Height',
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 100,
						'max' => 1200,
					),
					'%' => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 70,
				),
			)
		);

		$this->add_control(
			'separator_width',
			array(
				'label'      => 'Separator Width',
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 2,
						'max' => 80,
					),
					'%' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 4,
				),
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'   => 'Separator Color',
				'type'    => Controls_Manager::COLOR,
				'default' => '#111111',
			)
		);

		$this->add_control(
			'year_mode',
			array(
				'label'   => 'Year Display Mode',
				'type'    => Controls_Manager::SELECT,
				'default' => 'memory',
				'options' => array(
					'horizontal' => 'Horizontal',
					'wheel'      => 'Rotating Wheel',
					'line'       => 'Vertical Line',
					'memory'     => 'Memory lane',
				),
			)
		);

		$this->add_control(
			'default_image',
			array(
				'label' => 'Default Image',
				'type'  => Controls_Manager::MEDIA,
			)
		);

		$this->add_control(
			'button_icon_up',
			array(
				'label'   => 'Button Icon Up',
				'type'    => Controls_Manager::TEXT,
				'default' => 'fa-whiteboard fa-semibold fa-angle-up',
			)
		);

		$this->add_control(
			'button_icon_down',
			array(
				'label'   => 'Button Icon Down',
				'type'    => Controls_Manager::TEXT,
				'default' => 'fa-whiteboard fa-semibold fa-angle-down',
			)
		);

		$this->add_control(
			'button_icon_color',
			array(
				'label'   => 'Icon Color',
				'type'    => Controls_Manager::COLOR,
				'default' => '#111111',
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'year',
			array(
				'label'       => 'Year',
				'type'        => Controls_Manager::TEXT,
				'default'     => '2025',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'top_sub_title',
			array(
				'label'       => 'Top Sub Title',
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'headline',
			array(
				'label'       => 'Event Title',
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => 'Image',
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => '',
				),
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'       => 'Description',
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => '',
				'show_label'  => false,
				'placeholder' => 'Describe this milestone.',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => 'Timeline Items',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'year'        => '2016',
						'description' => 'Bold launch year.',
					),
					array(
						'year'        => '2019',
						'description' => 'Milestone growth.',
					),
				),
				'title_field' => '{{{ year }}}',
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$items = isset( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : array();
		$items = array_values(
			array_filter(
				$items,
				function ( $item ) {
					return ! empty( $item['year'] )
						|| ! empty( $item['description'] )
						|| ! empty( $item['image'] )
						|| ! empty( $item['headline'] )
						|| ! empty( $item['top_sub_title'] );
				}
			)
		);

		if ( empty( $items ) ) {
			return;
		}

		$padding = isset( $settings['padding'] ) ? $settings['padding'] : array();
		$unit    = isset( $padding['unit'] ) ? $padding['unit'] : 'px';
		$style   = sprintf(
			'padding:%s%s %s%s %s%s %s%s;',
			isset( $padding['top'] ) ? intval( $padding['top'] ) : 40,
			esc_html( $unit ),
			isset( $padding['right'] ) ? intval( $padding['right'] ) : 40,
			esc_html( $unit ),
			isset( $padding['bottom'] ) ? intval( $padding['bottom'] ) : 40,
			esc_html( $unit ),
			isset( $padding['left'] ) ? intval( $padding['left'] ) : 40,
			esc_html( $unit )
		);

		$section_height = $this->format_slider_value( $settings['container_height'] );
		if ( empty( $section_height ) ) {
			$section_height = '100vh';
		}
		$style .= 'height:' . $section_height . ';';

		$year_font = isset( $settings['year_font'] ) ? sanitize_text_field( $settings['year_font'] ) : '';
		if ( empty( $year_font ) ) {
			$year_font = 'Space Grotesk, "Inter", sans-serif';
		}
		$year_style = 'font-family:' . $year_font . ';';

		$year_mode = isset( $settings['year_mode'] ) ? $settings['year_mode'] : 'horizontal';
		if ( ! in_array( $year_mode, array( 'horizontal', 'wheel', 'line', 'memory' ), true ) ) {
			$year_mode = 'horizontal';
		}

		$separator_height = $this->format_slider_value( $settings['separator_height'] );
		$separator_width  = $this->format_slider_value( $settings['separator_width'] );
		$separator_color  = sanitize_hex_color( $settings['separator_color'] );
		if ( empty( $separator_color ) ) {
			$separator_color = '#111111';
		}

		$separator_style = sprintf(
			'--bts-sep-height:%s; --bts-sep-width:%s; --bts-sep-color:%s;',
			$separator_height ? $separator_height : '70%',
			$separator_width ? $separator_width : '4px',
			$separator_color
		);

		$data = array();

		foreach ( $items as $item ) {
			$image_url = isset( $item['image']['url'] ) ? $item['image']['url'] : '';
		$data[]    = array(
			'year'        => isset( $item['year'] ) ? sanitize_text_field( $item['year'] ) : '',
			'top_sub_title' => isset( $item['top_sub_title'] ) ? sanitize_text_field( $item['top_sub_title'] ) : '',
			'headline'    => isset( $item['headline'] ) ? sanitize_text_field( $item['headline'] ) : '',
			'image'       => $image_url ? esc_url( $image_url ) : '',
			'description' => isset( $item['description'] ) ? wp_kses_post( $item['description'] ) : '',
		);
		}

		$json = wp_json_encode( $data );
		if ( false === $json ) {
			$json = '[]';
		}

		$default_image = isset( $settings['default_image']['url'] ) ? $settings['default_image']['url'] : '';
		$button_icon_up = isset( $settings['button_icon_up'] ) ? sanitize_text_field( $settings['button_icon_up'] ) : 'fa-whiteboard fa-semibold fa-angle-up';
		$button_icon_down = isset( $settings['button_icon_down'] ) ? sanitize_text_field( $settings['button_icon_down'] ) : 'fa-whiteboard fa-semibold fa-angle-down';
		$button_icon_color = sanitize_hex_color( isset( $settings['button_icon_color'] ) ? $settings['button_icon_color'] : '#111111' );
		if ( empty( $button_icon_color ) ) {
			$button_icon_color = '#111111';
		}
		$style .= '--bts-btn-icon-color:' . $button_icon_color . ';';

		echo bts_render_timeline_markup(
			array(
				'title'           => $settings['title'],
				'style'           => $style,
				'data'            => $json,
				'items_array'     => $data,
				'year_style'      => $year_style,
				'separator_style' => $separator_style,
				'year_mode'       => $year_mode,
				'default_image'   => $default_image,
				'button_icon_up'  => $button_icon_up,
				'button_icon_down'=> $button_icon_down,
				'button_icon_color' => $button_icon_color,
			)
		);
	}

	private function format_slider_value( $value ) {
		if ( ! is_array( $value ) || empty( $value['size'] ) ) {
			return '';
		}

		$unit = isset( $value['unit'] ) ? $value['unit'] : 'px';
		$size = floatval( $value['size'] );

		if ( 0 === $size ) {
			return '';
		}

		return $size . $unit;
	}
}
