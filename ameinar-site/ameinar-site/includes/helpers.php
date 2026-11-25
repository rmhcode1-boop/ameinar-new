<?php
/**
 * Shared helpers used by the header/footer includes and every page template.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Slug => WP Page ID, populated on activation (see ameinar_create_pages()).
 * Falls back to /slug/ if a page hasn't been created/mapped yet, so templates
 * never fatal even before setup runs.
 */
function ameinar_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$map = get_option( 'ameinar_page_ids', array() );
	if ( ! empty( $map[ $slug ] ) ) {
		$permalink = get_permalink( $map[ $slug ] );
		if ( $permalink ) {
			return $permalink;
		}
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * The site's 4 main nav items (Home, About Us, Services, Contact Us) - the
 * same 4 links that appear in the navbar on every page of the original site.
 * The 4 individual service pages (Global Sourcing, etc.) are not in the nav
 * there either - they're reachable by direct link, same as before.
 */
function ameinar_nav_items() {
	return array(
		array(
			'slug'       => 'home',
			'label'      => 'Home',
			'base_class' => 'menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-3097 menu-item-depth-0',
			'page_item'  => false,
		),
		array(
			'slug'       => 'about-us',
			'label'      => 'About Us',
			'base_class' => 'menu-item menu-item-type-post_type menu-item-object-page menu-item-2286 menu-item-depth-0',
			'page_item'  => true,
		),
		array(
			'slug'       => 'services',
			'label'      => 'Services',
			'base_class' => 'menu-item menu-item-type-custom menu-item-object-custom menu-item-services menu-item-depth-0',
			'page_item'  => false,
		),
		array(
			'slug'       => 'contact-us',
			'label'      => 'Contact Us',
			'base_class' => 'menu-item menu-item-type-post_type menu-item-object-page menu-item-2287 menu-item-depth-0',
			'page_item'  => true,
		),
	);
}

function ameinar_render_nav_items( $active_slug ) {
	$out = '';
	foreach ( ameinar_nav_items() as $item ) {
		$is_current = ( $item['slug'] === $active_slug );
		$class      = $item['base_class'];
		if ( $is_current ) {
			$class = str_replace( 'menu-item ', 'menu-item current-menu-item ', $class );
			if ( $item['page_item'] ) {
				$class = str_replace( 'menu-item-object-page', 'menu-item-object-page page_item current_page_item', $class );
			}
		}
		$url          = ameinar_url( $item['slug'] );
		$current_attr = $is_current ? ' aria-current="page"' : '';
		$out         .= '<li class="' . esc_attr( $class ) . '"><a href="' . esc_url( $url ) . '"' . $current_attr . '><span data-text="' . esc_attr( $item['label'] ) . '">' . esc_html( $item['label'] ) . '</span></a></li>' . "\n";
	}
	return $out;
}
