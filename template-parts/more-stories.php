<?php
/**
 * Optional editorial showcase band rendered above the footer.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_opts = komara_forged_get_options();
if ( empty( $komara_forged_opts['show_more_feed'] ) ) {
	return;
}

$komara_forged_exclude = is_singular( 'post' ) ? array( get_the_ID() ) : array();
$komara_forged_query   = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $komara_forged_exclude,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $komara_forged_query->have_posts() ) {
	return;
}
?>
<section class="kf-more-stories" aria-labelledby="kf-more-stories-heading">
	<div class="kf-container">
		<div class="kf-section-head">
			<span class="kf-eyebrow"><?php esc_html_e( 'STUDIO JOURNAL', 'komara-forged' ); ?></span>
			<h2 class="kf-section-title" id="kf-more-stories-heading"><?php esc_html_e( 'Latest Workshop Notes', 'komara-forged' ); ?></h2>
		</div>

		<div class="kf-stories-grid">
			<?php
			while ( $komara_forged_query->have_posts() ) :
				$komara_forged_query->the_post();
				$komara_forged_story_title = komara_forged_get_post_title();
				?>
				<article class="kf-story-card kf-surface">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="kf-story-thumb" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $komara_forged_story_title ); ?>">
							<?php
							the_post_thumbnail(
								'komara-forged-card',
								array(
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						</a>
					<?php endif; ?>
					<div class="kf-story-body">
						<a class="kf-card-date" href="<?php the_permalink(); ?>">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date( '' ) ); ?>
							</time>
						</a>
						<h3 class="kf-story-title">
							<a href="<?php the_permalink(); ?>"><?php echo esc_html( $komara_forged_story_title ); ?></a>
						</h3>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
