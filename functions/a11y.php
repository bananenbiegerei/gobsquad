<?php
/**
 * Accessibility helpers (WCAG 2.1 AA fixes tracked in Basecamp
 * "Gob Squad a11y 2026").
 *
 * @package gobsquad
 */

/**
 * Output a "title image" with a real alt (e.g. funding logos, badge lettering
 * that is not also a page/section heading). Prefer gob_heading_title_image()
 * when the image stands in for an h1/h2.
 *
 * @param int|string $attachment_id Attachment ID.
 * @param string     $size          Image size name.
 * @param string     $fallback_alt  Text to use when the media library alt is empty.
 * @param array      $attr          Extra attributes passed to wp_get_attachment_image().
 * @return string HTML <img> or empty string.
 */
function gob_title_image( $attachment_id, $size = 'full', $fallback_alt = '', $attr = array() ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}

	$alt = trim( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) );
	if ( '' === $alt ) {
		$alt = wp_strip_all_tags( (string) $fallback_alt );
	}
	$attr['alt'] = $alt;

	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

/**
 * Same as gob_title_image() but echoes.
 */
function gob_the_title_image( $attachment_id, $size = 'full', $fallback_alt = '', $attr = array() ) {
	echo gob_title_image( $attachment_id, $size, $fallback_alt, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
}

/**
 * Title-image heading pattern: sr-only text heading + decorative lettering image.
 *
 * Use whenever an ACF title image replaces a visible h1/h2 so screen readers
 * still get a real heading in the document outline (and the image is not
 * announced twice via alt).
 *
 * @param int|string               $attachment_id Attachment ID (optional).
 * @param string                   $heading_text  Accessible heading text.
 * @param array<string, mixed>     $args {
 *     Optional arguments.
 *
 *     @type string $level    Heading element: h1|h2|h3. Default h2.
 *     @type string $size     Image size. Default full.
 *     @type string $id       Optional id on the heading (aria-labelledby).
 *     @type string $link_url Optional URL wrapping the decorative image only.
 *     @type bool   $echo     Whether to echo. Default true.
 * }
 * @return string HTML when $echo is false; otherwise empty string.
 */
function gob_heading_title_image( $attachment_id, string $heading_text, array $args = array() ): string {
	$args = wp_parse_args(
		$args,
		array(
			'level'    => 'h2',
			'size'     => 'full',
			'id'       => '',
			'link_url' => '',
			'echo'     => true,
		)
	);

	$level = strtolower( (string) $args['level'] );
	if ( ! in_array( $level, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ) {
		$level = 'h2';
	}

	$heading_text = wp_strip_all_tags( $heading_text );

	if ( is_array( $attachment_id ) ) {
		$attachment_id = $attachment_id['ID'] ?? $attachment_id['id'] ?? 0;
	}
	$attachment_id = (int) $attachment_id;
	$has_image     = $attachment_id > 0 && wp_attachment_is_image( $attachment_id );

	$id_attr = $args['id'] ? ' id="' . esc_attr( (string) $args['id'] ) . '"' : '';

	ob_start();

	if ( $has_image ) {
		printf(
			'<%1$s%2$s class="sr-only">%3$s</%1$s>',
			esc_attr( $level ),
			$id_attr, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_attr.
			esc_html( $heading_text )
		);

		$image_html = wp_get_attachment_image(
			$attachment_id,
			(string) $args['size'],
			false,
			array(
				'alt'         => '',
				'aria-hidden' => 'true',
			)
		);

		if ( $args['link_url'] ) {
			printf(
				'<a href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a>',
				esc_url( (string) $args['link_url'] ),
				$image_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
			);
		} else {
			echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
		}
	} else {
		printf(
			'<%1$s%2$s>%3$s</%1$s>',
			esc_attr( $level ),
			$id_attr, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_attr.
			esc_html( $heading_text )
		);
	}

	$html = (string) ob_get_clean();

	if ( $args['echo'] ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assembled with escapes above.
		return '';
	}

	return $html;
}

/**
 * Echo wrapper for gob_heading_title_image().
 *
 * @param int|string           $attachment_id Attachment ID.
 * @param string               $heading_text  Accessible heading text.
 * @param array<string, mixed> $args          Optional arguments.
 */
function gob_the_heading_title_image( $attachment_id, string $heading_text, array $args = array() ): void {
	$args['echo'] = true;
	gob_heading_title_image( $attachment_id, $heading_text, $args );
}

/**
 * Accessible name for a post's featured image when the media library alt is
 * empty: fall back to the post title so card images are never unlabeled.
 * Decorative duplicates (image + text link to the same target) are handled
 * in the templates with an empty alt instead.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment ) {
		if ( isset( $attr['alt'] ) && '' !== trim( (string) $attr['alt'] ) ) {
			return $attr;
		}
		// Explicitly decorative (templates pass aria-hidden with an empty alt).
		if ( isset( $attr['aria-hidden'] ) ) {
			return $attr;
		}
		// Only inside the loop / a known post, and only for featured images.
		$post_id = get_the_ID();
		if ( $post_id && (int) get_post_thumbnail_id( $post_id ) === (int) $attachment->ID ) {
			$attr['alt'] = wp_strip_all_tags( get_the_title( $post_id ) );
		}
		return $attr;
	},
	10,
	2
);

/**
 * Skip link (WCAG 2.4.1 Bypass Blocks). Printed as the first focusable
 * element in <body>, targets <main id="main-content">.
 */
function gob_skip_link() {
	echo '<a class="skip-link" href="#main-content">' . esc_html__( 'Skip to main content', 'gobsquad' ) . '</a>';
}

add_filter(
	'woocommerce_billing_fields',
	static function ( array $fields ): array {
		if ( isset( $fields['billing_email'] ) ) {
			$fields['billing_email']['autocomplete'] = 'email';
		}
		return $fields;
	},
	30
);
add_filter(
	'woocommerce_checkout_fields',
	static function ( array $fields ): array {
		if ( isset( $fields['billing']['billing_email'] ) && is_array( $fields['billing']['billing_email'] ) ) {
			$fields['billing']['billing_email']['autocomplete'] = 'email';
		}
		return $fields;
	},
	30
);

/**
 * Give the WooCommerce cart thumbnail link an accessible name
 * (axe: link-name, WCAG 2.4.4). The product name link sits in the next
 * cell, so the image link is a duplicate: label it explicitly.
 */
add_filter(
	'woocommerce_cart_item_thumbnail',
	static function ( string $thumbnail, array $cart_item ): string {
		if ( empty( $cart_item['data'] ) || ! is_a( $cart_item['data'], WC_Product::class ) ) {
			return $thumbnail;
		}
		$name = wp_strip_all_tags( $cart_item['data']->get_name() );
		if ( str_contains( $thumbnail, 'alt=""' ) || ! str_contains( $thumbnail, 'alt=' ) ) {
			$thumbnail = preg_replace( '/\salt=""/', '', $thumbnail ) ?? $thumbnail;
			$thumbnail = str_replace( '<img ', '<img alt="' . esc_attr( $name ) . '" ', $thumbnail );
		}
		return $thumbnail;
	},
	10,
	2
);

/**
 * Single product gallery: ensure images have a non-empty alt (product title
 * fallback). Enlarge links are stripped in functions/woocommerce.php.
 */
add_filter(
	'woocommerce_single_product_image_thumbnail_html',
	static function ( string $html, $post_thumbnail_id ): string {
		global $product;
		if ( ! is_a( $product, WC_Product::class ) ) {
			return $html;
		}
		$alt = trim( (string) get_post_meta( (int) $post_thumbnail_id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$alt = wp_strip_all_tags( $product->get_name() );
		}
		return preg_replace( '/\salt=""/', ' alt="' . esc_attr( $alt ) . '"', $html ) ?? $html;
	},
	10,
	2
);
