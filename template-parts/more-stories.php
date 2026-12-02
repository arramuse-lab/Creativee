<?php
/**
 * Optional editorial showcase band rendered above the footer.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_opts = creativee_get_options();
if ( empty( $creativee_opts['show_more_feed'] ) ) {
	return;
}

$creativee_exclude = is_singular( 'post' ) ? array( get_the_ID() ) : array();
$creativee_query   = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $creativee_exclude,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $creativee_query->have_posts() ) {
	return;
}
?>
<section class="creativee-more-stories" aria-labelledby="creativee-more-stories-heading">
	<div class="creativee-container">
		<div class="creativee-section-head">
			<span class="creativee-eyebrow"><?php esc_html_e( 'STUDIO JOURNAL', 'creativee' ); ?></span>
			<h2 class="creativee-section-title" id="creativee-more-stories-heading"><?php esc_html_e( 'Latest Workshop Notes', 'creativee' ); ?></h2>
		</div>

		<div class="creativee-stories-grid">
			<?php
			while ( $creativee_query->have_posts() ) :
				$creativee_query->the_post();
				$creativee_story_title = creativee_get_post_title();
				?>
				<article class="creativee-story-card creativee-surface">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="creativee-story-thumb" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $creativee_story_title ); ?>">
							<?php
							the_post_thumbnail(
								'creativee-card',
								array(
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						</a>
					<?php endif; ?>
					<div class="creativee-story-body">
						<a class="creativee-card-date" href="<?php the_permalink(); ?>">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date( '' ) ); ?>
							</time>
						</a>
						<h3 class="creativee-story-title">
							<a href="<?php the_permalink(); ?>"><?php echo esc_html( $creativee_story_title ); ?></a>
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
