<?php
/**
 * Small helpers that guard widget-controlled and visitor-supplied input.
 *
 * Widget settings are saved verbatim by Elementor: a SELECT setting holds whatever
 * was sent to the save endpoint, and text saved by users without unfiltered_html only
 * goes through kses. Widget output is also part of the_content, so core runs
 * do_shortcode() on it afterwards. These helpers cover the places where such values
 * reach markup, a query, or the shortcode parser.
 *
 * Ultimate Store Kit Pro supports older versions of this plugin, so it ships its own
 * copies instead of relying on these.
 *
 * @package UltimateStoreKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- ultimate_store_kit_ is this plugin's established public prefix.

if ( ! function_exists( 'ultimate_store_kit_escape_shortcode_brackets' ) ) {
	/**
	 * Turn the square brackets in visitor-supplied text into HTML entities.
	 *
	 * Elementor output is part of the_content, and core runs do_shortcode() on it
	 * afterwards, including inside quoted attribute values. Text written by visitors
	 * or customers (a product review, its author name, an order note) that is printed
	 * into that output must therefore not keep a literal [ or ], or the writer can
	 * run any registered shortcode on the page. The entities display as the same
	 * characters, and esc_attr()/esc_html() leave them as they are.
	 *
	 * The references are hexadecimal on purpose. Every do_shortcode() pass ends by
	 * turning &#91; and &#93; back into brackets, and Elementor's element cache
	 * renders widgets inside such a pass, so decimal ones would run in the next.
	 * For the same reason brackets that arrive already written as references are
	 * converted too: decimal or hexadecimal, zero-padded, in either case, or without
	 * the semicolon (kses adds it).
	 *
	 * @param string $text Visitor-supplied text.
	 * @return string
	 */
	function ultimate_store_kit_escape_shortcode_brackets( $text ) {
		return (string) preg_replace(
			[
				'/\[|&#(?:0*+91(?![0-9])|[xX]0*+5[bB](?![0-9a-fA-F]));?/',
				'/\]|&#(?:0*+93(?![0-9])|[xX]0*+5[dD](?![0-9a-fA-F]));?/',
			],
			[ '&#x5B;', '&#x5D;' ],
			(string) $text
		);
	}
}

if ( ! function_exists( 'ultimate_store_kit_escape_url_shortcode_brackets' ) ) {
	/**
	 * Percent-encode the square brackets in a URL that is printed into widget output.
	 *
	 * Pagination links are built from the current request URL, so they keep every
	 * query key a visitor adds. esc_url() normally encodes [ and ] after the host, but
	 * not when the query repeats the site address, so a visitor could put a working
	 * shortcode into the link. %5B and %5D mean the same to PHP and to the browser.
	 *
	 * Call it before esc_url(), so esc_url() stays the last escaping step.
	 *
	 * @param string $url URL.
	 * @return string
	 */
	function ultimate_store_kit_escape_url_shortcode_brackets( $url ) {
		return str_replace( [ '&#x5B;', '&#x5D;' ], [ '%5B', '%5D' ], ultimate_store_kit_escape_shortcode_brackets( $url ) );
	}
}

if ( ! function_exists( 'ultimate_store_kit_escape_shortcode_brackets_in_html' ) ) {
	/**
	 * Turn the square brackets in rendered HTML into entities, except inside
	 * <script> and <style>.
	 *
	 * For widgets that print what WooCommerce and other plugins render for an
	 * order, the cart or the checkout: item meta, the billing and shipping
	 * addresses, checkout field values, notices. Customers type that text.
	 * WooCommerce's own pages print it without running shortcodes, but Elementor
	 * output is part of the_content, where core's do_shortcode() pass would run
	 * any [shortcode] in it. The entities parse back to the same characters in
	 * text and attribute values, so the page and its DOM do not change. Script
	 * and style bodies are raw text, where an entity would not be decoded, so
	 * they are left as they are.
	 *
	 * Run it on the final markup, after any wp_kses_post(): kses decodes
	 * character references inside attribute values.
	 *
	 * @param string $html Rendered HTML.
	 * @return string
	 */
	function ultimate_store_kit_escape_shortcode_brackets_in_html( $html ) {
		$html = (string) $html;

		if ( false === strpbrk( $html, '[]' ) && false === strpos( $html, '&#' ) ) {
			return $html;
		}

		$out    = '';
		$offset = 0;
		$length = strlen( $html );

		// Escape the text between <script> and <style> elements, keep their bodies.
		// A plain scan, not one regex over the bodies, so a long inline script
		// cannot hit the PCRE backtrack limit.
		while ( $offset < $length && preg_match( '#<(script|style)\b#i', $html, $open, PREG_OFFSET_CAPTURE, $offset ) ) {
			$start = $open[0][1];
			$end   = $length; // An unclosed element runs to the end, as in a browser.

			if ( preg_match( '#</' . $open[1][0] . '[\s/>]#i', $html, $close, PREG_OFFSET_CAPTURE, $start ) ) {
				$gt  = strpos( $html, '>', $close[0][1] );
				$end = false === $gt ? $length : $gt + 1;
			}

			$out   .= ultimate_store_kit_escape_shortcode_brackets( substr( $html, $offset, $start - $offset ) ) . substr( $html, $start, $end - $start );
			$offset = $end;
		}

		return $out . ultimate_store_kit_escape_shortcode_brackets( (string) substr( $html, $offset ) );
	}
}

if ( ! function_exists( 'ultimate_store_kit_document_author_can' ) ) {
	/**
	 * Whether the author of the Elementor document being rendered has a capability.
	 *
	 * Widget settings are chosen by whoever edits the document, but rendered for
	 * whoever views it, so a setting that widens what a query returns is honoured
	 * only when the document's author could see that data anyway.
	 *
	 * @param string $capability Capability name.
	 * @return bool
	 */
	function ultimate_store_kit_document_author_can( $capability ) {
		if ( ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->documents ) ) {
			return false;
		}

		$document = \Elementor\Plugin::$instance->documents->get_current();

		if ( ! $document ) {
			return false;
		}

		$post_id   = (int) $document->get_main_id();
		$author_id = $post_id ? (int) get_post_field( 'post_author', $post_id ) : 0;

		return $author_id > 0 && user_can( $author_id, $capability );
	}
}

if ( ! function_exists( 'ultimate_store_kit_review_query_status' ) ) {
	/**
	 * The comment status a product review widget may query.
	 *
	 * The widgets offer "Hold" and "All" next to "Approve", and the value is saved
	 * verbatim (any string WP_Comment_Query accepts, "spam" and "trash" included).
	 * Reviews that are not approved are the moderation queue: their text, author
	 * names and e-mail based avatars are not public. They are listed only when the
	 * viewer, or the author of the page, may moderate comments; everyone else gets
	 * the approved reviews.
	 *
	 * @param mixed $status Saved "Status" setting.
	 * @return string
	 */
	function ultimate_store_kit_review_query_status( $status ) {
		if ( in_array( $status, [ 'hold', 'all' ], true )
			&& ( current_user_can( 'moderate_comments' ) || ultimate_store_kit_document_author_can( 'moderate_comments' ) ) ) {
			return $status;
		}

		return 'approve';
	}
}
