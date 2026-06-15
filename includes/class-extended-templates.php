<?php
/**
 * Extended Templates for Provice Page Builder
 */

class Provice_PB_Extended_Templates {
    
    public static function get_saas_landing_template() {
        return array(
            'id' => 'saas_landing',
            'name' => 'SaaS Landing',
            'category' => 'business',
            'description' => 'Complete SaaS product landing page',
            'preview' => PROVICE_PB_URL . 'assets/templates/saas-landing.png',
            'content' => array(
                array(
                    'type' => 'section',
                    'props' => array(
                        'bg_color' => '#0f172a',
                        'padding' => '100 20',
                        'min_height' => '600',
                    ),
                    'children' => array(
                        array(
                            'type' => 'heading',
                            'props' => array(
                                'text' => 'Your Business Starts Here',
                                'level' => 'h1',
                                'color' => '#ffffff',
                                'size' => '56',
                                'alignment' => 'center',
                            ),
                        ),
                        array(
                            'type' => 'paragraph',
                            'props' => array(
                                'text' => 'Build, scale, and grow your business with our cutting-edge platform',
                                'color' => '#cbd5e1',
                                'size' => '20',
                                'alignment' => 'center',
                            ),
                        ),
                        array(
                            'type' => 'button',
                            'props' => array(
                                'text' => 'Start Free Trial',
                                'bg_color' => '#007bff',
                                'text_color' => '#ffffff',
                                'padding' => '15 40',
                                'alignment' => 'center',
                            ),
                        ),
                    ),
                ),
            ),
        );
    }

    public static function get_portfolio_template() {
        return array(
            'id' => 'portfolio',
            'name' => 'Portfolio',
            'category' => 'personal',
            'description' => 'Creative portfolio showcase',
            'preview' => PROVICE_PB_URL . 'assets/templates/portfolio.png',
            'content' => array(),
        );
    }

    public static function get_blog_listing_template() {
        return array(
            'id' => 'blog_listing',
            'name' => 'Blog Listing',
            'category' => 'content',
            'description' => 'Blog posts grid layout',
            'preview' => PROVICE_PB_URL . 'assets/templates/blog-listing.png',
            'content' => array(),
        );
    }

    public static function get_service_template() {
        return array(
            'id' => 'service',
            'name' => 'Service Page',
            'category' => 'business',
            'description' => 'Service/product detail page',
            'preview' => PROVICE_PB_URL . 'assets/templates/service.png',
            'content' => array(),
        );
    }

    public static function get_faq_template() {
        return array(
            'id' => 'faq',
            'name' => 'FAQ',
            'category' => 'content',
            'description' => 'Frequently asked questions page',
            'preview' => PROVICE_PB_URL . 'assets/templates/faq.png',
            'content' => array(),
        );
    }

    public static function get_event_template() {
        return array(
            'id' => 'event',
            'name' => 'Event Page',
            'category' => 'business',
            'description' => 'Event details and registration',
            'preview' => PROVICE_PB_URL . 'assets/templates/event.png',
            'content' => array(),
        );
    }

    public static function get_testimonials_template() {
        return array(
            'id' => 'testimonials',
            'name' => 'Testimonials',
            'category' => 'social',
            'description' => 'Customer testimonials showcase',
            'preview' => PROVICE_PB_URL . 'assets/templates/testimonials.png',
            'content' => array(),
        );
    }

    public static function get_team_template() {
        return array(
            'id' => 'team_page',
            'name' => 'Team Page',
            'category' => 'business',
            'description' => 'Company team showcase',
            'preview' => PROVICE_PB_URL . 'assets/templates/team.png',
            'content' => array(),
        );
    }
}

if ( ! function_exists( 'provice_pb_register_extended_templates' ) ) {
    function provice_pb_register_extended_templates() {
        $templates = array(
            Provice_PB_Extended_Templates::get_saas_landing_template(),
            Provice_PB_Extended_Templates::get_portfolio_template(),
            Provice_PB_Extended_Templates::get_blog_listing_template(),
            Provice_PB_Extended_Templates::get_service_template(),
            Provice_PB_Extended_Templates::get_faq_template(),
            Provice_PB_Extended_Templates::get_event_template(),
            Provice_PB_Extended_Templates::get_testimonials_template(),
            Provice_PB_Extended_Templates::get_team_template(),
        );
        
        return apply_filters( 'provice_pb_extended_templates', $templates );
    }
}
