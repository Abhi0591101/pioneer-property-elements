<?php
if (! defined('ABSPATH')) {
    exit;
}

class PPE_Meta_Boxes
{
    private static $fields = array(
        'project_status'     => array('label' => 'Project Status', 'type' => 'text', 'placeholder' => 'Ready to Move / Under Construction'),
        'payment_plan'       => array('label' => 'Payment Plan', 'type' => 'text', 'placeholder' => '40:60 / Ready Property'),
        'price'              => array('label' => 'Price', 'type' => 'text', 'placeholder' => '₹70 Lacs - ₹8 Cr*'),
        'property_type'      => array('label' => 'Type', 'type' => 'text', 'placeholder' => 'Retail Shops & Restaurants'),
        'location'           => array('label' => 'Location', 'type' => 'text', 'placeholder' => 'Sector 113, Gurgaon'),
        'total_towers'       => array('label' => 'Total Towers', 'type' => 'text', 'placeholder' => 'Retail Blocks'),
        'total_floors'       => array('label' => 'Total Floors', 'type' => 'text', 'placeholder' => 'G+4 Floors'),
        'total_units'        => array('label' => 'Total Units', 'type' => 'text', 'placeholder' => 'Approx 250 Units'),
        'eoi_amount'         => array('label' => 'EOI Amount', 'type' => 'text', 'placeholder' => '₹5 Lakhs'),
        'rera_status'        => array('label' => 'RERA Status', 'type' => 'text', 'placeholder' => 'Registered'),
        'land_area'          => array('label' => 'Land Area', 'type' => 'text', 'placeholder' => 'Approx 3 Acres'),
        'request_visit_popup_id' => array('label' => 'Request Visit Popup ID', 'type' => 'number', 'placeholder' => 'e.g. 123'),
        'whatsapp_number'    => array('label' => 'WhatsApp Number', 'type' => 'text', 'placeholder' => '919876543210'),
    );

    public static function init()
    {
        add_action('add_meta_boxes', array(__CLASS__, 'add_meta_boxes'));
        add_action('save_post_pp_project', array(__CLASS__, 'save_meta'));
        add_action('admin_init', array(__CLASS__, 'maybe_migrate_legacy_intro'));
    }

    public static function add_meta_boxes()
    {
        add_meta_box(
            'ppe_project_details',
            __('Project Details', 'pioneer-property-elements'),
            array(__CLASS__, 'render_meta_box'),
            'pp_project',
            'normal',
            'high'
        );
    }

    public static function render_meta_box($post)
    {
        wp_nonce_field('ppe_save_project_meta', 'ppe_project_meta_nonce');
        echo '<div class="ppe-admin-grid">';
        foreach (self::$fields as $key => $field) {
            $value = get_post_meta($post->ID, '_ppe_' . $key, true);
            echo '<div class="ppe-admin-field">';
            echo '<label for="ppe_' . esc_attr($key) . '"><strong>' . esc_html($field['label']) . '</strong></label>';
            $placeholder = isset($field['placeholder']) ? $field['placeholder'] : '';
            $extra = ('number' === $field['type']) ? ' min="1" step="1" inputmode="numeric"' : '';
            echo '<input style="width:100%;margin-top:4px;padding:6px 10px;box-sizing:border-box;" type="' . esc_attr($field['type']) . '" id="ppe_' . esc_attr($key) . '" name="ppe_' . esc_attr($key) . '" value="' . esc_attr($value) . '" placeholder="' . esc_attr($placeholder) . '"' . $extra . '>';
            echo '</div>';
        }
        echo '</div>';
        echo '<style>
            .ppe-admin-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px 20px;
                padding: 10px 0;
            }
            .ppe-admin-field {
                margin: 0;
            }
            .ppe-admin-field label {
                display: block;
                margin-bottom: 2px;
                font-size: 13px;
                color: #23282d;
            }
            @media (max-width: 1200px) {
                .ppe-admin-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }
            @media (max-width: 782px) {
                .ppe-admin-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>';
    }

    public static function save_meta($post_id)
    {
        if (! isset($_POST['ppe_project_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ppe_project_meta_nonce'])), 'ppe_save_project_meta')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (! current_user_can('edit_post', $post_id)) {
            return;
        }

        foreach (self::$fields as $key => $field) {
            $input_key = 'ppe_' . $key;
            if (! isset($_POST[$input_key])) {
                continue;
            }
            $raw = wp_unslash($_POST[$input_key]);
            if ('url' === $field['type']) {
                $value = esc_url_raw($raw);
            } elseif ('number' === $field['type']) {
                $value = absint($raw);
            } else {
                $value = sanitize_text_field($raw);
            }
            update_post_meta($post_id, '_ppe_' . $key, $value);
        }
    }

    /**
     * Move the old plain-text Project Intro / Summary into post_content once,
     * but only when the project does not already have builder/editor content.
     * The legacy meta is intentionally retained as a safety backup.
     */
    public static function maybe_migrate_legacy_intro()
    {
        if (get_option('ppe_intro_builder_migration_120')) {
            return;
        }

        $project_ids = get_posts(
            array(
                'post_type'      => 'pp_project',
                'post_status'    => array('publish', 'draft', 'pending', 'private', 'future'),
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
            )
        );

        foreach ($project_ids as $project_id) {
            $legacy_intro = get_post_meta($project_id, '_ppe_project_intro', true);
            $content      = get_post_field('post_content', $project_id);

            if ($legacy_intro && '' === trim((string) $content)) {
                wp_update_post(
                    array(
                        'ID'           => $project_id,
                        'post_content' => wp_kses_post($legacy_intro),
                    )
                );
            }
        }

        update_option('ppe_intro_builder_migration_120', 1, false);
    }
}
