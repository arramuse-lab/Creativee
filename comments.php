<?php
/**
 * Threaded comments template (password-protected and Theme Unit Test hardened).
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="kf-comments kf-surface" aria-labelledby="kf-comments-title">
	<?php if ( have_comments() ) : ?>
		<h2 id="kf-comments-title" class="kf-comments-title">
			<?php
			$komara_forged_count = get_comments_number();
			echo esc_html(
				sprintf(
					/* translators: %s: number of comments. */
					_n( '%s Studio Note', '%s Studio Notes', $komara_forged_count, 'komara-forged' ),
					number_format_i18n( $komara_forged_count )
				)
			);
			?>
		</h2>

		<ol class="kf-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Older comments', 'komara-forged' ),
				'next_text' => esc_html__( 'Newer comments', 'komara-forged' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="kf-no-comments"><?php esc_html_e( 'Comments are closed for this entry.', 'komara-forged' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
