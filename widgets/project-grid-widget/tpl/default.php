<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
wp_enqueue_style( 'ppe-frontend', PPE_URL . 'assets/css/frontend.css', array(), PPE_VERSION );
echo ppe_project_grid_html(
    array(
        'city'    => isset( $instance['city'] ) ? $instance['city'] : '',
        'limit'   => isset( $instance['limit'] ) ? absint( $instance['limit'] ) : 8,
        'columns' => isset( $instance['columns'] ) ? absint( $instance['columns'] ) : 4,
    )
); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
