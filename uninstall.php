<?php
/**
 * Uninstall script for Category Grid Builder
 * 
 * This file is executed when the plugin is deleted from WordPress admin.
 * It cleans up all plugin data from the database.
 */

// Prevent direct access
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Define constants
define('CGB_CPT', 'zl_catgrid');
define('CGB_META', 'zl_catgrid_meta');

/**
 * Clean up plugin data
 */
function cgb_cleanup_data() {
    global $wpdb;
    
    // Delete all grid posts
    $posts = get_posts([
        'post_type'      => CGB_CPT,
        'post_status'    => 'any',
        'numberposts'    => -1,
        'fields'         => 'ids'
    ]);
    
    foreach ($posts as $post_id) {
        wp_delete_post($post_id, true);
    }
    
    // Clean up any remaining meta data
    $wpdb->delete(
        $wpdb->postmeta,
        ['meta_key' => CGB_META],
        ['%s']
    );
    
    // Remove any orphaned meta data
    $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE post_id NOT IN (SELECT ID FROM {$wpdb->posts})");
    
    // Clean up options (if any were added in future versions)
    delete_option('cgb_version');
    delete_option('cgb_settings');
    
    // Clear any cached data
    wp_cache_flush();
}

// Only run cleanup if this is a complete uninstall
if (defined('WP_UNINSTALL_PLUGIN')) {
    cgb_cleanup_data();
}
