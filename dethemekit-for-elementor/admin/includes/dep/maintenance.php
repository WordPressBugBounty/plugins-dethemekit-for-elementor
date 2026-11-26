<?php

if( ! defined( 'ABSPATH' ) ) exit; //Exit if accessed directly

/**
 *
 *  Fire the rollback function
 * 
*/
function post_dethemekit_addons_rollback() {
    
    check_admin_referer( 'dethemekit_addons_rollback' );

    // [Security patch 2026-11-24] Missing authorization: only users who can update plugins may roll back.
    if ( ! current_user_can( 'update_plugins' ) ) {
        wp_die( esc_html__( 'Sorry, you are not allowed to roll back this plugin.', 'dethemekit-for-elementor' ), '', array( 'response' => 403 ) );
    }

    $plugin_slug = basename( DETHEMEKIT_ADDONS_FILE, '.php' );
    
    $da_rollback = new DA_Rollback(
        [
            'version' => DETHEMEKIT_ADDONS_STABLE_VERSION,
            'plugin_name' => DETHEMEKIT_ADDONS_BASENAME,
            'plugin_slug' => $plugin_slug,
            'package_url' => sprintf( 'https://downloads.wordpress.org/plugin/%s.%s.zip', $plugin_slug, DETHEMEKIT_ADDONS_STABLE_VERSION ),
        ]
    );

    $da_rollback->run();

    wp_die(
        '', __( 'Rollback to Previous Version', 'dethemekit-for-elementor' ), [
        'response' => 200,
        ]
    );
}

