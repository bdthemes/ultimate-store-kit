<?php

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- BDTUSK_ / ultimate_store_kit_ / ultimate-store-kit- are this plugin's established public prefixes.

use UltimateStoreKit\Ultimate_Store_Kit_Loader;
use Elementor\Plugin;

/**
 * You can easily add white label branding for for extended license or multi site license.
 * Don't try for regular license otherwise your license will be invalid.
 * return white label
 */

if (! defined('BDTUSK')) {
	define('BDTUSK', '');
}

//Add prefix for all widgets <span class="usk-widget-badge"></span>
if (! defined('BDTUSK_CP')) {
	define('BDTUSK_CP', '<span class="usk-widget-badge"></span>');
}

//Add prefix for all widgets <span class="usk-widget-badge"></span>
if (! defined('BDTUSK_NC')) {
	define('BDTUSK_NC', '<span class="usk-new-control"></span>');
}

// if you have any custom style
if (! defined('BDTUSK_SLUG')) {
	define('BDTUSK_SLUG', 'ultimate-store-kit');
}

// set your own alias
if (! defined('BDTUSK_VER')) {
	define('BDTUSK_VER', 'Ultimate Store Kit');
}

// Set your own name for plugin

if (! defined('BDTUSK_NAME')) {
	define('BDTUSK_NAME', 'Ultimate Store Kit');
}

if (ultimate_store_kit_is_pro_activated()) {
	if (! defined('BDTUSK_PC')) {
		define('BDTUSK_PC', '');
	} // pro control badge
	define('BDTUSK_IS_PC', '');
} else {
	if (! defined('BDTUSK_PC')) {
		define('BDTUSK_PC', '<span class="usk-pro-control"></span>');
	} // pro control badge
	define('BDTUSK_IS_PC', 'usk-disabled-control');
}

/**
 * Show any alert by this function
 *
 * @param mixed $message [description]
 * @param class prefix  $type    [description]
 * @param boolean $close [description]
 *
 * @return helper [description]
 */


/**
 * Quote a (translated) string for use as a CSS `content` value.
 *
 * Labels that CSS draws through `::before` / `::after` must come from PHP so
 * they can be translated. Every ASCII character other than letters, digits,
 * space and plain punctuation is written as a CSS hex escape, so quotes,
 * backslashes, line breaks and `<` cannot end the string or the <style> tag.
 *
 * @param string $text Plain text.
 * @return string Double-quoted CSS string, e.g. "NEW".
 */
function ultimate_store_kit_css_string($text) {
	$text = wp_check_invalid_utf8((string) $text, true);

	$escaped = preg_replace_callback(
		'/[^\x{80}-\x{10FFFF}A-Za-z0-9 .,:;!?()_\-]/u',
		function ($match) {
			return sprintf('\\%X ', ord($match[0]));
		},
		$text
	);

	return '"' . (null === $escaped ? '' : $escaped) . '"';
}

function ultimate_store_kit_is_edit() {
	return Plugin::$instance->editor->is_edit_mode();
}

function ultimate_store_kit_is_preview() {
	return Plugin::$instance->preview->is_preview_mode();
}

function ultimate_store_kit_alert($message, $type = 'warning', $close = true) {
?>
	<div class="usk-alert-<?php echo esc_attr('$type'); ?>" usk-alert>
		<?php if ($close) : ?>
			<a class="usk-alert-close" usk-close></a>
		<?php endif; ?>
		<?php echo wp_kses_post($message); ?>
	</div>
	<?php
}

function ultimate_store_kit_get_alert($message, $type = 'warning', $close = true) {

	$output = '<div class="usk-alert-' . $type . '" usk-alert>';
	if ($close) :
		$output .= '<a class="usk-alert-close" usk-close></a>';
	endif;
	$output .= wp_kses_post($message);
	$output .= '</div>';

	return $output;
}

/**
 * all array css classes will output as proper space
 *
 * @param array $classes shortcode css class as array
 *
 * @return proper string
 */

function ultimate_store_kit_get_post_types($args = []) {

	$post_type_args = [
		'show_in_nav_menus' => true,
	];

	if (! empty($args['post_type'])) {
		$post_type_args['name'] = $args['post_type'];
	}

	$_post_types = get_post_types($post_type_args, 'objects');

	$post_types = ['0' => esc_html__('Select Type', 'ultimate-store-kit')];

	foreach ($_post_types as $post_type => $object) {
		$post_types[$post_type] = $object->label;
	}

	return $post_types;
}

/**
 * Add REST API support to an already registered post type.
 */

// function bdt_custom_post_type_rest_support() {

//     global $wp_post_types;

//     $post_types = ultimate_store_kit_get_post_types();

//     foreach( $post_types as $post_type ) {

//         $post_type_name = $post_type;

//         if( isset( $wp_post_types[ $post_type_name ] ) ) {

//             $wp_post_types[$post_type_name]->show_in_rest = true;

//             $wp_post_types[$post_type_name]->rest_base = $post_type_name;

//             $wp_post_types[$post_type_name]->rest_controller_class = 'WP_REST_Posts_Controller';

//         }

//     }

// }

// add_action( 'init', 'bdt_custom_post_type_rest_support', 25 );

function ultimate_store_kit_allow_tags($tag = null) {
	$tag_allowed = wp_kses_allowed_html('post');

	$tag_allowed['input']  = [
		'class'   => [],
		'id'      => [],
		'name'    => [],
		'value'   => [],
		'checked' => [],
		'type'    => [],
	];
	$tag_allowed['select'] = [
		'class'    => [],
		'id'       => [],
		'name'     => [],
		'value'    => [],
		'multiple' => [],
		'type'     => [],
	];
	$tag_allowed['option'] = [
		'value'    => [],
		'selected' => [],
	];

	$tag_allowed['title'] = [
		'a'      => [
			'href'  => [],
			'title' => [],
			'class' => [],
		],
		'br'     => [],
		'em'     => [],
		'strong' => [],
		'hr'     => [],
	];

	$tag_allowed['text'] = [
		'a'      => [
			'href'  => [],
			'title' => [],
			'class' => [],
		],
		'br'     => [],
		'em'     => [],
		'strong' => [],
		'hr'     => [],
		'i'      => [
			'class' => [],
		],
		'span'   => [
			'class' => [],
		],
	];

	$tag_allowed['svg'] = [
		'svg'     => [
			'version'     => [],
			'xmlns'       => [],
			'viewbox'     => [],
			'xml:space'   => [],
			'xmlns:xlink' => [],
			'x'           => [],
			'y'           => [],
			'style'       => [],
		],
		'g'       => [],
		'path'    => [
			'class' => [],
			'd'     => [],
		],
		'ellipse' => [
			'class' => [],
			'cx'    => [],
			'cy'    => [],
			'rx'    => [],
			'ry'    => [],
		],
		'circle'  => [
			'class' => [],
			'cx'    => [],
			'cy'    => [],
			'r'     => [],
		],
		'rect'    => [
			'x'         => [],
			'y'         => [],
			'transform' => [],
			'height'    => [],
			'width'     => [],
			'class'     => [],
		],
		'line'    => [
			'class' => [],
			'x1'    => [],
			'x2'    => [],
			'y1'    => [],
			'y2'    => [],
		],
		'style'   => [],

	];

	if ($tag == null) {
		return $tag_allowed;
	} elseif (is_array($tag)) {
		$new_tag_allow = [];

		foreach ($tag as $_tag) {
			$new_tag_allow[$_tag] = $tag_allowed[$_tag];
		}

		return $new_tag_allow;
	} else {
		return isset($tag_allowed[$tag]) ? $tag_allowed[$tag] : [];
	}
}

/**
 * Build a pagination link for widget grids or standard WordPress queries.
 *
 * @param int    $page        Page number.
 * @param string $query_arg   Optional custom query arg (e.g. product-page).
 * @param string $current_url Base URL when using a custom query arg.
 * @return string
 */
function ultimate_store_kit_get_pagination_link($page, $query_arg = '', $current_url = '') {
	$page = absint($page);

	if (! empty($query_arg)) {
		if ($page <= 1) {
			return remove_query_arg($query_arg, $current_url);
		}

		return add_query_arg($query_arg, $page, $current_url);
	}

	return get_pagenum_link($page);
}

/**
 * Whether pagination should use the product-page query arg.
 *
 * WooCommerce product grids read the page from ?product-page= so widget
 * pagination does not conflict with WordPress paged/page on embedded pages.
 *
 * @param WP_Query|object $wp_query Query object.
 * @return bool
 */
function ultimate_store_kit_pagination_uses_product_page($wp_query) {
	if (! $wp_query instanceof \WP_Query) {
		return false;
	}

	$post_type = $wp_query->get('post_type');

	if (empty($post_type) && isset($wp_query->query_vars['post_type'])) {
		$post_type = $wp_query->query_vars['post_type'];
	}

	if (is_array($post_type)) {
		return in_array('product', $post_type, true);
	}

	return 'product' === $post_type;
}

/**
 * Post pagination.
 *
 * Auto-detects WooCommerce product grids and uses the product-page query arg.
 * EDD grids, product reviews, and other queries use standard WordPress pagination.
 *
 * @param WP_Query|object $wp_query Query object with max_num_pages.
 * @param array           $args     Optional. 'query_arg' => 'product-page' to force custom arg mode.
 */
function ultimate_store_kit_post_pagination($wp_query, $args = []) {
	$args = wp_parse_args($args, [
		'query_arg' => '',
	]);

	if ($wp_query->max_num_pages <= 1) {
		return;
	}

	$query_arg = sanitize_key($args['query_arg']);

	if ('' === $query_arg && ultimate_store_kit_pagination_uses_product_page($wp_query)) {
		$query_arg = 'product-page';
	}

	$use_custom_arg = ! empty($query_arg);

	if ($use_custom_arg) {
		$page = max(1, absint(get_query_var('paged')), absint(get_query_var('page')));
		$custom_page = filter_input(INPUT_GET, $query_arg, FILTER_VALIDATE_INT);

		if ($custom_page && $custom_page >= 1) {
			$page = absint($custom_page);
		}

		$paged = absint($page);
	} elseif (is_front_page()) {
		$paged = absint(get_query_var('page')) ?: 1;
	} else {
		$paged = absint(get_query_var('paged')) ?: 1;
	}

	$max   = absint($wp_query->max_num_pages);
	$links = [];

	if ($paged >= 1) {
		$links[] = $paged;
	}

	if ($paged >= 3) {
		$links[] = $paged - 1;
		$links[] = $paged - 2;
	}

	if (($paged + 2) <= $max) {
		$links[] = $paged + 2;
		$links[] = $paged + 1;
	}

	$current_url = '';

	if ($use_custom_arg) {
		$current_url = remove_query_arg(['paged', 'page', $query_arg]);

		if (is_post_type_archive() || is_tax()) {
			$current_url = remove_query_arg(
				['paged', 'page', $query_arg],
				get_pagenum_link(1, false)
			);
		}
	}

	echo '<ul class="usk-pagination" aria-label="' . esc_attr__('Pagination', 'ultimate-store-kit') . '">' . "\n";

	if ($paged > 1) {
		printf(
			'<li class="usk-pagination-previous">
				<a href="%s" aria-label="%s">
					<span class="usk-icon-arrow-left-5" aria-hidden="true"></span>
				</a>
			</li>' . "\n",
			esc_url(ultimate_store_kit_escape_url_shortcode_brackets(ultimate_store_kit_get_pagination_link($paged - 1, $query_arg, $current_url))),
			esc_attr__('Previous Page', 'ultimate-store-kit')
		);
	}

	if (! in_array(1, $links, true)) {
		$class = (1 === $paged) ? 'usk-active' : '';

		printf(
			'<li class="%s"><a href="%s" target="_self">%s</a></li>' . "\n",
			esc_attr($class),
			esc_url(ultimate_store_kit_escape_url_shortcode_brackets(ultimate_store_kit_get_pagination_link(1, $query_arg, $current_url))),
			esc_html('1')
		);

		if (! in_array(2, $links, true)) {
			echo '<li class="usk-pagination-dot-dot"><span>...</span></li>' . "\n";
		}
	}

	sort($links);

	foreach ($links as $link) {
		$class = ($paged === (int) $link) ? 'usk-active' : '';

		printf(
			'<li class="%s"><a href="%s" target="_self">%s</a></li>' . "\n",
			esc_attr($class),
			esc_url(ultimate_store_kit_escape_url_shortcode_brackets(ultimate_store_kit_get_pagination_link($link, $query_arg, $current_url))),
			esc_html($link)
		);
	}

	if (! in_array($max, $links, true)) {
		if (! in_array($max - 1, $links, true)) {
			echo '<li class="usk-pagination-dot-dot"><span>...</span></li>' . "\n";
		}

		$class = ($paged === $max) ? 'usk-active' : '';

		printf(
			'<li class="%s"><a href="%s" target="_self">%s</a></li>' . "\n",
			esc_attr($class),
			esc_url(ultimate_store_kit_escape_url_shortcode_brackets(ultimate_store_kit_get_pagination_link($max, $query_arg, $current_url))),
			esc_html($max)
		);
	}

	if ($paged < $max) {
		printf(
			'<li class="usk-pagination-next">
				<a href="%s" aria-label="%s">
					<span class="usk-icon-arrow-right-5" aria-hidden="true"></span>
				</a>
			</li>' . "\n",
			esc_url(ultimate_store_kit_escape_url_shortcode_brackets(ultimate_store_kit_get_pagination_link($paged + 1, $query_arg, $current_url))),
			esc_attr__('Next Page', 'ultimate-store-kit')
		);
	}

	echo '</ul>' . "\n";
}

function ultimate_store_kit_template_edit_link($template_id) {

	if (Ultimate_Store_Kit_Loader::elementor()->editor->is_edit_mode()) {

		$final_url = add_query_arg(['elementor' => ''], get_permalink($template_id));

		$output = sprintf('<a class="usk-elementor-template-edit-link" href="%s" title="%s" target="_blank"><i class="usk-icon-edit"></i></a>', esc_url($final_url), esc_html__('Edit Template', 'ultimate-store-kit'));

		return $output;
	}
}

function ultimate_store_kit_iso_time($time) {
	$current_offset  = (float) get_option('gmt_offset');
	$timezone_string = get_option('timezone_string');

	// Create a UTC+- zone if no timezone string exists.

	//if ( empty( $timezone_string ) ) {
	if (0 === $current_offset) {
		$timezone_string = '+00:00';
	} elseif ($current_offset < 0) {
		$timezone_string = $current_offset . ':00';
	} else {
		$timezone_string = '+0' . $current_offset . ':00';
	}

	//}

	$sub_time   = [];
	$sub_time   = explode(" ", $time);
	$final_time = $sub_time[0] . 'T' . $sub_time[1] . ':00' . $timezone_string;

	return $final_time;
}

/**
 * @param $currency
 * @param int $precision
 *
 * @return false|string
 */
function ultimate_store_kit_currency_format($currency, $precision = 1) {

	if ($currency > 0) {

		if ($currency < 900) {
			// 0 - 900
			$currency_format = number_format($currency, $precision);
			$suffix          = '';
		} else

			if ($currency < 900000) {
			// 0.9k-850k
			$currency_format = number_format($currency / 1000, $precision);
			$suffix          = 'K';
		} else

				if ($currency < 900000000) {
			// 0.9m-850m
			$currency_format = number_format($currency / 1000000, $precision);
			$suffix          = 'M';
		} else

					if ($currency < 900000000000) {
			// 0.9b-850b
			$currency_format = number_format($currency / 1000000000, $precision);
			$suffix          = 'B';
		} else {
			// 0.9t+
			$currency_format = number_format($currency / 1000000000000, $precision);
			$suffix          = 'T';
		}

		// Remove unecessary zeroes after decimal. "1.0" -> "1"; "1.00" -> "1"

		// Intentionally does not affect partials, eg "1.50" -> "1.50"
		if ($precision > 0) {
			$dotzero         = '.' . str_repeat('0', $precision);
			$currency_format = str_replace($dotzero, '', $currency_format);
		}

		return $currency_format . $suffix;
	}

	return false;
}

/**
 * @return array
 */
function ultimate_store_kit_get_menu() {

	$menus = wp_get_nav_menus();
	$items = [0 => esc_html__('Select Menu', 'ultimate-store-kit')];
	foreach ($menus as $menu) {
		$items[$menu->slug] = $menu->name;
	}

	return $items;
}

/**
 * default get_option() default value check
 *
 * @param string $option settings field name
 * @param string $section the section name this field belongs to
 * @param string $default default text if it's not found
 *
 * @return mixed
 */
function ultimate_store_kit_option($option, $section, $default = '') {

	$options = get_option($section);

	if (isset($options[$option])) {
		return $options[$option];
	}

	return $default;
}

/**
 * @return array of elementor template
 */
function ultimate_store_kit_et_options() {

	$templates = Ultimate_Store_Kit_Loader::elementor()->templates_manager->get_source('local')->get_items();
	$types     = [];

	if (empty($templates)) {
		$template_options = ['0' => __('Template Not Found!', 'ultimate-store-kit')];
	} else {
		$template_options = ['0' => __('Select Template', 'ultimate-store-kit')];

		foreach ($templates as $template) {
			$template_options[$template['template_id']] = $template['title'] . ' (' . $template['type'] . ')';
			$types[$template['template_id']]            = $template['type'];
		}
	}

	return $template_options;
}

/**
 * @return array of wp default sidebars
 */
function ultimate_store_kit_sidebar_options() {

	global $wp_registered_sidebars;
	$sidebar_options = [];

	if (! $wp_registered_sidebars) {
		$sidebar_options[0] = esc_html__('No sidebars were found', 'ultimate-store-kit');
	} else {
		$sidebar_options[0] = esc_html__('Select Sidebar', 'ultimate-store-kit');

		foreach ($wp_registered_sidebars as $sidebar_id => $sidebar) {
			$sidebar_options[$sidebar_id] = $sidebar['name'];
		}
	}

	return $sidebar_options;
}

/**
 * @param string category name
 *
 * @return array of category
 */
function ultimate_store_kit_get_category($taxonomy = 'product_cat') {

	$post_options = [];

	$post_categories = get_terms([
		'taxonomy'   => $taxonomy,
		'hide_empty' => false,
	]);

	if (is_wp_error($post_categories)) {
		return $post_options;
	}

	if (false !== $post_categories and is_array($post_categories)) {
		foreach ($post_categories as $category) {
			// Ensure $category is an object, not an array
			if (is_object($category) && isset($category->term_id, $category->name)) {
				$post_options[$category->term_id] = $category->name;
			}
		}
	}

	return $post_options;
}

/**
 * @param string parent category name
 * @return array of parent category
 */
function ultimate_store_kit_get_only_parent_cats($taxonomy = 'category') {

	$parent_categories = ['none' => __('None', 'ultimate-store-kit')];
	$args              = ['taxonomy' => $taxonomy, 'parent' => 0];
	$parent_cats       = get_terms($args);

	foreach ($parent_cats as $parent_cat) {
		// Ensure $parent_cat is an object, not an array
		if (is_object($parent_cat) && isset($parent_cat->term_id, $parent_cat->name)) {
			$parent_categories[$parent_cat->term_id] = ucfirst($parent_cat->name);
		}
	}

	return $parent_categories;
}

/**
 * @param array all ajax posted array there
 *
 * @return array return all setting as array
 */
function ultimate_store_kit_ajax_settings($settings) {

	$required_settings = [
		'show_date'      => true,
		'show_comment'   => true,
		'show_link'      => true,
		'show_meta'      => true,
		'show_title'     => true,
		'show_excerpt'   => true,
		'show_lightbox'  => true,
		'show_thumbnail' => true,
		'show_category'  => false,
		'show_tags'      => false,
	];

	foreach ($settings as $key => $value) {
		if (in_array($key, $required_settings)) {
			$required_settings[$key] = $value;
		}
	}

	return $required_settings;
}

/**
 * @return array of all transition names
 */
function ultimate_store_kit_transition_options() {

	$transition_options = [
		''                    => esc_html__('None', 'ultimate-store-kit'),
		'fade'                => esc_html__('Fade', 'ultimate-store-kit'),
		'scale-up'            => esc_html__('Scale Up', 'ultimate-store-kit'),
		'scale-down'          => esc_html__('Scale Down', 'ultimate-store-kit'),
		'slide-top'           => esc_html__('Slide Top', 'ultimate-store-kit'),
		'slide-bottom'        => esc_html__('Slide Bottom', 'ultimate-store-kit'),
		'slide-left'          => esc_html__('Slide Left', 'ultimate-store-kit'),
		'slide-right'         => esc_html__('Slide Right', 'ultimate-store-kit'),
		'slide-top-small'     => esc_html__('Slide Top Small', 'ultimate-store-kit'),
		'slide-bottom-small'  => esc_html__('Slide Bottom Small', 'ultimate-store-kit'),
		'slide-left-small'    => esc_html__('Slide Left Small', 'ultimate-store-kit'),
		'slide-right-small'   => esc_html__('Slide Right Small', 'ultimate-store-kit'),
		'slide-top-medium'    => esc_html__('Slide Top Medium', 'ultimate-store-kit'),
		'slide-bottom-medium' => esc_html__('Slide Bottom Medium', 'ultimate-store-kit'),
		'slide-left-medium'   => esc_html__('Slide Left Medium', 'ultimate-store-kit'),
		'slide-right-medium'  => esc_html__('Slide Right Medium', 'ultimate-store-kit'),
	];

	return $transition_options;
}

// BDT Blend Type
function ultimate_store_kit_blend_options() {
	$blend_options = [
		'multiply'    => esc_html__('Multiply', 'ultimate-store-kit'),
		'screen'      => esc_html__('Screen', 'ultimate-store-kit'),
		'overlay'     => esc_html__('Overlay', 'ultimate-store-kit'),
		'darken'      => esc_html__('Darken', 'ultimate-store-kit'),
		'lighten'     => esc_html__('Lighten', 'ultimate-store-kit'),
		'color-dodge' => esc_html__('Color-Dodge', 'ultimate-store-kit'),
		'color-burn'  => esc_html__('Color-Burn', 'ultimate-store-kit'),
		'hard-light'  => esc_html__('Hard-Light', 'ultimate-store-kit'),
		'soft-light'  => esc_html__('Soft-Light', 'ultimate-store-kit'),
		'difference'  => esc_html__('Difference', 'ultimate-store-kit'),
		'exclusion'   => esc_html__('Exclusion', 'ultimate-store-kit'),
		'hue'         => esc_html__('Hue', 'ultimate-store-kit'),
		'saturation'  => esc_html__('Saturation', 'ultimate-store-kit'),
		'color'       => esc_html__('Color', 'ultimate-store-kit'),
		'luminosity'  => esc_html__('Luminosity', 'ultimate-store-kit'),
	];

	return $blend_options;
}

// BDT Position
function ultimate_store_kit_position() {
	$position_options = [
		''              => esc_html__('Default', 'ultimate-store-kit'),
		'top-left'      => esc_html__('Top Left', 'ultimate-store-kit'),
		'top-center'    => esc_html__('Top Center', 'ultimate-store-kit'),
		'top-right'     => esc_html__('Top Right', 'ultimate-store-kit'),
		'center'        => esc_html__('Center', 'ultimate-store-kit'),
		'center-left'   => esc_html__('Center Left', 'ultimate-store-kit'),
		'center-right'  => esc_html__('Center Right', 'ultimate-store-kit'),
		'bottom-left'   => esc_html__('Bottom Left', 'ultimate-store-kit'),
		'bottom-center' => esc_html__('Bottom Center', 'ultimate-store-kit'),
		'bottom-right'  => esc_html__('Bottom Right', 'ultimate-store-kit'),
	];

	return $position_options;
}

// BDT Thumbnavs Position
function ultimate_store_kit_thumbnavs_position() {
	$position_options = [
		'top-left'      => esc_html__('Top Left', 'ultimate-store-kit'),
		'top-center'    => esc_html__('Top Center', 'ultimate-store-kit'),
		'top-right'     => esc_html__('Top Right', 'ultimate-store-kit'),
		'center-left'   => esc_html__('Center Left', 'ultimate-store-kit'),
		'center-right'  => esc_html__('Center Right', 'ultimate-store-kit'),
		'bottom-left'   => esc_html__('Bottom Left', 'ultimate-store-kit'),
		'bottom-center' => esc_html__('Bottom Center', 'ultimate-store-kit'),
		'bottom-right'  => esc_html__('Bottom Right', 'ultimate-store-kit'),
	];

	return $position_options;
}

function ultimate_store_kit_navigation_position() {
	$position_options = [
		'top-left'      => esc_html__('Top Left', 'ultimate-store-kit'),
		'top-center'    => esc_html__('Top Center', 'ultimate-store-kit'),
		'top-right'     => esc_html__('Top Right', 'ultimate-store-kit'),
		'center'        => esc_html__('Center', 'ultimate-store-kit'),
		'bottom-left'   => esc_html__('Bottom Left', 'ultimate-store-kit'),
		'bottom-center' => esc_html__('Bottom Center', 'ultimate-store-kit'),
		'bottom-right'  => esc_html__('Bottom Right', 'ultimate-store-kit'),
	];

	return $position_options;
}

function ultimate_store_kit_pagination_position() {
	$position_options = [
		'top-left'      => esc_html__('Top Left', 'ultimate-store-kit'),
		'top-center'    => esc_html__('Top Center', 'ultimate-store-kit'),
		'top-right'     => esc_html__('Top Right', 'ultimate-store-kit'),
		'bottom-left'   => esc_html__('Bottom Left', 'ultimate-store-kit'),
		'bottom-center' => esc_html__('Bottom Center', 'ultimate-store-kit'),
		'bottom-right'  => esc_html__('Bottom Right', 'ultimate-store-kit'),
	];

	return $position_options;
}

// BDT Drop Position
function ultimate_store_kit_drop_position() {
	$drop_position_options = [
		'bottom-left'    => esc_html__('Bottom Left', 'ultimate-store-kit'),
		'bottom-center'  => esc_html__('Bottom Center', 'ultimate-store-kit'),
		'bottom-right'   => esc_html__('Bottom Right', 'ultimate-store-kit'),
		'bottom-justify' => esc_html__('Bottom Justify', 'ultimate-store-kit'),
		'top-left'       => esc_html__('Top Left', 'ultimate-store-kit'),
		'top-center'     => esc_html__('Top Center', 'ultimate-store-kit'),
		'top-right'      => esc_html__('Top Right', 'ultimate-store-kit'),
		'top-justify'    => esc_html__('Top Justify', 'ultimate-store-kit'),
		'left-top'       => esc_html__('Left Top', 'ultimate-store-kit'),
		'left-center'    => esc_html__('Left Center', 'ultimate-store-kit'),
		'left-bottom'    => esc_html__('Left Bottom', 'ultimate-store-kit'),
		'right-top'      => esc_html__('Right Top', 'ultimate-store-kit'),
		'right-center'   => esc_html__('Right Center', 'ultimate-store-kit'),
		'right-bottom'   => esc_html__('Right Bottom', 'ultimate-store-kit'),
	];

	return $drop_position_options;
}

// Button Size
function ultimate_store_kit_button_sizes() {
	$button_sizes = [
		'xs' => esc_html__('Extra Small', 'ultimate-store-kit'),
		'sm' => esc_html__('Small', 'ultimate-store-kit'),
		'md' => esc_html__('Medium', 'ultimate-store-kit'),
		'lg' => esc_html__('Large', 'ultimate-store-kit'),
		'xl' => esc_html__('Extra Large', 'ultimate-store-kit'),
	];

	return $button_sizes;
}

// Button Size
function ultimate_store_kit_heading_size() {
	$heading_sizes = [
		'h1' => 'H1',
		'h2' => 'H2',
		'h3' => 'H3',
		'h4' => 'H4',
		'h5' => 'H5',
		'h6' => 'H6',
	];

	return $heading_sizes;
}

// Title Tags
function ultimate_store_kit_title_tags() {
	$title_tags = [
		'h1'   => 'H1',
		'h2'   => 'H2',
		'h3'   => 'H3',
		'h4'   => 'H4',
		'h5'   => 'H5',
		'h6'   => 'H6',
		'div'  => 'div',
		'span' => 'span',
		'p'    => 'p',
	];

	return $title_tags;
}

function ultimate_store_kit_mask_shapes() {
	$path       = BDTUSK_ASSETS_URL . 'images/mask/';
	$shape_name = 'shape';
	$extension  = '.svg';
	$list       = [0 => esc_html__('Select Mask', 'ultimate-store-kit')];

	for ($i = 1; $i <= 20; $i++) {
		$list[$path . $shape_name . '-' . $i . $extension] = ucwords($shape_name . ' ' . $i);
	}

	return $list;
}

/**
 * This is a svg file converter function which return a svg content
 *
 * @param svg file
 *
 * @return svg content
 */
function ultimate_store_kit_svg_icon($icon) {

	// The file is included, so only a bare icon name may select it: no path parts.
	if (! is_string($icon) || '' === $icon || preg_match('/[^a-zA-Z0-9_-]/', $icon)) {
		return false;
	}

	$icon_path = BDTUSK_ASSETS_PATH . "images/svg/{$icon}.svg";

	if (! file_exists($icon_path)) {
		return false;
	}

	ob_start();

	include $icon_path;

	$svg = ob_get_clean();

	return $svg;
}

/**
 * @param array CSV file data
 * @param string $delimiter
 * @param false $header
 *
 * @return string
 */
function ultimate_store_kit_parse_csv($csv, $delimiter = ';', $header = true) {

	if (! is_string($csv)) {
		return '';
	}

	if (! function_exists('str_getcsv')) {
		return $csv;
	}

	$html    = '';
	$rows    = explode(PHP_EOL, $csv);
	$headRow = 1;

	foreach ($rows as $row) {

		if ($headRow == 1 and $header) {
			$html .= '<thead><tr>';
		} else {
			$html .= '<tr>';
		}

		foreach (str_getcsv($row, $delimiter) as $cell) {

			$cell = trim($cell);

			$html .= $header
				? '<th>' . $cell . '</th>'
				: '<td>' . $cell . '</td>';
		}

		if ($headRow == 1 and $header) {
			$html .= '</tr></thead><tbody>';
		} else {
			$html .= '</tr>';
		}

		$headRow++;
		$header = false;
	}

	return '<table>' . $html . '</tbody></table>';
}

function ultimate_store_kit_dashboard_link($suffix = '') {
	return add_query_arg(['page' => 'ultimate-store-kit' . $suffix], admin_url('admin.php'));
}

/**
 * @param int $limit default limit is 25 word
 * @param bool $strip_shortcode if you want to strip shortcode from excert text
 * @param string $trail trail string default is ...
 *
 * @return string return custom limited excerpt text
 */
function ultimate_store_kit_custom_excerpt($limit = 25, $strip_shortcode = false, $trail = '') {

	$output = get_the_content();

	if ($limit) {
		$output = wp_trim_words($output, $limit, $trail);
	}

	if ($strip_shortcode) {
		$output = strip_shortcodes($output);
	}

	return wpautop($output);
}

//wishlist
function ultimate_store_kit_get_wishlist($user_id = 0) {
	$_wishlist_key = '_ultimate_store_kit_wishlist';
	$_wishlist     = [];

	if (isset($_COOKIE[$_wishlist_key])) {
		// The cookie is visitor-controlled, so it is sanitized before decoding and
		// every decoded entry is forced to a product id — nothing else is kept.
		$cookie_data  = sanitize_text_field(wp_unslash($_COOKIE[$_wishlist_key]));
		$decoded_data = json_decode($cookie_data, true);

		if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_data)) {
			$_wishlist = array_values(array_filter(array_map('absint', array_filter($decoded_data, 'is_scalar'))));
		}
	}

	return apply_filters('ultimate_store_kit_wishlist', array_unique($_wishlist));
}

function ultimate_store_kit_hide_on_class($selectors) {
	$element_hide_on = '';

	if (! empty($selectors)) {

		foreach ($selectors as $element) {

			if ($element == 'desktop') {
				$element_hide_on .= ' usk-hide-desktop';
			}

			if ($element == 'tablet') {
				$element_hide_on .= ' usk-hide-tablet';
			}

			if ($element == 'mobile') {
				$element_hide_on .= ' usk-hide-mobile';
			}
		}
	}

	return $element_hide_on;
}

function ultimate_store_kit_wc_product_quick_view_content($product_id) {
	// This renders on an unauthenticated endpoint, so the gate is on the product
	// rather than on a nonce: nothing is written, and only a product the visitor
	// could already open on the shop is allowed through. The previous
	// wp_verify_nonce() call here had its arguments reversed and its result
	// discarded, so it checked nothing.
	if (! ultimate_store_kit_is_public_product($product_id)) {
		return;
	}

	global $woocommerce;
	global $post;
	global $wp_query, $wp_the_query;

	$product_id = absint($product_id);

	if ($product_id) {
		$post      = get_post($product_id);
		$next_post = get_next_post();
		$prev_post = get_previous_post();

		// Load exactly the product that passed the check above as the main query.
		// wp() built the query from the request: any public query var in the POST
		// body (attachment_id, page_id ...) replaced "p" after the check, so a
		// visitor could open a password-protected product's short description.
		$wp_the_query = new WP_Query([
			'p'                   => $product_id,
			'post_type'           => 'product',
			'ignore_sticky_posts' => true,
		]);
		$wp_query     = $wp_the_query;
		ob_start();
	?>
		<div class="usk-modal-page">
			<?php
			while (have_posts()) :
				the_post(); ?>
				<div class="usk-modal-product">
					<div id="product-<?php the_ID(); ?>" <?php post_class('product'); ?>>
						<div class="usk-modal-image-wrapper">
							<?php do_action('ultimate_store_kit_quick_florence_grid_view_product_images'); ?>
							<div class="usk-onsale">
								<?php do_action('ultimate_store_kit_wc_product_quick_view_product_sale_flash'); ?>
							</div>
						</div>
						<div class="usk-modal-content-box">
							<a href="<?php echo esc_url(get_permalink()); ?>" class="usk-product-title">
								<?php do_action('ultimate_store_kit_quick_view_product_title'); ?>
							</a>
							<div class="usk-rating">
								<?php do_action('ultimate_store_kit_quick_view_product_single_rating'); ?>
							</div>
							<div class="usk-product-price">
								<?php do_action('ultimate_store_kit_quick_view_product_single_price'); ?>
							</div>
							<div class="usk-product-meta">
								<div class="usk-sku-wrapper">
									<?php do_action('ultimate_store_kit_quick_view_product_single_meta'); ?>
								</div>
							</div>
							<div class="usk-product-desc">
								<?php do_action('ultimate_store_kit_quick_view_product_single_excerpt'); ?>
							</div>

							<div class="usk-quick-action-wrap">
								<?php do_action('ultimate_store_kit_quick_view_product_single_add_to_cart'); ?>
							</div>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>

		<?php
		$content = ob_get_clean();
		echo wp_kses_post($content);
		?>
		<script type="text/javascript">
			jQuery(document).ready(function($) {
				// Load required WooCommerce scripts
				var scripts = [
					'<?php echo esc_url(plugins_url('assets/js/prettyPhoto/jquery.prettyPhoto.init.js', WC_PLUGIN_FILE)); ?>',
					'<?php echo esc_url(plugins_url('assets/js/frontend/add-to-cart-variation.min.js', WC_PLUGIN_FILE)); ?>',
					'<?php echo esc_url(plugins_url('assets/js/frontend/add-to-cart.min.js', WC_PLUGIN_FILE)); ?>',
					'<?php echo esc_url(plugins_url('assets/js/frontend/single-product.min.js', WC_PLUGIN_FILE)); ?>'
				];

				// Load scripts sequentially
				function loadScript(index) {
					if (index >= scripts.length) {
						initializeWooCommerce();
						return;
					}

					$.getScript(scripts[index], function() {
						loadScript(index + 1);
					});
				}

				function initializeWooCommerce() {
					// Initialize WooCommerce add to cart functionality
					var wc_add_to_cart_variation_params = {
						"ajax_url": "<?php echo esc_url(admin_url('admin-ajax.php')); ?>",
						"i18n_view_cart": "<?php echo esc_js(__('View cart', 'ultimate-store-kit')); ?>",
						"cart_url": "<?php echo esc_url(wc_get_cart_url()); ?>",
						"is_cart": "<?php echo is_cart() ? '1' : '0'; ?>",
						"cart_redirect_after_add": "<?php echo get_option('woocommerce_cart_redirect_after_add') ? '1' : '0'; ?>"
					};

					// Initialize variation forms
					$(document.body).trigger('wc_variation_form');

					// Initialize add to cart buttons
					$(document.body).trigger('wc_fragments_refreshed');
					$(document.body).trigger('wc_fragments_loaded');
					$(document.body).trigger('added_to_cart');
				}

				// Start loading scripts
				// loadScript(0);
			});
		</script>
	<?php
		exit();
	}
}

function ultimate_store_kit_quick_view_product_images() {
	global $post, $product; ?>
	<div class="images">
		<?php

		if (has_post_thumbnail()) {
			$attachment_count = count($product->get_gallery_image_ids());
			$gallery          = $attachment_count > 0 ? '[product-gallery]' : '';
			$props            = wc_get_product_attachment_props(get_post_thumbnail_id(), $post);
			$image            = get_the_post_thumbnail($post->ID, apply_filters('single_product_large_thumbnail_size', 'shop_single'), [
				'title' => $props['title'],
				'alt'   => $props['alt'],
			]);
			echo wp_kses_post(apply_filters('woocommerce_single_product_image_html', sprintf('<a href="%s" itemprop="image" class="usk-product woocommerce-main-image zoom" title="%s" data-rel="prettyPhoto' . $gallery . '">%s</a>', $props['url'], $props['caption'], $image), $post->ID));
		} else {
			echo wp_kses_post(apply_filters('woocommerce_single_product_image_html', sprintf('<img src="%s" alt="%s" />', wc_placeholder_img_src(), esc_html__('Placeholder', 'ultimate-store-kit')), $post->ID));
		}

		$attachment_ids = $product->get_gallery_image_ids();

		if ($attachment_ids) :
			$loop    = 0;
			$columns = apply_filters('woocommerce_product_thumbnails_columns', 3);
		?>
			<div class="thumbnails columns-<?php echo esc_attr($columns); ?>">
				<?php

				foreach ($attachment_ids as $attachment_id) {
					$classes = ['thumbnail'];

					if ($loop === 0 || $loop % $columns === 0) {
						$classes[] = 'first';
					}

					if (($loop + 1) % $columns === 0) {
						$classes[] = 'last';
					}

					$image_link = wp_get_attachment_url($attachment_id);

					if (! $image_link) {
						continue;
					}

					$image_title   = esc_attr(get_the_title($attachment_id));
					$image_caption = esc_attr(get_post_field('post_excerpt', $attachment_id));
					$image         = wp_get_attachment_image($attachment_id, apply_filters('single_product_small_thumbnail_size', 'shop_thumbnail'), 0, $attr = [
						'title' => $image_title,
						'alt'   => $image_title,
					]);
					$image_class = esc_attr(implode(' ', $classes));
					echo wp_kses_post(apply_filters('woocommerce_single_product_image_thumbnail_html', sprintf('<a href="%s" class="%s" title="%s" >%s</a>', $image_link, $image_class, $image_caption, $image), $attachment_id, $post->ID, $image_class));
					$loop++;
				}

				?>
			</div>
		<?php endif; ?>
	</div>
<?php
}


/**
 * License Validation
 */
if (! function_exists('ultimate_store_kit_license_validation')) {
	function ultimate_store_kit_license_validation() {

		if (function_exists('ultimate_store_kit_is_pro_activated') && false === ultimate_store_kit_is_pro_activated()) {
			return false;
		}

		$license_key = trim(get_option('ultimate_store_kit_license_key'));

		if (isset($license_key) && ! empty($license_key)) {
			return true;
		} else {
			return false;
		}
		return false;
	}
}




if (! function_exists('ultimate_store_kit_is_public_product')) {
	/**
	 * Whether a product id may be read or acted on by the current request.
	 *
	 * wc_get_product() resolves an id regardless of post status, so any endpoint
	 * reachable by untrusted users must run the id through here before it reads
	 * product data or stores the id against the visitor.
	 *
	 * @param mixed $product_id Raw product id, typically straight off $_POST.
	 * @return bool
	 */
	function ultimate_store_kit_is_public_product($product_id) {
		$product_id = absint($product_id);

		// Fail closed when WooCommerce is absent — helper.php also loads on EDD-only sites.
		if (! $product_id || ! function_exists('wc_get_product')) {
			return false;
		}

		$product = wc_get_product($product_id);

		if (! $product) {
			return false;
		}

		// Private, draft, pending and trashed products stay invisible unless the
		// current user could read the post anyway (shop managers, the editor).
		if ('publish' !== $product->get_status() && ! current_user_can('read_post', $product_id)) {
			return false;
		}

		if (post_password_required($product_id)) {
			return false;
		}

		return true;
	}
}

/**
 * Maximum number of items kept in a wishlist or compare list.
 *
 * Both lists are written from unauthenticated endpoints, so they need an upper
 * bound — a cookie that outgrows ~4KB is silently dropped by the browser, and an
 * unbounded list against a logged-in user means unbounded user meta.
 */
if (! function_exists('ultimate_store_kit_get_list_item_limit')) {
	function ultimate_store_kit_get_list_item_limit() {
		return (int) apply_filters('ultimate_store_kit_list_item_limit', 50);
	}
}

function ultimate_store_kit_get_compare_products($user_id = 0) {
	$_compare_products_key = '_ultimate_store_kit_compare_products';
	$_compare_products     = [];
	if ($user_id != 0) {
		$_compare_products = get_user_meta($user_id, $_compare_products_key, true) ?: [];
	} elseif (isset($_COOKIE[$_compare_products_key])) {
		// Same treatment as the wishlist cookie: sanitize the visitor-supplied value
		// before decoding, then keep nothing but product ids.
		$cookie_value      = sanitize_text_field(wp_unslash($_COOKIE[$_compare_products_key]));
		$_compare_products = json_decode($cookie_value, true);

		// Check if JSON decoding failed
		if (! is_array($_compare_products)) {
			$_compare_products = [];
		} else {
			$_compare_products = array_values(array_filter(array_map('absint', array_filter($_compare_products, 'is_scalar'))));
		}
	}

	return apply_filters('ultimate_store_kit_compare_products', array_unique($_compare_products));
}


//if (!function_exists('ultimate_store_kit_get_compare_product_slug')) {
//    function ultimate_store_kit_compare_product_slug() {
//        return 'compare-products';
//    }
//}

if (! function_exists('ultimate_store_kit_get_compare_page_option')) {
	/**
	 * Read the compare-products page id, migrating it off the old "bdt_"-prefixed
	 * option key the first time it is seen.
	 *
	 * The option is written by Ultimate Store Kit Pro on activation and read by
	 * both plugins, so it is stored user data: a bare rename would detach an
	 * existing site's compare page.
	 *
	 * @return int Page id, or 0 when unset.
	 */
	function ultimate_store_kit_get_compare_page_option() {
		$value = get_option('ultimate_store_kit_compare_products_page_id', null);

		if (null === $value) {
			$legacy = get_option('bdt_usk_compare_products_page_id', null);

			if (null !== $legacy) {
				update_option('ultimate_store_kit_compare_products_page_id', $legacy, true);
				delete_option('bdt_usk_compare_products_page_id');
				$value = $legacy;
			}
		}

		return intval($value);
	}
}

if (! function_exists('ultimate_store_kit_compare_product_page')) {
	function ultimate_store_kit_compare_product_page() {
		if ($postId = ultimate_store_kit_get_compare_page_option()) {
			$post = get_post($postId);
			if ($post && $post->post_status == 'publish') {
				return $post->ID;
			}
		}
	}
}

if (! function_exists('ultimate_store_kit_is_compare_product_page')) {
	function ultimate_store_kit_is_compare_product_page() {
		if ($page = ultimate_store_kit_compare_product_page()) {
			// return is_page( $page->ID );
			return is_page($page);
		}
	}
}


/**
 * Helper function to load variation swatches scripts and styles
 */
function ultimate_store_kit_load_variation_swatches_assets() {
	// Always load the grid variations script for variation support
	wp_register_script('usk-grid-variations', BDTUSK_ASSETS_URL . 'js/modules/grid-variations.js', ['jquery'], BDTUSK_VER, true);
	wp_localize_script('usk-grid-variations', 'usk_vars', array(
		'ajax_url' => admin_url('admin-ajax.php'),
		'nonce' => wp_create_nonce('usk_variations')
	));
}
add_action('wp_enqueue_scripts', 'ultimate_store_kit_load_variation_swatches_assets', 20);


// Start: Add to cart quantity buttons conversion
if (! function_exists('ultimate_store_kit_display_quantity_minus')) {
	function ultimate_store_kit_display_quantity_minus() {
		if (! is_product()) return;
		echo '<button type="button" class="bdt-add-to-cart-qty-minus" ><i class="usk-icon-minus3"></i></button>';
	}
}

if (! function_exists('ultimate_store_kit_display_quantity_plus')) {
	function ultimate_store_kit_display_quantity_plus() {
		if (! is_product()) return;
		echo '<button type="button" class="bdt-add-to-cart-qty-plus" ><i class="usk-icon-plus3"></i></button>';
	}
}

if (! function_exists('ultimate_store_kit_add_cart_quantity_plus_minus')) {
	function ultimate_store_kit_add_cart_quantity_plus_minus() {

		echo '<style>
		input[type="number"]::-webkit-outer-spin-button,
		input[type="number"]::-webkit-inner-spin-button {
			-webkit-appearance: none;
			margin: 0;
		}

		input[type="number"] {
			-moz-appearance: textfield; /* Firefox */
		}
	</style>';

		// wc_enqueue_js() is deprecated since WooCommerce 10.4. This runs while the
		// product is being rendered, after jQuery has usually been printed in the
		// head, so the script goes on a footer handle of its own - the same point
		// wc_enqueue_js() used to print it - wrapped in the same ready handler.
		wp_register_script('usk-quantity-buttons', false, ['jquery'], BDTUSK_VER, true);
		wp_enqueue_script('usk-quantity-buttons');
		wp_add_inline_script('usk-quantity-buttons', "jQuery(function($) {
		$(document).off('click.bdtQtyHandler'); // Remove previous handler
		$(document).on('click.bdtQtyHandler', 'button.bdt-add-to-cart-qty-plus, button.bdt-add-to-cart-qty-minus', function(e) {
			e.preventDefault();
			var qty = $(this).closest('form.cart').find('.qty');
			var val = parseFloat(qty.val()) || 0;
			var max = parseFloat(qty.attr('max')) || Infinity;
			var min = parseFloat(qty.attr('min')) || 0;
			var step = parseFloat(qty.attr( 'step' ));

			if ($(this).is('.bdt-add-to-cart-qty-plus')) {
				qty.val(Math.min(val + step, max)).trigger('change');
			} else {
				qty.val(Math.max(val - step, min)).trigger('change');
			}
		});
	});");
	}
}

if (! function_exists('ultimate_store_kit_setup_quantity_buttons')) {
	function ultimate_store_kit_setup_quantity_buttons() {
		if (function_exists('is_product')) {
			// Element Pack renders its own quantity buttons on these hooks. Remove
			// only those callbacks: the previous remove_all_actions() also stripped
			// WooCommerce core's own handlers on woocommerce_before_single_product
			// (notably woocommerce_output_all_notices), suppressing store notices.
			remove_action('woocommerce_before_quantity_input_field', 'ep_display_quantity_minus');
			remove_action('woocommerce_after_quantity_input_field', 'ep_display_quantity_plus');
			remove_action('woocommerce_before_single_product', 'ep_add_cart_quantity_plus_minus');

			// Add our version
			add_action('woocommerce_before_quantity_input_field', 'ultimate_store_kit_display_quantity_minus');
			add_action('woocommerce_after_quantity_input_field', 'ultimate_store_kit_display_quantity_plus');
			add_action('woocommerce_after_single_product', 'ultimate_store_kit_add_cart_quantity_plus_minus');
		}
	}
}

// End: Add to cart quantity buttons conversion

if (! function_exists('ultimate_store_kit_is_order_preview')) {
	/**
	 * Whether the current request renders sample order data for someone building
	 * a template: the Elementor editor/preview, or a nonce-verified USK template
	 * preview. Both are limited to users who may edit the document.
	 */
	function ultimate_store_kit_is_order_preview() {
		if (class_exists('\Elementor\Plugin') && Plugin::$instance->editor && Plugin::$instance->preview) {
			if (Plugin::$instance->editor->is_edit_mode() || Plugin::$instance->preview->is_preview_mode()) {
				return true;
			}
		}

		return class_exists('\UltimateStoreKit\Builder\Builder_Integration')
			&& \UltimateStoreKit\Builder\Builder_Integration::instance()->is_template_preview;
	}
}

if (! function_exists('ultimate_store_kit_get_order_received_order')) {
	/**
	 * The order the current visitor may see on the order-received (thank-you) endpoint.
	 *
	 * Mirrors WC_Shortcode_Checkout::order_received(): the `key` query arg must match
	 * the order key, a registered customer's order is shown only to that customer, and
	 * a guest order past WooCommerce's grace period needs its billing email verified.
	 * USK templates and widgets replace the checkout shortcode that runs these checks,
	 * so they must take the order from here, never from the order-received ID alone
	 * (order IDs are sequential and trivially enumerable).
	 *
	 * @param bool $allow_preview Return the latest order as sample data in the editor
	 *                            and template preview.
	 *
	 * @return \WC_Order|false
	 */
	function ultimate_store_kit_get_order_received_order($allow_preview = true) {
		if (! function_exists('wc_get_order')) {
			return false;
		}

		if ($allow_preview && ultimate_store_kit_is_order_preview()) {
			// The sample is a real customer's latest order (items, totals, note, and
			// in Pro's widgets the addresses). Anyone who may edit a post can open
			// the Elementor editor or preview, so it goes only to people who may
			// manage orders anyway.
			if (! current_user_can('edit_shop_orders')) {
				return false;
			}

			$orders = wc_get_orders(['limit' => 1]);
			return ! empty($orders) ? reset($orders) : false;
		}

		global $wp;

		if (empty($wp->query_vars['order-received'])) {
			return false;
		}

		/** This filter is documented in woocommerce/includes/shortcodes/class-wc-shortcode-checkout.php */
		$order_id = apply_filters('woocommerce_thankyou_order_id', absint($wp->query_vars['order-received']));
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Bearer-style order-key lookup compared with hash_equals(), as WooCommerce does; emailed links cannot carry a nonce.
		$order_key = (empty($_GET['key']) || ! is_string($_GET['key'])) ? '' : sanitize_text_field(wp_unslash($_GET['key']));
		/** This filter is documented in woocommerce/includes/shortcodes/class-wc-shortcode-checkout.php */
		$order_key = apply_filters('woocommerce_thankyou_order_key', $order_key);

		$order = $order_id > 0 ? wc_get_order($order_id) : false;

		if (! $order instanceof \WC_Order || ! is_string($order_key) || ! hash_equals($order->get_order_key(), $order_key)) {
			return false;
		}

		$customer_id = $order->get_customer_id();

		/** This filter is documented in woocommerce/includes/shortcodes/class-wc-shortcode-checkout.php */
		if ($customer_id && get_current_user_id() !== $customer_id && apply_filters('woocommerce_order_received_verify_known_shoppers', true)) {
			return false;
		}

		$users = '\Automattic\WooCommerce\Internal\Utilities\Users';

		if (is_callable([$users, 'should_user_verify_order_email'])) {
			$supplied_email = null;

			if (wp_verify_nonce(filter_input(INPUT_POST, 'check_submission'), 'wc_verify_email')) {
				$supplied_email = sanitize_email(wp_unslash(filter_input(INPUT_POST, 'email')));
			}

			if (call_user_func([$users, 'should_user_verify_order_email'], $order->get_id(), $supplied_email, 'order-received')) {
				return false;
			}
		}

		return $order;
	}
}
