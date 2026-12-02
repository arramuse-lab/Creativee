<?php
/**
 * Front page template showcasing the Creativee × Daihatsu Ayla X 3D Architectural Studio
 * plus optional latest WordPress editorial posts band.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="creativee-main" class="creativee-main creativee-main-front" role="main" tabindex="-1">
	<?php
	get_template_part( 'template-parts/studio-showcase' );
	get_template_part( 'template-parts/more-stories' );
	?>
</main>
<?php
get_footer();
