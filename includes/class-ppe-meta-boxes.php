<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PPE_Meta_Boxes {
    private static $fields = array(
        'project_intro'      => array( 'label' => 'Project Intro / Summary', 'type' => 'textarea' ),
        'project_status'     => array( 'label' => 'Project Status', 'type' => 'text', 'placeholder' => 'Ready to Move / Under Construction' ),
        'payment_plan'       => array( 'label' => 'Payment Plan', 'type' => 'text', 'placeholder' => '40:60 / Ready Property' ),
        'price'              => array( 'label' => 'Price', 'type' => 'text', 'placeholder' => '₹70 Lacs - ₹8 Cr*' ),
        'property_type'      => array( 'label' => 'Type', 'type' => 'text', 'placeholder' => 'Retail Shops & Restaurants' ),
        'location'           => array( 'label' => 'Location', 'type' => 'text', 'placeholder' => 'Sector 113, Gurgaon' ),
        'total_towers'       => array( 'label' => 'Total Towers', 'type' => 'text', 'placeholder' => 'Retail Blocks' ),
        'total_floors'       => array( 'label' => 'Total Floors', 'type' => 'text', 'placeholder' => 'G+4 Floors' ),
        'total_units'        => array( 'label' => 'Total Units', 'type' => 'text', 'placeholder' => 'Approx 250 Units' ),
        'eoi_amount'         => array( 'label' => 'EOI Amount', 'type' => 'text', 'placeholder' => '₹5 Lakhs' ),
        'rera_status'        => array( 'label' => 'RERA Status', 'type' => 'text', 'placeholder' => 'Registered' ),
        'land_area'          => array( 'label' => 'Land Area', 'type' => 'text', 'placeholder' => 'Approx 3 Acres' ),
        'request_visit_url'  => array( 'label' => 'Request Visit URL', 'type' => 'url', 'placeholder' => 'https://...' ),
        'whatsapp_number'    => array( 'label' => 'WhatsApp Number', 'type' => 'text', 'placeholder' => '919876543210' ),
    );

    public static function init() {
        add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
        add_action( 'save_post_pp_project', array( __CLASS__, 'save_meta' ) );
    }

    public static function add_meta_boxes() {
        add_meta_box(
            'ppe_project_details',
            __( 'Project Details', 'pioneer-property-elements' ),
            array( __CLASS__, 'render_meta_box' ),
            'pp_project',
            'normal',
            'high'
        );
    }

    public static function render_meta_box( $post ) {
        wp_nonce_field( 'ppe_save_project_meta', 'ppe_project_meta_nonce' );
        echo '<div class="ppe-admin-grid">';
        foreach ( self::$fields as $key => $field ) {
            $value = get_post_meta( $post->ID, '_ppe_' . $key, true );
            echo '<p class="ppe-admin-field">';
            echo '<label for="ppe_' . esc_attr( $key ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';
            if ( 'textarea' === $field['type'] ) {
                echo '<textarea style="width:100%;min-height:90px" id="ppe_' . esc_attr( $key ) . '" name="ppe_' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
            } else {
                $placeholder = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
                echo '<input style="width:100%" type="' . esc_attr( $field['type'] ) . '" id="ppe_' . esc_attr( $key ) . '" name="ppe_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $placeholder ) . '">';
            }
            echo '</p>';
        }
        echo '</div>';
        echo '<style>.ppe-admin-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 20px}.ppe-admin-field:first-child{grid-column:1/-1}@media(max-width:782px){.ppe-admin-grid{grid-template-columns:1fr}}</style>';
        echo '<p><em>' . esc_html__( 'Use the normal WordPress editor below this box for the builder-controlled content that appears underneath the fixed project information. SiteOrigin or PageLayer can manage that editor content.', 'pioneer-property-elements' ) . '</em></p>';
    }

    public static function save_meta( $post_id ) {
        if ( ! isset( $_POST['ppe_project_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ppe_project_meta_nonce'] ) ), 'ppe_save_project_meta' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        foreach ( self::$fields as $key => $field ) {
            $input_key = 'ppe_' . $key;
            if ( ! isset( $_POST[ $input_key ] ) ) {
                continue;
            }
            $raw = wp_unslash( $_POST[ $input_key ] );
            if ( 'textarea' === $field['type'] ) {
                $value = sanitize_textarea_field( $raw );
            } elseif ( 'url' === $field['type'] ) {
                $value = esc_url_raw( $raw );
            } else {
                $value = sanitize_text_field( $raw );
            }
            update_post_meta( $post_id, '_ppe_' . $key, $value );
        }
    }
}
