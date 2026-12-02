<?php
/**
 * Accessible presentational breadcrumb trail template part.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_crumbs = creativee_get_breadcrumb_items();
if ( empty( $creativee_crumbs ) ) {
	return;
}
$creativee_total = count( $creativee_crumbs );
?>
<nav class="creativee-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'creativee' ); ?>">
	<ol class="creativee-breadcrumbs-list">
		<?php foreach ( $creativee_crumbs as $creativee_i => $creativee_crumb ) : ?>
			<li class="creativee-breadcrumbs-item">
				<?php if ( ! empty( $creativee_crumb['url'] ) && ( $creativee_i + 1 ) < $creativee_total ) : ?>
					<a href="<?php echo esc_url( $creativee_crumb['url'] ); ?>"><?php echo esc_html( $creativee_crumb['label'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $creativee_crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
