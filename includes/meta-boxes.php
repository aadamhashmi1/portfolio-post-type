<?php
if (!defined('ABSPATH')) exit;

/**
 * Add meta box for Project Details.
 */
function ppt_add_portfolio_meta_box() {
    add_meta_box(
        'ppt_portfolio_details',
        __('Project Details', 'portfolio-post-type'),
        'ppt_portfolio_meta_box_callback',
        'portfolio',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ppt_add_portfolio_meta_box');

/**
 * Render the meta box fields.
 */
function ppt_portfolio_meta_box_callback($post) {
    // Nonce field for security
    wp_nonce_field('ppt_portfolio_meta_nonce', 'ppt_portfolio_meta_nonce_field');

    $project_url = get_post_meta($post->ID, '_ppt_project_url', true);
    $client_name = get_post_meta($post->ID, '_ppt_client_name', true);
    $completion  = get_post_meta($post->ID, '_ppt_completion_date', true);
    ?>
    <p>
        <label for="ppt_project_url"><strong><?php _e('Project URL', 'portfolio-post-type'); ?></strong></label><br>
        <input type="url" id="ppt_project_url" name="ppt_project_url" value="<?php echo esc_attr($project_url); ?>" class="widefat" placeholder="https://example.com">
    </p>
    <p>
        <label for="ppt_client_name"><strong><?php _e('Client Name', 'portfolio-post-type'); ?></strong></label><br>
        <input type="text" id="ppt_client_name" name="ppt_client_name" value="<?php echo esc_attr($client_name); ?>" class="widefat" placeholder="Acme Inc.">
    </p>
    <p>
        <label for="ppt_completion_date"><strong><?php _e('Project Completion Date', 'portfolio-post-type'); ?></strong></label><br>
        <input type="date" id="ppt_completion_date" name="ppt_completion_date" value="<?php echo esc_attr($completion); ?>">
        <small><?php _e('Format: YYYY-MM-DD', 'portfolio-post-type'); ?></small>
    </p>
    <?php
}

/**
 * Save meta box data securely.
 */
function ppt_save_portfolio_meta($post_id) {
    // Check nonce
    if (!isset($_POST['ppt_portfolio_meta_nonce_field']) ||
        !wp_verify_nonce($_POST['ppt_portfolio_meta_nonce_field'], 'ppt_portfolio_meta_nonce')) {
        return;
    }

    // Autosave/revision check
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;

    // Permissions
    if (!current_user_can('edit_post', $post_id)) return;

    // Sanitize and save fields
    $project_url = isset($_POST['ppt_project_url']) ? esc_url_raw($_POST['ppt_project_url']) : '';
    $client_name = isset($_POST['ppt_client_name']) ? sanitize_text_field($_POST['ppt_client_name']) : '';
    $completion  = isset($_POST['ppt_completion_date']) ? sanitize_text_field($_POST['ppt_completion_date']) : '';

    // Validate date format (YYYY-MM-DD)
    if ($completion && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $completion)) {
        $completion = ''; // discard invalid date
    }

    update_post_meta($post_id, '_ppt_project_url', $project_url);
    update_post_meta($post_id, '_ppt_client_name', $client_name);
    update_post_meta($post_id, '_ppt_completion_date', $completion);
}
add_action('save_post_portfolio', 'ppt_save_portfolio_meta');
