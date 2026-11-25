<?php
/**
 * Shared site header (logo, nav, phone, Get in Touch button).
 * Call ameinar_header( $active_slug ) from a page template.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ameinar_header( $active_slug = '' ) {
	?>
                    <header id="header">
    <div class="wdt-elementor-container-fluid"><div id="header-18" class="wdt-header-tpl header-18">		<div data-elementor-type="wp-post" data-elementor-id="18" class="elementor elementor-18" data-elementor-settings="{&quot;ha_cmc_init_switcher&quot;:&quot;no&quot;}" data-elementor-post-type="wdt_headers">
						<div class="elementor-section elementor-top-section elementor-element elementor-element-d5cba64 elementor-section-content-middle wdt-section-wrap-col wdt-dark-bg elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="d5cba64" data-element_type="section" data-e-type="section">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-c406c03" data-id="c406c03" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-c047a1a elementor-widget elementor-widget-wdt-logo" data-id="c047a1a" data-element_type="widget" data-e-type="widget" data-widget_type="wdt-logo.default">
				<div class="elementor-widget-container">
					<div id="goat-c047a1a" class="wdt-logo-container">  <a href="<?php echo esc_url( ameinar_url( 'home' ) ); ?>" rel="home"><img width="2560" height="768" src="<?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-scaled.png" class="attachment-full size-full" alt="Ameinar" decoding="async" srcset="<?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-scaled.png 2560w, <?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-300x90.png 300w, <?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-1024x307.png 1024w, <?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-768x230.png 768w, <?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-1536x461.png 1536w, <?php echo esc_url( AMEINAR_ASSETS_URL ); ?>assets/wp-content/uploads/2025/07/Ameinar-Logo-2048x614.png 2048w" sizes="(max-width: 2560px) 100vw, 2560px" /></a></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-498f509 elementor-hidden-tablet_extra elementor-hidden-tablet elementor-hidden-mobile_extra elementor-hidden-mobile" data-id="498f509" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-b89fd06 elementor-align-center elementor-widget elementor-widget-wdt-header-menu" data-id="b89fd06" data-element_type="widget" data-e-type="widget" data-widget_type="wdt-header-menu.default">
				<div class="elementor-widget-container">
					<div class="wdt-header-menu" data-menu="16"><div class="menu-container"><ul id="menu-header-3" class="wdt-primary-nav " data-menu="16"> <li class="close-nav"><a href="javascript:void(0);"></a></li> <?php echo ameinar_render_nav_items( $active_slug ); ?> </ul> <div class="sub-menu-overlay"></div></div><div class="mobile-nav-container mobile-nav-offcanvas-right" data-menu="16"><a href="#" class="menu-trigger menu-trigger-icon" data-menu="16"><i></i><span>Menu</span></a><div class="mobile-menu" data-menu="16"></div><div class="overlay"></div></div></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-6c3e833 wdt-overflow-hidden" data-id="6c3e833" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6603336 wdt-custom-header-icon-box-for-contact elementor-widget__width-auto elementor-widget-tablet_extra__width-auto elementor-hidden-mobile elementor-widget elementor-widget-wdt-icon-box" data-id="6603336" data-element_type="widget" data-e-type="widget" data-widget_type="wdt-icon-box.default">
				<div class="elementor-widget-container">
					<div class="wdt-icon-box-holder wdt-content-item-holder wdt-column-holder wdt-rc-template-custom-template" id="wdt-icon-box-6603336"><div class="wdt-content-item"><div class="wdt-content-media-group"><div class="wdt-content-icon-wrapper"><div class="wdt-content-icon"><span><i><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 200" style="enable-background:new 0 0 200 200;" xml:space="preserve">	<style type="text/css">	.circel-calls{fill:none;stroke:currentColor;stroke-width:8;stroke-miterlimit:10;}	</style>	<g>		<path d="M125.1,159.2c-17.1,0-38.2-10.7-55.9-28.4c-18.5-18.6-29.4-40.9-28.3-58.3c0.6-9.3,4.6-17.1,11.5-22.4  c4-2.9,8.7-4.8,13.4-5.4c2-0.2,3.8,0.2,5.5,1.1c1.6,0.9,2.9,2.3,3.7,4l11.1,23.8c0.8,1.6,0.9,3.5,0.5,5.2s-1.5,3.3-2.9,4.3  C82.4,84,81.2,85,80,86c-1.6,1.3-2.7,3.2-3,5.3c-0.3,2.1,0.1,4.2,1.1,6c6.4,10,14.8,18.3,24.9,24.8c1.7,1,3.8,1.4,5.9,1.1  c2.1-0.4,3.9-1.4,5.2-3c1-1.2,2-2.5,2.9-3.7c1.1-1.4,2.6-2.5,4.4-2.9c1.7-0.4,3.6-0.3,5.2,0.5l23.8,11.1c1.7,0.8,3.1,2.1,4,3.7  s1.3,3.5,1.1,5.3c-0.7,4.9-2.6,9.5-5.4,13.5l-0.1,0.1c-5.4,6.9-13.2,10.9-22.5,11.5C126.7,159.2,125.9,159.2,125.1,159.2z   M66.9,52.3L66.9,52.3c-3.5,0.5-6.9,1.9-9.9,4c-5.1,3.9-7.9,9.6-8.4,16.7c-0.9,15,9.3,35.6,26,52.3s37.3,26.9,52.3,26  c7.1-0.4,12.7-3.3,16.8-8.5c2.1-2.9,3.4-6.3,3.9-9.8c0-0.1,0-0.3-0.2-0.5c-0.1-0.2-0.3-0.4-0.5-0.5l-23.8-11.1  c-1.1,1.4-2.1,2.7-3.2,4c-2.5,3-6,5.1-9.9,5.7c-3.9,0.7-7.9-0.1-11.3-2.1c-11.1-7.1-20.3-16.3-27.4-27.3c-2.1-3.5-2.9-7.5-2.2-11.4  c0.7-3.9,2.7-7.4,5.7-9.9c1.3-1.1,2.6-2.2,4-3.2L68,53c-0.1-0.2-0.3-0.4-0.5-0.5S67.1,52.3,66.9,52.3z"></path>		<path class="circel-calls" d="M194.5,100c0,52.2-42.3,94.5-94.5,94.5S5.5,152.2,5.5,100S47.8,5.5,100,5.5S194.5,47.8,194.5,100z"></path>	</g></svg></i></span></div></div><div class="wdt-content-elements-group wdt-media-group "><div class="wdt-content-subtitle">Support Center</div><div class="wdt-content-title"><h5><a href="tel:5895413589" target="_blank" rel="nofollow" >+91 94432 48492</a></h5></div></div></div></div></div>				</div>
				</div>
				<a href="<?php echo esc_url( ameinar_url( 'contact-us' ) ); ?>" class="ameinar-cta-btn ameinar-cta-btn--filled ameinar-nav-cta">Get in Touch <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a>
				<div class="elementor-element elementor-element-1190b43 elementor-widget-tablet_extra__width-auto elementor-hidden-desktop elementor-hidden-laptop elementor-widget elementor-widget-wdt-header-menu" data-id="1190b43" data-element_type="widget" data-e-type="widget" data-widget_type="wdt-header-menu.default">
				<div class="elementor-widget-container">
					<div class="wdt-header-menu" data-menu="16"><div class="menu-container"><ul id="menu-header-4" class="wdt-primary-nav " data-menu="16"> <li class="close-nav"><a href="javascript:void(0);"></a></li> <?php echo ameinar_render_nav_items( $active_slug ); ?> </ul> <div class="sub-menu-overlay"></div></div><div class="mobile-nav-container mobile-nav-offcanvas-right" data-menu="16"><a href="#" class="menu-trigger menu-trigger-icon" data-menu="16"><i></i><span>Menu</span></a><div class="mobile-menu" data-menu="16"></div><div class="overlay"></div></div></div>				</div>
				</div>
					</div>
		</div>
					</div>
			</div>
				</div>
		</div></div></header>                <!-- **Header - End ** -->
	<?php
}
