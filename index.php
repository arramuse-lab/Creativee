<?php
/**
 * Main index template for blog listings and fallback views.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="creativee-main" class="creativee-main creativee-main-editorial" role="main" tabindex="-1">
	<div class="creativee-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php if ( ! ( is_home() && ! is_front_page() && ! is_paged() ) ) : ?>
			<header class="creativee-archive-head">
				<span class="creativee-eyebrow"><?php esc_html_e( 'STUDIO JOURNAL', 'creativee' ); ?></span>
				<h1 class="creativee-page-title">
					<?php
					if ( is_home() && get_option( 'page_for_posts' ) ) {
						echo esc_html( creativee_get_post_title( (int) get_option( 'page_for_posts' ) ) );
					} else {
						esc_html_e( 'Workshop Dispatches', 'creativee' );
					}
					?>
				</h1>
			</header>
		<?php endif; ?>

		<div class="creativee-layout-grid">
			<div class="creativee-primary-col">
				<?php if ( have_posts() ) : ?>
					<div class="creativee-post-grid">
						<?php
						$creativee_idx = 0;
						while ( have_posts() ) :
							the_post();
							get_template_part(
								'template-parts/post-card',
								null,
								array( 'is_lcp' => ( 0 === $creativee_idx ) )
							);
							++$creativee_idx;
						endwhile;
						?>
					</div>

					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( 'Previous', 'creativee' ),
							'next_text' => esc_html__( 'Next', 'creativee' ),
						)
					);
					?>
				<?php else : ?>
					<section class="creativee-empty-state creativee-surface">
						<h2><?php esc_html_e( 'No entries published yet', 'creativee' ); ?></h2>
						<p><?php esc_html_e( 'Try searching the studio archive or return to the main Daihatsu Ayla X showroom.', 'creativee' ); ?></p>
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
