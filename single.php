<?php
/**
 * Single post template with LCP hero media, multi-page pagination, author card, and comments.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="kf-main" class="kf-main kf-main-editorial" role="main" tabindex="-1">
	<div class="kf-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<div class="kf-layout-grid">
			<div class="kf-primary-col">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'kf-single-article kf-surface' ); ?>>
						<header class="kf-entry-header">
							<div class="kf-entry-meta">
								<?php
								$komara_forged_cats = get_the_category();
								if ( ! empty( $komara_forged_cats ) ) :
									?>
									<a class="kf-card-cat" href="<?php echo esc_url( get_category_link( $komara_forged_cats[0]->term_id ) ); ?>">
										<?php echo esc_html( $komara_forged_cats[0]->name ); ?>
									</a>
								<?php endif; ?>
								<time class="kf-card-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date( '' ) ); ?>
								</time>
								<span class="kf-meta-author">
									<?php
									echo esc_html(
										sprintf(
											/* translators: %s: author display name. */
											__( 'By %s', 'komara-forged' ),
											get_the_author()
										)
									);
									?>
								</span>
							</div>

							<h1 class="kf-entry-title"><?php echo esc_html( komara_forged_get_post_title() ); ?></h1>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<div class="kf-entry-hero">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'         => 'kf-entry-hero-img',
										'loading'       => 'eager',
										'decoding'      => 'sync',
										'fetchpriority' => 'high',
									)
								);
								?>
							</div>
						<?php endif; ?>

						<div class="entry-content kf-entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before'      => '<nav class="kf-page-links" aria-label="' . esc_attr__( 'Post pages', 'komara-forged' ) . '"><span class="kf-page-links-label">' . esc_html__( 'Pages:', 'komara-forged' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span class="kf-page-num">',
									'link_after'  => '</span>',
								)
							);
							?>
						</div>

						<?php
						$komara_forged_tags = get_the_tag_list( '<div class="kf-entry-tags">', '', '</div>' );
						if ( $komara_forged_tags ) :
							?>
							<footer class="kf-entry-footer">
								<?php echo wp_kses_post( $komara_forged_tags ); ?>
							</footer>
						<?php endif; ?>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="kf-nav-subtitle">' . esc_html__( 'Previous Dispatch', 'komara-forged' ) . '</span><span class="kf-nav-title">%title</span>',
							'next_text' => '<span class="kf-nav-subtitle">' . esc_html__( 'Next Dispatch', 'komara-forged' ) . '</span><span class="kf-nav-title">%title</span>',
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
