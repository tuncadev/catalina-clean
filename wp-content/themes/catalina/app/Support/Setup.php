<?php
/**
 * Theme setup concerns.
 */

declare( strict_types=1 );

namespace Catalina\Support;

final class Setup {
	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'afterSetupTheme' ) );
	}

	public function afterSetupTheme(): void {
		load_theme_textdomain( 'catalina', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'catalina' ),
				'footer'  => __( 'Footer Menu', 'catalina' ),
			)
		);
	}
}
