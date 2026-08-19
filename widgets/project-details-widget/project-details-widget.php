<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Pioneer_Project_Details_Widget extends SiteOrigin_Widget {
    public function __construct() {
        parent::__construct(
            'pioneer-project-details-widget',
            __( 'Pioneer Project Details', 'pioneer-property-elements' ),
            array(
                'description' => __( 'Display the fixed project detail section on a project page.', 'pioneer-property-elements' ),
            ),
            array(),
            array(),
            PPE_PATH . 'widgets/project-details-widget'
        );
    }

    public function get_template_name( $instance ) {
        return 'default';
    }

    public function get_style_name( $instance ) {
        return false;
    }
}
siteorigin_widget_register( 'pioneer-project-details-widget', __FILE__, 'Pioneer_Project_Details_Widget' );
