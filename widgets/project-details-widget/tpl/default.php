<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
wp_enqueue_style( 'ppe-frontend', PPE_URL . 'assets/css/frontend.css', array(), PPE_VERSION );
if ( is_singular( 'pp_project' ) ) {
    // Facts only. The project title is already rendered by the single-project template.
    echo ppe_render_project_facts( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
