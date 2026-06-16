<?php
/**
 * Theme setup and asset loading.
 *
 * @package Innovkraft_Assignment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function innovkraft_assignment_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'innovkraft_assignment_setup' );

function innovkraft_assignment_assets() {
	wp_enqueue_style(
		'innovkraft-assignment-style',
		get_stylesheet_uri(),
		array(),
		'1.0.0'
	);

	wp_enqueue_script(
		'innovkraft-assignment-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'innovkraft_assignment_assets' );
