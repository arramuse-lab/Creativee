<?php
/**
 * Threaded comments template (password-protected and Theme Unit Test hardened).
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="creativee-comments creativee-surface" aria-labelledby="creativee-comments-title">
	<?php if ( have_comments() ) : ?>
		<h2 id="creativee-comments-title" class="creativee-comments-title">
			<?php
			$creativee_count = get_comments_number();
			echo esc_html(
				sprintf(
					/* translators: %s: number of comments. */
					_n( '%s Studio Note', '%s Studio Notes', $creativee_count, 'creativee' ),
					number_format_i18n( $creativee_count )
				)
			);
			?>
		</h2>

		<ol class="creativee-comment-list">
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
				'prev_text' => esc_html__( 'Older comments', 'creativee' ),
				'next_text' => esc_html__( 'Newer comments', 'creativee' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="creativee-no-comments"><?php esc_html_e( 'Comments are closed for this entry.', 'creativee' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
