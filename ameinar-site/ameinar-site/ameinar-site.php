<?php
/**
 * Plugin Name: Ameinar Site
 * Description: Ports the Ameinar VS Code website (HTML/CSS) into WordPress as a set of self-contained page templates - same design, layout, images, fonts, spacing and animations as the original, regardless of which theme is active. Activate, then run Settings -> Ameinar Site Setup once to create the pages.
 * Version: 1.0.0
 * Author: Ameinar
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'AMEINAR_PLUGIN_FILE', __FILE__ );
define( 'AMEINAR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AMEINAR_ASSETS_URL', plugin_dir_url( __FILE__ ) );

require_once AMEINAR_PLUGIN_DIR . 'includes/helpers.php';
require_once AMEINAR_PLUGIN_DIR . 'includes/header.php';
require_once AMEINAR_PLUGIN_DIR . 'includes/footer.php';

/**
 * The 8 pages this plugin provides, keyed by slug.
 *   title    - WP Page title or (menu label, matching the live site's nav)
 *   template - file in templates/ this slug renders
 */
function ameinar_pages_config() {
	return array(
		'home'                              => array(
			'title'    => 'Home',
			'template' => 'templates/page-home.php',
		),
		'about-us'                          => array(
			'title'    => 'About Us',
			'template' => 'templates/page-about-us.php',
		),
		'services'                          => array(
			'title'    => 'Services',
			'template' => 'templates/page-services.php',
		),
		'global-sourcing'                   => array(
			'title'    => 'Global Sourcing',
			'template' => 'templates/page-global-sourcing.php',
		),
		'supplier-quality-and-development'  => array(
			'title'    => 'Supplier Quality and Development',
			'template' => 'templates/page-supplier-quality-and-development.php',
		),
		'engineering-services'              => array(
			'title'    => 'Engineering Services',
			'template' => 'templates/page-engineering-services.php',
		),
		'bim-tekla-services'                => array(
			'title'    => 'BIM / TEKLA Services',
			'template' => 'templates/page-bim-tekla-services.php',
		),
		'contact-us'                        => array(
			'title'    => 'Contact Us',
			'template' => 'templates/page-contact-us.php',
		),
	);
}

/** Make the 8 templates selectable under Page Attributes -> Template. */
add_filter( 'theme_page_templates', 'ameinar_register_page_templates' );
function ameinar_register_page_templates( $templates ) {
	foreach ( ameinar_pages_config() as $slug => $cfg ) {
		$templates[ $cfg['template'] ] = 'Ameinar: ' . $cfg['title'];
	}
	return $templates;
}

/** When a Page has one of our templates selected, serve our file instead of the active theme's. */
add_filter( 'template_include', 'ameinar_template_include' );
function ameinar_template_include( $template ) {
	if ( is_page() ) {
		$assigned = get_page_template_slug( get_queried_object_id() );
		foreach ( ameinar_pages_config() as $cfg ) {
			if ( $assigned === $cfg['template'] ) {
				$file = AMEINAR_PLUGIN_DIR . $cfg['template'];
				if ( file_exists( $file ) ) {
					return $file;
				}
			}
		}
	}
	return $template;
}

/**
 * On activation: create the 8 pages (skipped if a page with that slug
 * already exists) with the matching template assigned, and remember the
 * slug -> ID mapping so ameinar_url() always resolves to real permalinks.
 * Never overwrites or deletes an existing page.
 */
register_activation_hook( AMEINAR_PLUGIN_FILE, 'ameinar_create_pages' );
function ameinar_create_pages() {
	$map = get_option( 'ameinar_page_ids', array() );

	foreach ( ameinar_pages_config() as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $cfg['template'] );
			$map[ $slug ] = $id;
		}
	}

	update_option( 'ameinar_page_ids', $map );
	update_option( 'ameinar_home_page_id', isset( $map['home'] ) ? $map['home'] : 0 );

	flush_rewrite_rules();
}

register_deactivation_hook( AMEINAR_PLUGIN_FILE, function () {
	flush_rewrite_rules();
} );

/**
 * Settings -> Ameinar Site Setup: re-run page creation/template assignment
 * by hand (e.g. if a page's template got reset, or to create the pages
 * without reactivating the plugin).
 */
add_action( 'admin_menu', function () {
	add_options_page( 'Ameinar Site Setup', 'Ameinar Site Setup', 'manage_options', 'ameinar-site-setup', 'ameinar_render_setup_page' );
} );

function ameinar_render_setup_page() {
	if ( isset( $_POST['ameinar_setup_nonce'] ) && wp_verify_nonce( $_POST['ameinar_setup_nonce'], 'ameinar_setup' ) ) {
		ameinar_create_pages();
		echo '<div class="notice notice-success"><p>Ameinar pages created/updated.</p></div>';
	}
	$map = get_option( 'ameinar_page_ids', array() );
	echo '<div class="wrap"><h1>Ameinar Site Setup</h1>';
	echo '<p>Click the button below to create the 8 Ameinar pages (skipped for any that already exist) and assign each its template. Safe to run again at any time - it never deletes or overwrites an existing page\'s content.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'ameinar_setup', 'ameinar_setup_nonce' );
	submit_button( 'Create / Update Ameinar Pages' );
	echo '</form>';
	if ( $map ) {
		echo '<h2>Current pages</h2><ul>';
		foreach ( ameinar_pages_config() as $slug => $cfg ) {
			if ( ! empty( $map[ $slug ] ) ) {
				$edit_link = get_edit_post_link( $map[ $slug ] );
				$view_link = get_permalink( $map[ $slug ] );
				echo '<li><strong>' . esc_html( $cfg['title'] ) . '</strong> - <a href="' . esc_url( $edit_link ) . '">Edit</a> | <a href="' . esc_url( $view_link ) . '">View</a></li>';
			}
		}
		echo '</ul>';
	}
	echo '</div>';
}
