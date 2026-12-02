<?php
/**
 * Accessible + WebMCP-annotated search form template.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_search_id   = wp_unique_id( 'kf-search-input-' );
$komara_forged_svg_allowed = komara_forged_allowed_svg_tags();
?>
<form
	role="search"
	method="get"
	class="kf-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_site"
	tooldescription="<?php esc_attr_e( 'Search articles, vehicle specifications, and studio showcase entries.', 'komara-forged' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $komara_forged_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'komara-forged' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $komara_forged_search_id ); ?>"
		class="kf-search-input"
		placeholder="<?php esc_attr_e( 'Search studio journal & specs…', 'komara-forged' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="kf-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'komara-forged' ); ?>">
		<?php echo wp_kses( komara_forged_icon_svg( 'search' ), $komara_forged_svg_allowed ); ?>
		<span><?php esc_html_e( 'Search', 'komara-forged' ); ?></span>
	</button>
</form>
