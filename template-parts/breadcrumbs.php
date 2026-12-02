<?php
/**
 * Accessible presentational breadcrumb trail template part.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_crumbs = komara_forged_get_breadcrumb_items();
if ( empty( $komara_forged_crumbs ) ) {
	return;
}
$komara_forged_total = count( $komara_forged_crumbs );
?>
<nav class="kf-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'komara-forged' ); ?>">
	<ol class="kf-breadcrumbs-list">
		<?php foreach ( $komara_forged_crumbs as $komara_forged_i => $komara_forged_crumb ) : ?>
			<li class="kf-breadcrumbs-item">
				<?php if ( ! empty( $komara_forged_crumb['url'] ) && ( $komara_forged_i + 1 ) < $komara_forged_total ) : ?>
					<a href="<?php echo esc_url( $komara_forged_crumb['url'] ); ?>"><?php echo esc_html( $komara_forged_crumb['label'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $komara_forged_crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
