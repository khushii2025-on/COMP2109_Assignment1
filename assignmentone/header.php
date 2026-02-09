<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>
<nav>
    <?php
    wp_nav_menu(array(
        'theme_location' => 'primary'
    ));
    ?>
</nav>

<body <?php body_class(); ?>>

<header>
  <h1><?php bloginfo('name'); ?></h1>

  <nav>
    <?php wp_nav_menu(); ?>
  </nav>
</header>
