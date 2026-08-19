<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PPE_Post_Types {
    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_post_type' ) );
        add_action( 'init', array( __CLASS__, 'register_taxonomy' ) );
    }

    public static function register_post_type() {
        $labels = array(
            'name'               => __( 'Projects', 'pioneer-property-elements' ),
            'singular_name'      => __( 'Project', 'pioneer-property-elements' ),
            'menu_name'          => __( 'Projects', 'pioneer-property-elements' ),
            'add_new'            => __( 'Add New', 'pioneer-property-elements' ),
            'add_new_item'       => __( 'Add New Project', 'pioneer-property-elements' ),
            'edit_item'          => __( 'Edit Project', 'pioneer-property-elements' ),
            'new_item'           => __( 'New Project', 'pioneer-property-elements' ),
            'view_item'          => __( 'View Project', 'pioneer-property-elements' ),
            'search_items'       => __( 'Search Projects', 'pioneer-property-elements' ),
            'not_found'          => __( 'No projects found.', 'pioneer-property-elements' ),
            'not_found_in_trash' => __( 'No projects found in Trash.', 'pioneer-property-elements' ),
        );

        register_post_type(
            'pp_project',
            array(
                'labels'             => $labels,
                'public'             => true,
                'show_ui'            => true,
                'show_in_menu'       => true,
                'show_in_rest'       => true,
                'menu_icon'          => 'dashicons-building',
                'supports'           => array( 'title', 'editor', 'thumbnail' ),
                'has_archive'        => true,
                'rewrite'            => array( 'slug' => 'project', 'with_front' => false ),
                'publicly_queryable' => true,
                'exclude_from_search'=> false,
            )
        );
    }

    public static function register_taxonomy() {
        $labels = array(
            'name'          => __( 'Cities', 'pioneer-property-elements' ),
            'singular_name' => __( 'City', 'pioneer-property-elements' ),
            'search_items'  => __( 'Search Cities', 'pioneer-property-elements' ),
            'all_items'     => __( 'All Cities', 'pioneer-property-elements' ),
            'edit_item'     => __( 'Edit City', 'pioneer-property-elements' ),
            'update_item'   => __( 'Update City', 'pioneer-property-elements' ),
            'add_new_item'  => __( 'Add New City', 'pioneer-property-elements' ),
            'new_item_name' => __( 'New City Name', 'pioneer-property-elements' ),
            'menu_name'     => __( 'Cities', 'pioneer-property-elements' ),
        );

        register_taxonomy(
            'pp_city',
            array( 'pp_project' ),
            array(
                'labels'            => $labels,
                'hierarchical'      => true,
                'public'            => true,
                'show_ui'           => true,
                'show_admin_column' => true,
                'show_in_rest'      => true,
                'rewrite'           => array( 'slug' => 'city', 'with_front' => false ),
            )
        );
    }
}
