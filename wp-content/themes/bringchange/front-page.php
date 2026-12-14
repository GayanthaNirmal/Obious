<?php
/**
 * Front page — the whole landing page lives in the block editor,
 * so this template only renders the page content.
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
