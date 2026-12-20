<?php
/**
 * Site header.
 *
 * @package shared-shop
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<span class="site-header__name"><?php bloginfo( 'name' ); ?></span>
	<span class="site-header__locale"><?php echo esc_html( get_locale() ); ?></span>
</header>
<main class="site-main">
