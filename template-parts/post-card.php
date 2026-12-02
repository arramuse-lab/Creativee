<?php
/**
 * LCP-aware editorial post card template part (Theme Unit Test hardened).
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_is_lcp = ! empty( $args['is_lcp'] );
$komara_forged_cats   = get_the_category();
$komara_forged_cat    = ! empty( $komara_forged_cats ) ? $komara_forged_cats[0] : null;
$komara_forged_title  = komara_forged_get_post_title();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kf-post-card kf-surface' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="kf-card-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $komara_forged_title ); ?>">
			<?php
			the_post_thumbnail(
				'komara-forged-card',
				array(
					'class'         => 'kf-card-img',
					'loading'       => $komara_forged_is_lcp ? 'eager' : 'lazy',
					'decoding'      => $komara_forged_is_lcp ? 'sync' : 'async',
					'fetchpriority' => $komara_forged_is_lcp ? 'high' : 'auto',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="kf-card-body">
		<div class="kf-card-meta">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="kf-sticky-badge"><?php esc_html_e( 'Featured', 'komara-forged' ); ?></span>
			<?php endif; ?>
			<?php if ( $komara_forged_cat ) : ?>
				<a class="kf-card-cat" href="<?php echo esc_url( get_category_link( $komara_forged_cat->term_id ) ); ?>">
					<?php echo esc_html( $komara_forged_cat->name ); ?>
				</a>
			<?php endif; ?>
			<a class="kf-card-date" href="<?php the_permalink(); ?>">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date( '' ) ); ?>
				</time>
			</a>
		</div>

		<h2 class="kf-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $komara_forged_title ); ?></a>
		</h2>

		<div class="kf-card-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
