<?php
/**
 * Static page template.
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
									'before'      => '<nav class="kf-page-links" aria-label="' . esc_attr__( 'Page sections', 'komara-forged' ) . '"><span class="kf-page-links-label">' . esc_html__( 'Pages:', 'komara-forged' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span class="kf-page-num">',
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
