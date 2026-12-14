<?php
/**
 * Document head + opening body.
 *
 * @package BringChange
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="bc-cursor" aria-hidden="true"></div>
<div class="bc-cursor-follower" aria-hidden="true"></div>

<a class="screen-reader-text" href="#bc-content"><?php esc_html_e( 'Skip to content', 'bringchange' ); ?></a>
