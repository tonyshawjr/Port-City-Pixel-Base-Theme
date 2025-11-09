<?php
/**
 * Port City Pixel Base Theme functions and definitions
 *
 * @package Port_City_Pixel_Base
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function portcitypixel_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 */
	load_theme_textdomain( 'portcitypixel', get_template_directory() . '/languages' );

	/*
	 * Add default posts and comments RSS feed links to head.
	 */
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Let WordPress manage the document title.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 */
	add_theme_support( 'post-thumbnails' );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	/*
	 * Add support for responsive embedded content.
	 */
	add_theme_support( 'responsive-embeds' );

	/*
	 * Add support for editor styles.
	 */
	add_theme_support( 'editor-styles' );

	/*
	 * Add support for wide alignment.
	 */
	add_theme_support( 'align-wide' );

	/*
	 * Add support for custom line height controls.
	 */
	add_theme_support( 'custom-line-height' );

	/*
	 * Add support for custom spacing controls.
	 */
	add_theme_support( 'custom-spacing' );

	/*
	 * Add support for custom units.
	 */
	add_theme_support( 'custom-units' );

	/*
	 * Add support for link color control.
	 */
	add_theme_support( 'link-color' );

	/*
	 * Add support for appearance tools.
	 */
	add_theme_support( 'appearance-tools' );

	/*
	 * Add support for block templates.
	 */
	add_theme_support( 'block-templates' );

	/*
	 * Add support for block template parts.
	 */
	add_theme_support( 'block-template-parts' );
}
add_action( 'after_setup_theme', 'portcitypixel_setup' );

/**
 * Enqueue scripts and styles.
 */
function portcitypixel_scripts() {
	// Enqueue theme stylesheet
	wp_enqueue_style( 'portcitypixel-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'portcitypixel_scripts' );

/**
 * Register pattern categories.
 */
function portcitypixel_register_pattern_categories() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'portcitypixel',
			array(
				'label'       => __( 'Port City Pixel', 'portcitypixel' ),
				'description' => __( 'Custom patterns for Port City Pixel projects', 'portcitypixel' ),
			)
		);
	}
}
add_action( 'init', 'portcitypixel_register_pattern_categories' );
