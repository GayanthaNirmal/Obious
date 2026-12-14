<?php
/**
 * Generic page template.
 *
 * @package BringChange
 */

get_header();
?>

<main id="bc-content" class="bc-main">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>

<?php
get_footer();
