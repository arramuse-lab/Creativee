<?php
/**
 * LCP-aware editorial post card template part (Theme Unit Test hardened).
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_is_lcp = ! empty( $args['is_lcp'] );
$creativee_cats   = get_the_category();
$creativee_cat    = ! empty( $creativee_cats ) ? $creativee_cats[0] : null;
$creativee_title  = creativee_get_post_title();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'creativee-post-card creativee-surface' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="creativee-card-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $creativee_title ); ?>">
			<?php
			the_post_thumbnail(
				'creativee-card',
				array(
					'class'         => 'creativee-card-img',
					'loading'       => $creativee_is_lcp ? 'eager' : 'lazy',
					'decoding'      => $creativee_is_lcp ? 'sync' : 'async',
					'fetchpriority' => $creativee_is_lcp ? 'high' : 'auto',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="creativee-card-body">
		<div class="creativee-card-meta">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="creativee-sticky-badge"><?php esc_html_e( 'Featured', 'creativee' ); ?></span>
			<?php endif; ?>
			<?php if ( $creativee_cat ) : ?>
				<a class="creativee-card-cat" href="<?php echo esc_url( get_category_link( $creativee_cat->term_id ) ); ?>">
					<?php echo esc_html( $creativee_cat->name ); ?>
				</a>
			<?php endif; ?>
			<a class="creativee-card-date" href="<?php the_permalink(); ?>">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date( '' ) ); ?>
				</time>
			</a>
		</div>

		<h2 class="creativee-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $creativee_title ); ?></a>
		</h2>

		<div class="creativee-card-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
