<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PPE_Shortcodes {
    public static function init() {
        add_shortcode( 'pioneer_project_grid', array( __CLASS__, 'project_grid' ) );
        add_shortcode( 'pioneer_project_details', array( __CLASS__, 'project_details' ) );
    }

    public static function project_grid( $atts ) {
        $atts = shortcode_atts(
            array(
                'city'    => '',
                'limit'   => 8,
                'columns' => 4,
            ),
            $atts,
            'pioneer_project_grid'
        );

        wp_enqueue_style( 'ppe-frontend', PPE_URL . 'assets/css/frontend.css', array(), PPE_VERSION );
        return ppe_project_grid_html( $atts );
    }

    public static function project_details() {
        if ( ! is_singular( 'pp_project' ) ) {
            return '';
        }
        wp_enqueue_style( 'ppe-frontend', PPE_URL . 'assets/css/frontend.css', array(), PPE_VERSION );
        return ppe_render_project_details( get_the_ID() );
    }
}
