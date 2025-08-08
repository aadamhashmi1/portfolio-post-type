<?php
/**
 * Plugin Name: Portfolio Post Type
 * Description: Registers a Portfolio custom post type with taxonomies and custom fields, plus a single template.
 * Version: 1.0.0
 * Author: Aadam Hashmi
 * Text Domain: portfolio-post-type
 */

if (!defined('ABSPATH')) exit; // Exit if accessed directly

define('PPT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PPT_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once PPT_PLUGIN_DIR . 'includes/cpt-taxonomies.php';
require_once PPT_PLUGIN_DIR . 'includes/meta-boxes.php';
require_once PPT_PLUGIN_DIR . 'includes/template-loader.php';

/**
 * Enqueue minimal CSS on single portfolio and archive (optional).
 */
function ppt_enqueue_styles() {
    if (is_singular('portfolio') || is_post_type_archive('portfolio')) {
        wp_enqueue_style('ppt-style', PPT_PLUGIN_URL . 'assets/css/style.css', [], '1.0.0');
    }
}
add_action('wp_enqueue_scripts', 'ppt_enqueue_styles');

/**
 * Flush rewrite rules on activation to register CPT slugs.
 */
function ppt_activate() {
    ppt_register_portfolio_cpt_and_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'ppt_activate');

/**
 * Flush rewrite rules on deactivation (cleanup).
 */
function ppt_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'ppt_deactivate');
