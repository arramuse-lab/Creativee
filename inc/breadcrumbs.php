<?php
/**
 * Presentational breadcrumb trail builder.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build presentational breadcrumb items for the current query.
 *
 * @return array<int, array{label: string, url: string}>
 */
function komara_forged_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label' => __( 'Studio', 'komara-forged' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$items[] = array(
			'label' => $blog_id ? komara_forged_get_post_title( $blog_id ) : __( 'Journal', 'komara-forged' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$primary   = $cats[0];
			$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
			foreach ( $ancestors as $anc_id ) {
				$anc_term = get_term( $anc_id, 'category' );
				if ( $anc_term && ! is_wp_error( $anc_term ) ) {
					$items[] = array(
						'label' => $anc_term->name,
						'url'   => get_term_link( $anc_term ),
					);
				}
			}
			$items[] = array(
				'label' => $primary->name,
				'url'   => get_term_link( $primary ),
			);
		}
		$items[] = array(
			'label' => komara_forged_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $anc_id ) {
			$items[] = array(
				'label' => komara_forged_get_post_title( $anc_id ),
				'url'   => get_permalink( $anc_id ),
			);
		}
		$items[] = array(
			'label' => komara_forged_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular() ) {
		$ptype = get_post_type_object( get_post_type() );
		if ( $ptype && ! empty( $ptype->has_archive ) ) {
			$items[] = array(
				'label' => $ptype->labels->name,
				'url'   => get_post_type_archive_link( $ptype->name ),
			);
		}
		$items[] = array(
			'label' => komara_forged_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && isset( $term->term_id, $term->taxonomy ) ) {
			if ( is_taxonomy_hierarchical( $term->taxonomy ) ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $anc_id ) {
					$anc = get_term( $anc_id, $term->taxonomy );
					if ( $anc && ! is_wp_error( $anc ) ) {
						$items[] = array(
							'label' => $anc->name,
							'url'   => get_term_link( $anc ),
						);
					}
				}
			}
			$items[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			/* translators: %s: search query. */
			'label' => sprintf( __( 'Search: %s', 'komara-forged' ), get_search_query() ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label' => get_the_author(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_post_type_archive() ) {
		$items[] = array(
			'label' => post_type_archive_title( '', false ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
		return $items;
	}

	return $items;
}
