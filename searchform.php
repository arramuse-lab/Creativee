<?php
/**
 * Accessible + WebMCP-annotated search form template.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_search_id   = wp_unique_id( 'creativee-search-input-' );
$creativee_svg_allowed = creativee_allowed_svg_tags();
?>
<form
	role="search"
	method="get"
	class="creativee-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_site"
	tooldescription="<?php esc_attr_e( 'Search articles, vehicle specifications, and studio showcase entries.', 'creativee' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $creativee_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'creativee' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $creativee_search_id ); ?>"
		class="creativee-search-input"
		placeholder="<?php esc_attr_e( 'Search studio journal & specs…', 'creativee' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="creativee-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'creativee' ); ?>">
		<?php echo wp_kses( creativee_icon_svg( 'search' ), $creativee_svg_allowed ); ?>
		<span><?php esc_html_e( 'Search', 'creativee' ); ?></span>
	</button>
</form>
