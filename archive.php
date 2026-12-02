<?php
/**
 * Archive template (categories, tags, taxonomies, authors, dates).
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="kf-main" class="kf-main kf-main-editorial" role="main" tabindex="-1">
	<div class="kf-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="kf-archive-head">
			<span class="kf-eyebrow"><?php esc_html_e( 'ARCHIVE', 'komara-forged' ); ?></span>
			<?php the_archive_title( '<h1 class="kf-page-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="kf-archive-desc">', '</div>' ); ?>
		</header>

		<div class="kf-layout-grid">
			<div class="kf-primary-col">
				<?php if ( have_posts() ) : ?>
					<div class="kf-post-grid">
						<?php
						$komara_forged_idx = 0;
						while ( have_posts() ) :
							the_post();
							get_template_part(
								'template-parts/post-card',
								null,
								array( 'is_lcp' => ( 0 === $komara_forged_idx ) )
							);
							++$komara_forged_idx;
						endwhile;
						?>
					</div>

					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( 'Previous', 'komara-forged' ),
							'next_text' => esc_html__( 'Next', 'komara-forged' ),
						)
					);
					?>
				<?php else : ?>
					<section class="kf-empty-state kf-surface">
						<h2><?php esc_html_e( 'Nothing found in this archive', 'komara-forged' ); ?></h2>
						<p><?php esc_html_e( 'Use the search box below to locate another studio article.', 'komara-forged' ); ?></p>
						<?php get_search_form(); ?>
					</section>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
