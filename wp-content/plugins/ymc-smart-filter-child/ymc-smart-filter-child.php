<?php
/*
Plugin Name: YMC Smart Filter Child
Description: Overrides post-layout1.php safely
Version: 1.0
Author: Arun
*/

if (!defined('ABSPATH')) exit;

add_action('plugins_loaded', function() {
    // Full path to your custom layout
    $child_layout = plugin_dir_path(__FILE__) . 'includes/core/frontend/layouts/post/post-layout1.php';

    // Check if file exists
    if (file_exists($child_layout)) {
        // Override the original plugin file
        $original_layout = WP_PLUGIN_DIR . '/ymc-smart-filter/includes/core/frontend/layouts/post/post-layout1.php';
        
        // Rename the original layout temporarily (optional backup)
        if (!file_exists($original_layout . '.bak')) {
            copy($original_layout, $original_layout . '.bak');
        }

        // Replace original layout with child layout
        copy($child_layout, $original_layout);
    }
});