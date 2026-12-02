<?php
/**
 * Static page template.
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
									'before'      => '<nav class="creativee-page-links" aria-label="' . esc_attr__( 'Page sections', 'creativee' ) . '"><span class="creativee-page-links-label">' . esc_html__( 'Pages:', 'creativee' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span class="creativee-page-num">',
									'link_after'  => '</span>',
								)
							);
							?>
						</div>
					</article>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
