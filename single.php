<?php
/**
 * Single post template with LCP hero media, multi-page pagination, author card, and comments.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="creativee-main" class="creativee-main creativee-main-editorial" role="main" tabindex="-1">
	<div class="creativee-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<div class="creativee-layout-grid">
			<div class="creativee-primary-col">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'creativee-single-article creativee-surface' ); ?>>
						<header class="creativee-entry-header">
							<div class="creativee-entry-meta">
								<?php
								$creativee_cats = get_the_category();
								if ( ! empty( $creativee_cats ) ) :
									?>
									<a class="creativee-card-cat" href="<?php echo esc_url( get_category_link( $creativee_cats[0]->term_id ) ); ?>">
										<?php echo esc_html( $creativee_cats[0]->name ); ?>
									</a>
								<?php endif; ?>
								<time class="creativee-card-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date( '' ) ); ?>
								</time>
								<span class="creativee-meta-author">
									<?php
									echo esc_html(
										sprintf(
											/* translators: %s: author display name. */
											__( 'By %s', 'creativee' ),
											get_the_author()
										)
									);
									?>
								</span>
							</div>

							<h1 class="creativee-entry-title"><?php echo esc_html( creativee_get_post_title() ); ?></h1>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<div class="creativee-entry-hero">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'         => 'creativee-entry-hero-img',
										'loading'       => 'eager',
										'decoding'      => 'sync',
										'fetchpriority' => 'high',
									)
								);
								?>
							</div>
						<?php endif; ?>

						<div class="entry-content creativee-entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before'      => '<nav class="creativee-page-links" aria-label="' . esc_attr__( 'Post pages', 'creativee' ) . '"><span class="creativee-page-links-label">' . esc_html__( 'Pages:', 'creativee' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span class="creativee-page-num">',
									'link_after'  => '</span>',
								)
							);
							?>
						</div>

						<?php
						$creativee_tags = get_the_tag_list( '<div class="creativee-entry-tags">', '', '</div>' );
						if ( $creativee_tags ) :
							?>
							<footer class="creativee-entry-footer">
								<?php echo wp_kses_post( $creativee_tags ); ?>
							</footer>
						<?php endif; ?>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="creativee-nav-subtitle">' . esc_html__( 'Previous Dispatch', 'creativee' ) . '</span><span class="creativee-nav-title">%title</span>',
							'next_text' => '<span class="creativee-nav-subtitle">' . esc_html__( 'Next Dispatch', 'creativee' ) . '</span><span class="creativee-nav-title">%title</span>',
						)
					);

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/more-stories' ); ?>
</main>
<?php
get_footer();
