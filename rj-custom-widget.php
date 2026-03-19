<?php
/**
 * Plugin Name: Rj Widget
 * Plugin URI:  https://example.com/custom-elementor-widget
 * Description: Just a simple demo widget
 * Version:     1.0.0
 * Author:      Ranjit Maharjan
 * Author URI:  https://portfolio-in-react-iota-three.vercel.app/
 * Text Domain: custom-elementor-widget
 */

if (!defined('ABSPATH')) exit;

// Add custom category
add_action('elementor/elements/categories_registered', function($elements_manager){
    $elements_manager->add_category(
        'custom-category',
        [
            'title' => 'Rj Custom Widgets',
            'icon' => 'fa fa-plug',
        ]
    );
});

// Register Widget
function register_custom_widget($widgets_manager) {
    require_once(__DIR__ . '/widgets/rj-widget.php');
    $widgets_manager->register(new Rj_Widget());
}
add_action('elementor/widgets/widgets_registered', 'register_custom_widget');

// Register Scripts
function register_widget_assets() {
    wp_register_script(
        'rj-custom-widget-js',
        plugins_url('/assets/js/script.js', __FILE__),
        ['jquery'],
        false,
        true
    );

    wp_register_style(
        'rj-custom-widget-css',
        plugins_url('/assets/css/style.css', __FILE__)
    );
}
add_action('wp_enqueue_scripts', 'register_widget_assets');