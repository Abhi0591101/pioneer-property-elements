<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Pioneer_Project_Grid_Widget extends SiteOrigin_Widget {
    public function __construct() {
        parent::__construct(
            'pioneer-project-grid-widget',
            __( 'Pioneer Project Grid', 'pioneer-property-elements' ),
            array(
                'description' => __( 'Display Pioneer projects in a responsive card grid.', 'pioneer-property-elements' ),
            ),
            array(),
            array(
                'city' => array(
                    'type'        => 'text',
                    'label'       => __( 'City slug', 'pioneer-property-elements' ),
                    'description' => __( 'Example: jhansi. Leave blank for all cities.', 'pioneer-property-elements' ),
                ),
                'limit' => array(
                    'type'    => 'number',
                    'label'   => __( 'Number of projects', 'pioneer-property-elements' ),
                    'default' => 8,
                ),
                'columns' => array(
                    'type'    => 'select',
                    'label'   => __( 'Columns', 'pioneer-property-elements' ),
                    'default' => '4',
                    'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
                ),
            ),
            PPE_PATH . 'widgets/project-grid-widget'
        );
    }

    public function get_template_name( $instance ) {
        return 'default';
    }

    public function get_style_name( $instance ) {
        return false;
    }
}
siteorigin_widget_register( 'pioneer-project-grid-widget', __FILE__, 'Pioneer_Project_Grid_Widget' );
