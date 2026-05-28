<?php
// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

function arizer_custom_post_support()
{
    $labels = array(
    'name'               => _x('Support', 'post type general name'),
    'singular_name'      => _x('Support', 'post type singular name'),
    'add_new'            => _x('Add New', 'book'),
    'add_new_item'       => __('Add New Support'),
    'edit_item'          => __('Edit Support'),
    'new_item'           => __('New Support'),
    'all_items'          => __('All Supports'),
    'view_item'          => __('View Support'),
    'search_items'       => __('Search Supports'),
    'not_found'          => __('No supports found'),
    'not_found_in_trash' => __('No supports found in the Trash'),
    'parent_item_colon'  => '',
    'menu_name'          => 'Supports'
    );
    $args = array(
    'labels'        => $labels,
    'description'   => 'Holds our supports and support specific data',
    'public'        => true,
    'menu_position' => 5,
    'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
    'has_archive'   => false,
    'rewrite' => array('slug' => 'support','with_front' => true),
    );
    register_post_type('supports', $args);
}
add_action('init', 'arizer_custom_post_support');
