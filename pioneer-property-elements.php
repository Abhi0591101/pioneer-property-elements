<?php
/**
 * Plugin Name: Pioneer Property Elements
 * Description: Builder-independent real-estate project module for Pioneer Properties. Includes projects, city archives, M3M-inspired project cards, dynamic project details, SiteOrigin widgets, and PageLayer-compatible shortcodes.
 * Version: 1.2.1
 * Author: Codapion Technologies
 * Text Domain: pioneer-property-elements
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'PPE_VERSION', '1.2.1' );
define( 'PPE_FILE', __FILE__ );
define( 'PPE_PATH', plugin_dir_path( __FILE__ ) );
define( 'PPE_URL', plugin_dir_url( __FILE__ ) );

require_once PPE_PATH . 'includes/helpers.php';
require_once PPE_PATH . 'includes/class-ppe-post-types.php';
require_once PPE_PATH . 'includes/class-ppe-meta-boxes.php';
require_once PPE_PATH . 'includes/class-ppe-shortcodes.php';
require_once PPE_PATH . 'includes/class-ppe-siteorigin.php';

function ppe_bootstrap() {
    PPE_Post_Types::init();
    PPE_Meta_Boxes::init();
    PPE_Shortcodes::init();
    PPE_SiteOrigin::init();
}
add_action( 'plugins_loaded', 'ppe_bootstrap' );

function ppe_enqueue_assets() {
    if ( is_singular( 'pp_project' ) || is_tax( 'pp_city' ) || has_shortcode( get_post_field( 'post_content', get_queried_object_id() ), 'pioneer_project_grid' ) || has_shortcode( get_post_field( 'post_content', get_queried_object_id() ), 'pioneer_project_details' ) ) {
        wp_enqueue_style( 'ppe-frontend', PPE_URL . 'assets/css/frontend.css', array(), PPE_VERSION );
        wp_enqueue_script( 'ppe-frontend', PPE_URL . 'assets/js/frontend.js', array(), PPE_VERSION, true );
    }
}
add_action( 'wp_enqueue_scripts', 'ppe_enqueue_assets' );

function ppe_single_template( $template ) {
    if ( is_singular( 'pp_project' ) ) {
        $plugin_template = PPE_PATH . 'templates/single-pp_project.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }
    return $template;
}
add_filter( 'single_template', 'ppe_single_template' );

function ppe_taxonomy_template( $template ) {
    if ( is_tax( 'pp_city' ) ) {
        $plugin_template = PPE_PATH . 'templates/taxonomy-pp_city.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }
    return $template;
}
add_filter( 'taxonomy_template', 'ppe_taxonomy_template' );

function ppe_handle_request_visit() {
    if ( ! isset( $_POST['ppe_request_visit_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ppe_request_visit_nonce'] ) ), 'ppe_request_visit' ) ) {
        wp_die( esc_html__( 'Invalid request.', 'pioneer-property-elements' ) );
    }

    $project_id = isset( $_POST['project_id'] ) ? absint( $_POST['project_id'] ) : 0;
    $name       = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $project    = $project_id ? get_the_title( $project_id ) : '';

    if ( '' === $name || '' === $phone ) {
        wp_die( esc_html__( 'Name and phone are required.', 'pioneer-property-elements' ) );
    }

    $subject = sprintf( 'Request Visit: %s', $project ? $project : 'Project' );
    $message = "New site visit request\n\n";
    $message .= "Project: " . $project . "\n";
    $message .= "Name: " . $name . "\n";
    $message .= "Phone: " . $phone . "\n";
    $message .= "Email: " . $email . "\n";

    $headers = array();
    if ( $email ) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }
    wp_mail( get_option( 'admin_email' ), $subject, $message, $headers );

    $redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : home_url( '/' );
    $redirect = add_query_arg( 'ppe_visit', 'sent', $redirect );
    wp_safe_redirect( $redirect );
    exit;
}
add_action( 'admin_post_nopriv_ppe_request_visit', 'ppe_handle_request_visit' );
add_action( 'admin_post_ppe_request_visit', 'ppe_handle_request_visit' );

function ppe_activate() {
    PPE_Post_Types::register_post_type();
    PPE_Post_Types::register_taxonomy();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ppe_activate' );

function ppe_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ppe_deactivate' );
