<?php
if (!defined('ABSPATH')) exit;

function ppt_register_portfolio_cpt_and_taxonomies() {
    // Labels for CPT
    $labels = [
        'name'                  => __('Portfolio', 'portfolio-post-type'),
        'singular_name'         => __('Portfolio Item', 'portfolio-post-type'),
        'menu_name'             => __('Portfolio', 'portfolio-post-type'),
        'name_admin_bar'        => __('Portfolio Item', 'portfolio-post-type'),
        'add_new'               => __('Add New', 'portfolio-post-type'),
        'add_new_item'          => __('Add New Project', 'portfolio-post-type'),
        'new_item'              => __('New Project', 'portfolio-post-type'),
        'edit_item'             => __('Edit Project', 'portfolio-post-type'),
        'view_item'             => __('View Project', 'portfolio-post-type'),
        'all_items'             => __('All Portfolio Items', 'portfolio-post-type'),
        'search_items'          => __('Search Portfolio', 'portfolio-post-type'),
        'not_found'             => __('No portfolio items found.', 'portfolio-post-type'),
        'not_found_in_trash'    => __('No portfolio items found in Trash.', 'portfolio-post-type'),
    ];

    register_post_type('portfolio', [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-portfolio',
        'show_in_rest'       => true, // Gutenberg/REST
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'rewrite'            => ['slug' => 'portfolio', 'with_front' => true],
        'capability_type'    => 'post', // Use default post capabilities
        'map_meta_cap'       => true,
    ]);

    // Project Type (hierarchical like categories)
    register_taxonomy('project_type', ['portfolio'], [
        'labels' => [
            'name'          => __('Project Type', 'portfolio-post-type'),
            'singular_name' => __('Project Type', 'portfolio-post-type'),
        ],
        'hierarchical'  => true,
        'public'        => true,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'project-type'],
    ]);

    // Technology Used (non-hierarchical like tags)
    register_taxonomy('technology_used', ['portfolio'], [
        'labels' => [
            'name'          => __('Technology Used', 'portfolio-post-type'),
            'singular_name' => __('Technology', 'portfolio-post-type'),
        ],
        'hierarchical'  => false,
        'public'        => true,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'technology'],
    ]);
}
add_action('init', 'ppt_register_portfolio_cpt_and_taxonomies');
