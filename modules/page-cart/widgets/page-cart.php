<?php

namespace UltimateStoreKit\Modules\PageCart\Widgets;

use UltimateStoreKit\Base\Module_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

// phpcs:disable WordPressVIPMinimum.Performance.WPQueryParams -- WordPressVIPMinimum targets the VIP platform, not the plugin directory. These exclusionary parameters come from a widget's own "exclude" control: the list is whatever the site owner picked in Elementor, applied to a bounded result set, not an unbounded catalogue scan.

if ( ! defined( 'ABSPATH' ) )
	exit; // Exit if accessed directly

class Page_Cart extends Module_Base {

	public const WIDGET_NAME = 'usk-page-cart';

	public function get_name() {
		return self::WIDGET_NAME;
	}

	/**
	 * Default widget settings for editor and cart-page fallback render.
	 */
	public static function get_default_settings() {
		return [
			'show_image'    => 'yes',
			'show_title'    => 'yes',
			'show_price'    => 'yes',
			'show_quantity' => 'yes',
			'show_subtotal' => 'yes',
		];
	}

	public static function get_frontend_style_handles() {
		return [ 'usk-font', 'usk-page-cart' ];
	}

	public function get_title() {
		return BDTUSK . esc_html__( 'Cart Page', 'ultimate-store-kit' );
	}

	public function get_icon() {
		return 'usk-widget-icon usk-icon-page-cart usk-new';
	}

	public function get_categories() {
		return [ 'ultimate-store-kit' ];
	}

	// public function show_in_panel() {
	//     return get_post_type() !== 'page';
	// }

	public function get_style_depends() {
		if ( $this->usk_is_edit_mode() ) {
			return [ 'usk-all-styles' ];
		}

		return self::get_frontend_style_handles();
	}
	public function get_keywords() {
		return [ 'page', 'cart' ];
	}

	public function has_widget_inner_wrapper(): bool {
		return ! \Elementor\Plugin::$instance->experiments->is_feature_active( 'e_optimized_markup' );
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function count_visible_columns( array $settings ) {
		$count = 1;

		foreach ( array_keys( self::get_default_settings() ) as $setting_key ) {
			if ( ! empty( $settings[ $setting_key ] ) && 'yes' === $settings[ $setting_key ] ) {
				++$count;
			}
		}

		return $count;
	}

	protected function is_column_visible( array $settings, $key ) {
		return ! empty( $settings[ $key ] ) && 'yes' === $settings[ $key ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_cart_layout',
			[ 
				'label' => __( 'Cart Layout', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_image',
			[ 
				'label'   => __( 'Show Image', 'ultimate-store-kit' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_title',
			[ 
				'label'   => __( 'Show Title', 'ultimate-store-kit' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_price',
			[ 
				'label'   => __( 'Show Price', 'ultimate-store-kit' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_quantity',
			[ 
				'label'   => __( 'Show Quantity', 'ultimate-store-kit' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_subtotal',
			[ 
				'label'   => __( 'Show Subtotal', 'ultimate-store-kit' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'cart_heading_style_section',
			[ 
				'label' => __( 'Cart Heading', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'cart_heading_align',
			[ 
				'label'     => __( 'Alignment', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [ 
					'left'   => [ 
						'title' => __( 'Left', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [ 
						'title' => __( 'Center', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [ 
						'title' => __( 'Right', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce thead th' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cart_heading_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce thead th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'cart_heading_background',
				'label'    => esc_html__( 'Background', 'ultimate-store-kit' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table th',
				'exclude'  => [ 
					'image'
				]
			]
		);
		
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'cart_heading_border',
				'label'    => esc_html__( 'Border', 'ultimate-store-kit' ),
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table th',
				'separator' => 'before',
			]
		);
		
		$this->add_responsive_control(
			'cart_heading_padding',
			[ 
				'label'      => esc_html__( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'cart_heading_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce thead th',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'product_item_style_section',
			[ 
				'label' => __( 'Cart Item', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'product_item_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table td',
			]
		);
		$this->add_responsive_control(
			'product_item_padding',
			[ 
				'label'      => esc_html__( 'Cell Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'product_item_even_bg_color',
			[ 
				'label'     => esc_html__( 'Even Row Background Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table_responsive tr:nth-child(2n) td' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'product_item_odd_bg_color',
			[ 
				'label'     => esc_html__( 'Odd Row Background Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table tr:nth-child(odd)' => 'background-color: {{VALUE}};',
				],
			]
		);
		
		$this->add_responsive_control(
			'product_item_align',
			[ 
				'label'     => __( 'Alignment', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [ 
					'left'   => [ 
						'title' => __( 'Left', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [ 
						'title' => __( 'Center', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [ 
						'title' => __( 'Right', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table td' => 'text-align: {{VALUE}};',
					// '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .quantity' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'product_image_heading',
			[ 
				'label'     => esc_html__( 'Product Image', 'ultimate-store-kit' ) . BDTUSK_NC,
				'type'      => Controls_Manager::HEADING,
				'condition' => [ 
					'show_image' => 'yes',
				],
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'product_image_size',
			[ 
				'label'     => __( 'Image Size', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'     => [ 
					'px' => [ 
						'min' => 50,
						'max' => 200,
					],
					'%'  => [ 
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-image a img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [ 
					'show_image' => 'yes',
				]
			]
		);
		
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'product_image_border',
				'label'    => esc_html__( 'Border', 'ultimate-store-kit' ),
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-image a img',
				'condition' => [ 
					'show_image' => 'yes',
				]
			]
		);
		
		$this->add_responsive_control(
			'product_image_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-image a img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [ 
					'show_image' => 'yes',
				]
			]
		);

		$this->add_control(
			'product_title_heading',
			[ 
				'label'     => esc_html__( 'Product Title', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => [ 
					'show_title' => 'yes',
				],
				'separator' => 'before'
			]
		);

		$this->add_control(
			'product_title_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-title a' => 'color: {{VALUE}};',
				],
				'condition' => [ 
					'show_title' => 'yes',
				]
			]
		);

		$this->add_control(
			'product_title_hover_color',
			[ 
				'label'     => __( 'Hover Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-title a:hover' => 'color: {{VALUE}};',
				],
				'condition' => [ 
					'show_title' => 'yes',
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'      => 'product_title_typo',
				'selector'  => '{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-title a',
				'condition' => [ 
					'show_title' => 'yes',
				]
			]
		);

		$this->add_control(
			'product_price_heading',
			[ 
				'label'     => esc_html__( 'Product Price', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => [ 
					'show_price' => 'yes',
				],
				'separator' => 'before'
			]
		);

		$this->add_control(
			'product_price_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-price' => 'color: {{VALUE}};',
				],
				'condition' => [ 
					'show_price' => 'yes',
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'      => 'product_price_typo',
				'selector'  => '{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-price',
				'condition' => [ 
					'show_price' => 'yes',
				]
			]
		);

		$this->add_control(
			'product_quantity_heading',
			[ 
				'label'     => esc_html__( 'Product Quantity', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => [ 
					'show_quantity' => 'yes',
				],
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'product_quantity_width',
			[ 
				'label'     => __( 'Width', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 
					'px' => [ 
						'min' => 50,
						'max' => 200,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition' => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_control(
			'product_quantity_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty' => 'color: {{VALUE}};',
				],
				'condition' => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_responsive_control(
			'product_quantity_align',
			[ 
				'label'     => __( 'Alignment', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [ 
					'left'   => [ 
						'title' => __( 'Left', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [ 
						'title' => __( 'Center', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [ 
						'title' => __( 'Right', 'ultimate-store-kit' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty' => 'text-align: {{VALUE}};',
				],
				'condition' => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'      => 'product_quantity_typo',
				'selector'  => '{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty',
				'condition' => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_responsive_control(
			'product_quantity_padding',
			[ 
				'label'      => __( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'      => 'product_quantity_border',
				'selector'  => '{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty',
				'condition' => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_responsive_control(
			'product_quantity_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .usk-product-quantity .input-text.qty' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
				'condition'  => [ 
					'show_quantity' => 'yes',
				]
			]
		);

		$this->add_control(
			'product_subtotal_heading',
			[ 
				'label'     => esc_html__( 'Product Sub Total', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => [ 
					'show_subtotal' => 'yes',
				],
				'separator' => 'before'
			]
		);

		$this->add_control(
			'product_subtotal_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-subtotal' => 'color: {{VALUE}};',
				],
				'condition' => [ 
					'show_subtotal' => 'yes',
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'      => 'product_subtotal_typo',
				'selector'  => '{{WRAPPER}} .usk-page-cart .woocommerce tbody .usk-product-subtotal',
				'condition' => [ 
					'show_subtotal' => 'yes',
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'cart_actions_style_section',
			[ 
				'label' => __( 'Close Button', 'ultimate-store-kit' ) . BDTUSK_NC,
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->start_controls_tabs( 'remove_button_tabs' );
		$this->start_controls_tab(
			'remove_button_normal',
			[ 
				'label' => __( 'Normal', 'ultimate-store-kit' ),
			]
		);
		
		$this->add_control(
			'remove_button_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove' => 'color: {{VALUE}} !important;',
				],
			]
		);
		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'remove_button_bg',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove'
			]
		);
		
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'remove_button_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove',
				'separator' => 'before',
			]
		);
		
		$this->add_responsive_control(
			'remove_button_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);

		$this->add_responsive_control(
			'remove_button_size',
			[ 
				'label'     => __( 'Padding', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'     => [ 
					'px' => [ 
						'min' => 10,
						'max' => 50,
					],
					'em' => [ 
						'min' => 0.1,
						'max' => 2,
						'step' => 0.1,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'remove_button_icon_size',
			[ 
				'label'     => __( 'Icon Size', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'     => [ 
					'px' => [ 
						'min' => 10,
						'max' => 50,
					],
					'em' => [ 
						'min' => 0.1,
						'max' => 2,
						'step' => 0.1,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->start_controls_tab(
			'remove_button_hover',
			[ 
				'label' => __( 'Hover', 'ultimate-store-kit' ),
			]
		);
		
		$this->add_control(
			'remove_button_color_hover',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove:hover' => 'color: {{VALUE}} !important;',
				],
			]
		);
		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'remove_button_bg_hover',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove:hover'
			]
		);
		
		$this->add_control(
			'remove_button_border_color_hover',
			[ 
				'label'     => __( 'Border Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce-cart-form .shop_table .usk-product-remove .remove:hover' => 'border-color: {{VALUE}};',
				],
				'condition' => [ 
					'remove_button_border_border!' => '',
				]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'product_coupon_style_section',
			[ 
				'label' => __( 'Coupon Style', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'coupon_label_heading',
			[ 
				'label' => esc_html__( 'Coupon Label', 'ultimate-store-kit' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'coupon_label_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'coupon_label_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon label',
			]
		);

		$this->add_control(
			'coupon_field_heading',
			[ 
				'label'     => esc_html__( 'Coupon Field', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before'
			]
		);

		$this->add_control(
			'coupon_field_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon #coupon_code::placeholder' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'coupon_field_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon #coupon_code',
			]
		);

		$this->add_responsive_control(
			'coupon_field_padding',
			[ 
				'label'      => __( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .coupon #coupon_code' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'coupon_field_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon #coupon_code',
			]
		);

		$this->add_responsive_control(
			'coupon_field_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .coupon #coupon_code' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);
		
		$this->add_responsive_control(
			'coupon_field_width',
			[ 
				'label'     => __( 'Width', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'     => [ 
					'px' => [ 
						'min' => 50,
						'max' => 500,
					],
					'%'  => [ 
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon #coupon_code' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'coupon_button_heading',
			[ 
				'label'     => esc_html__( 'Coupon Button', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->start_controls_tabs( 'coupon_button_tabs' );
		$this->start_controls_tab(
			'coupon_button_normal',
			[ 
				'label' => __( 'Normal', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'coupon_button_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon .button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'coupon_button_bg',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon .button'
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'coupon_button_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon .button',
			]
		);

		$this->add_responsive_control(
			'coupon_button_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .coupon .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);
		
		$this->add_responsive_control(
			'coupon_button_padding',
			[ 
				'label'      => __( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .coupon .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		
		$this->add_responsive_control(
			'coupon_button_width',
			[ 
				'label'     => __( 'Width', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'     => [ 
					'px' => [ 
						'min' => 50,
						'max' => 500,
					],
					'%'  => [ 
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon .button' => 'width: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'coupon_button_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon .button',
			]
		);

		$this->end_controls_tab();
		$this->start_controls_tab(
			'coupon_button_hover',
			[ 
				'label' => __( 'Hover', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'coupon_button_color_hover',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon .button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'coupon_button_bg_hover',
				'selector' => '{{WRAPPER}} .usk-page-cart .coupon .button:hover'
			]
		);

		$this->add_control(
			'coupon_button_border_color_hover',
			[ 
				'label'     => __( 'Border Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .coupon .button:hover' => 'border-color: {{VALUE}};',
				],
				'condition' => [ 
					'coupon_button_border_border!' => '',
				]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'update_cart_style_section',
			[ 
				'label' => __( 'Cart Update Button', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'update_cart_tabs' );
		$this->start_controls_tab(
			'update_cart_normal',
			[ 
				'label' => __( 'Normal', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'update_cart_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'update_cart_bg',
				'selector' => '{{WRAPPER}} .usk-page-cart .actions>.button'
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'update_cart_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .actions>.button',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'update_cart_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);
		
		$this->add_responsive_control(
			'update_cart_padding',
			[ 
				'label'      => __( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		
		$this->add_responsive_control(
			'update_cart_margin',
			[ 
				'label'      => __( 'Margin', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		
		$this->add_responsive_control(
			'update_cart_width',
			[ 
				'label'     => __( 'Width', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'     => [ 
					'px' => [ 
						'min' => 50,
						'max' => 500,
					],
					'%'  => [ 
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button' => 'width: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'update_cart_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .actions>.button',
			]
		);

		$this->end_controls_tab();
		$this->start_controls_tab(
			'update_cart_hover',
			[ 
				'label' => __( 'Hover', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'update_cart_color_hover',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'update_cart_bg_hover',
				'selector' => '{{WRAPPER}} .usk-page-cart .actions>.button:hover'
			]
		);

		$this->add_control(
			'update_cart_border_color_hover',
			[ 
				'label'     => __( 'Border Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .actions>.button:hover' => 'border-color: {{VALUE}};',
				],
				'condition' => [ 
					'update_cart_border_border!' => '',
				]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'cart_collaterals_style_section',
			[ 
				'label' => __( 'Cart Collaterals', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'cart_total_heading',
			[ 
				'label' => esc_html__( 'Heading', 'ultimate-store-kit' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'cart_total_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals h2' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'cart_total_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals h2',
			]
		);

		$this->add_control(
			'cart_total_bottom_spacing',
			[ 
				'label'      => esc_html__( 'Bottom Spacing', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '' ],
				'range'      => [ 
					'px' => [ 
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals h2' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'cart_total_table_heading',
			[ 
				'label' => esc_html__( 'Table Body', 'ultimate-store-kit' ),
				'type'  => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'cart_total_table_bg',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals .shop_table th, {{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals .shop_table td',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'cart_total_table_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals .shop_table th, {{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals .shop_table td',
			]
		);

		$this->add_responsive_control(
			'cart_total_table_padding',
			[ 
				'label'      => __( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals .shop_table th, {{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals .shop_table td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'cart_total_table_margin',
			[ 
				'label'      => __( 'Margin', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .cart_totals table' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'cart_total_tabs' );
		$this->start_controls_tab(
			'cart_subtotal_tab',
			[ 
				'label' => __( 'Subtotal', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'cart_sub_total_heading',
			[ 
				'label'     => esc_html__( 'Title', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'cart_sub_total_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .cart-subtotal th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'cart_sub_total_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .cart-subtotal th',
			]
		);

		$this->add_control(
			'cart_sub_total_amount_heading',
			[ 
				'label'     => esc_html__( 'Amount', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'cart_sub_total_amount_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .cart-subtotal .woocommerce-Price-amount.amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'cart_sub_total_amount_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .cart-subtotal .woocommerce-Price-amount.amount',
			]
		);

		$this->end_controls_tab();
		$this->start_controls_tab(
			'cart_total_tab',
			[ 
				'label' => __( 'Total', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'cart_final_total_heading',
			[ 
				'label'     => esc_html__( 'Title', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'cart_final_total_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .order-total th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'cart_final_total_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .order-total th',
			]
		);

		$this->add_control(
			'cart_final_total_amount_heading',
			[ 
				'label'     => esc_html__( 'Amount', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'cart_final_total_amount_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .cart-collaterals .order-total .woocommerce-Price-amount.amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'cart_final_total_amount_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .cart-collaterals .order-total .woocommerce-Price-amount.amount',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'checkout_button_style_section',
			[ 
				'label' => __( 'Checkout Button', 'ultimate-store-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'checkout_button_tabs' );
		$this->start_controls_tab(
			'checkout_button_normal',
			[ 
				'label' => __( 'Normal', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'checkout_button_color',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'checkout_button_bg',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a'
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 
				'name'     => 'checkout_button_border',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'checkout_button_border_radius',
			[ 
				'label'      => __( 'Border Radius', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);
		
		$this->add_responsive_control(
			'checkout_button_padding',
			[ 
				'label'      => __( 'Padding', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'checkout_button_margin',
			[ 
				'label'      => __( 'Margin', 'ultimate-store-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 
				'name'     => 'checkout_button_typo',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'checkout_button_hover',
			[ 
				'label' => __( 'Hover', 'ultimate-store-kit' ),
			]
		);

		$this->add_control(
			'checkout_button_color_hover',
			[ 
				'label'     => __( 'Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 
				'name'     => 'checkout_button_bg_hover',
				'selector' => '{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a:hover'
			]
		);

		$this->add_control(
			'checkout_button_border_color_hover',
			[ 
				'label'     => __( 'Border Color', 'ultimate-store-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ 
					'{{WRAPPER}} .usk-page-cart .woocommerce .wc-proceed-to-checkout a:hover' => 'border-color: {{VALUE}};',
				],
				'condition' => [ 
					'checkout_button_border_border!' => '',
				]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
	}


	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( is_null( WC()->cart ) ) {
			wc_load_cart();
		}

		$cart = WC()->cart;

		if ( ! $cart ) {
			return;
		}

		$items         = $cart->get_cart();
		$column_count  = $this->count_visible_columns( $settings );
		$show_image    = $this->is_column_visible( $settings, 'show_image' );
		$show_title    = $this->is_column_visible( $settings, 'show_title' );
		$show_price    = $this->is_column_visible( $settings, 'show_price' );
		$show_quantity = $this->is_column_visible( $settings, 'show_quantity' );
		$show_subtotal = $this->is_column_visible( $settings, 'show_subtotal' );

		// All of this is WooCommerce output for the visitor's own cart, which holds
		// text they typed: item data from add-on fields, notices that repeat a
		// coupon code, the shipping destination and calculator. This output runs
		// through do_shortcode() with the_content: its square brackets become
		// entities, outside <script> and <style>.
		ob_start();
		?>

		<div class="usk-page-cart">
			<div class="woocommerce">
				<div class="woocommerce-notices-wrapper">
					<?php woocommerce_output_all_notices(); ?>
				</div>
				<?php if ( $cart->is_empty() ) : ?>
					<?php wc_get_template( 'cart/cart-empty.php' ); ?>
				<?php else : ?>
				<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
					<table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Close', 'ultimate-store-kit' ); ?></th>

								<?php if ( $show_image ) : ?>
									<th><?php esc_html_e( 'Image', 'ultimate-store-kit' ); ?></th>
								<?php endif; ?>

								<?php if ( $show_title ) : ?>
									<th><?php esc_html_e( 'Product Title', 'ultimate-store-kit' ); ?></th>
								<?php endif; ?>

								<?php if ( $show_price ) : ?>
									<th><?php esc_html_e( 'Price', 'ultimate-store-kit' ); ?></th>
								<?php endif; ?>

								<?php if ( $show_quantity ) : ?>
									<th><?php esc_html_e( 'Quantity', 'ultimate-store-kit' ); ?></th>
								<?php endif; ?>

								<?php if ( $show_subtotal ) : ?>
									<th><?php esc_html_e( 'Subtotal', 'ultimate-store-kit' ); ?></th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ( $items as $item => $values ) {
								$_product = apply_filters( 'woocommerce_cart_item_product', $values['data'], $values, $item );

								if ( ! $_product || ! $_product->exists() || $values['quantity'] <= 0 ) {
									continue;
								}

								$product_sku       = $_product->get_sku();
								$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $values ) : '', $values, $item );
								?>

								<tr>
									<td class="usk-product-remove"
										data-title="<?php esc_html_e( 'Remove', 'ultimate-store-kit' ); ?>">
										<a href="<?php echo esc_url( wc_get_cart_remove_url( $item ) ); ?>" class="remove"
											aria-label="<?php esc_attr_e( 'Remove this item', 'ultimate-store-kit' ); ?>"
											data-product_id="<?php echo esc_attr( $values['product_id'] ); ?>"
											data-product_sku="<?php echo esc_attr( $product_sku ); ?>">
											<i class="usk-icon-close"></i>
										</a>
									</td>
									<?php if ( $show_image ) : ?>
										<td class="usk-product-image"
											data-title="<?php esc_html_e( 'Image', 'ultimate-store-kit' ); ?>">
											<?php
											$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $values, $item );

											if ( ! $product_permalink ) {
												echo wp_kses_post( $thumbnail ); // PHPCS: XSS ok.
											} else {
												printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), wp_kses_post( $thumbnail ) ); // PHPCS: XSS ok.
											}
											?>
										</td>
									<?php endif; ?>

									<?php if ( $show_title ) : ?>
										<td class="usk-product-title"
											data-title="<?php esc_html_e( 'Product Title', 'ultimate-store-kit' ); ?>">
											<?php
											if ( ! $product_permalink ) {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $values, $item ) . '&nbsp;' );
											} else {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $values, $item ) );
											}

											do_action( 'woocommerce_after_cart_item_name', $values, $item );

											// Meta data.
											echo wp_kses_post( wc_get_formatted_cart_item_data( $values ) ); // PHPCS: XSS ok.
							
											// Backorder notification.
											if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $values['quantity'] ) ) {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'ultimate-store-kit' ) . '</p>', $_product ) );
											}
											?>
										</td>
									<?php endif; ?>

									<?php if ( $show_price ) : ?>
										<td class="usk-product-price" data-title="<?php esc_attr_e( 'Price', 'ultimate-store-kit' ); ?>">
											<?php
											echo wp_kses_post( apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $values, $item ) ); // PHPCS: XSS ok.
											?>
										</td>
									<?php endif; ?>

									<?php if ( $show_quantity ) : ?>
										<td class="usk-product-quantity"
											data-title="<?php esc_html_e( 'Quantity', 'ultimate-store-kit' ); ?>">
											<?php

											if ( $_product->is_sold_individually() ) {
												$product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $item );
											} else {
												$product_quantity = woocommerce_quantity_input(
													array(
														'input_name'   => "cart[{$item}][qty]",
														'input_value'  => $values['quantity'],
														'max_value'    => $_product->get_max_purchase_quantity(),
														'min_value'    => '0',
														'product_name' => $_product->get_name(),
													),
													$_product,
													false
												);
											}

											echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $item, $values ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Returns the quantity input markup; WooCommerce core echoes this same filter unescaped.
							
											?>
										</td>
									<?php endif; ?>

									<?php if ( $show_subtotal ) : ?>
										<td class="usk-product-subtotal"
											data-title="<?php esc_html_e( 'Subtotal', 'ultimate-store-kit' ); ?>">
											<?php
											echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $values['quantity'] ), $values, $item ) ); // PHPCS: XSS ok.
											?>
										</td>
									<?php endif; ?>

								</tr>

								<?php
							}

							?>
							<tr>
								<td colspan="<?php echo esc_attr( (string) $column_count ); ?>" class="actions">
									<?php if ( wc_coupons_enabled() ) { ?>
										<div class="coupon">
											<label for="coupon_code"><?php esc_html_e( 'Coupon:', 'ultimate-store-kit' ); ?></label>
											<input type="text" name="coupon_code" class="input-text" id="coupon_code" value=""
												placeholder="<?php esc_attr_e( 'Coupon code', 'ultimate-store-kit' ); ?>" />
											<button type="submit" class="button" name="apply_coupon"
												value="<?php esc_attr_e( 'Apply coupon', 'ultimate-store-kit' ); ?>"><?php esc_attr_e( 'Apply coupon', 'ultimate-store-kit' ); ?></button>
											<?php do_action( 'woocommerce_cart_coupon' ); ?>
										</div>
									<?php } ?>

									<button type="submit" class="button" name="update_cart"
										value="<?php esc_attr_e( 'Update cart', 'ultimate-store-kit' ); ?>"><?php esc_html_e( 'Update cart', 'ultimate-store-kit' ); ?>

									</button>

									<?php do_action( 'woocommerce_cart_actions' ); ?>

									<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
								</td>
							</tr>
						</tbody>
					</table>

				</form>

				<div class="cart-collaterals">
					<?php
					/**
					 * Cart collaterals hook.
					 *
					 * @hooked woocommerce_cross_sell_display
					 * @hooked woocommerce_cart_totals - 10
					 */
					do_action( 'woocommerce_cart_collaterals' );
					?>
				</div>
				<?php endif; ?>

			</div>
		</div>

	<?php
		echo ultimate_store_kit_escape_shortcode_brackets_in_html( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce template and hook output, brackets turned into entities.
	}
}
