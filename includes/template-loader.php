<?php
if (!defined('ABSPATH')) exit;

/**
 * Use plugin template for single portfolio if theme doesn't provide one.
 */
function ppt_single_template($single) {
    if (is_singular('portfolio')) {
        $theme_template = locate_template(['single-portfolio.php']);
        if (!$theme_template) {
            return PPT_PLUGIN_DIR . 'templates/single-portfolio.php';
        }
    }
    return $single;
}
add_filter('single_template', 'ppt_single_template');
