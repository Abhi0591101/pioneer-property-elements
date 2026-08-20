<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ppe_meta( $post_id, $key ) {
    return get_post_meta( $post_id, '_ppe_' . $key, true );
}

function ppe_get_whatsapp_url( $post_id ) {
    $number = preg_replace( '/\D+/', '', (string) ppe_meta( $post_id, 'whatsapp_number' ) );
    if ( ! $number ) {
        return '';
    }
    $message = rawurlencode( sprintf( 'I am interested in %s', get_the_title( $post_id ) ) );
    return 'https://wa.me/' . $number . '?text=' . $message;
}

function ppe_whatsapp_icon() {
    return '<svg class="ppe-wa-icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.04 3C8.87 3 3.04 8.82 3.04 15.98c0 2.29.6 4.53 1.74 6.5L3 29l6.68-1.75a12.95 12.95 0 0 0 6.35 1.62h.01c7.16 0 12.98-5.83 12.98-12.99C29.02 8.82 23.2 3 16.04 3Zm0 23.68h-.01a10.76 10.76 0 0 1-5.49-1.5l-.39-.23-3.96 1.04 1.06-3.86-.25-.4a10.73 10.73 0 0 1-1.66-5.75c0-5.9 4.8-10.7 10.71-10.7 5.9 0 10.7 4.8 10.7 10.7 0 5.9-4.81 10.7-10.71 10.7Zm5.87-8.01c-.32-.16-1.9-.94-2.19-1.05-.29-.11-.51-.16-.72.16-.21.32-.83 1.05-1.02 1.27-.19.21-.37.24-.69.08-.32-.16-1.36-.5-2.58-1.59-.95-.85-1.6-1.9-1.79-2.22-.19-.32-.02-.5.14-.66.15-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.74-.99-2.38-.26-.63-.53-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66 0 1.57 1.15 3.09 1.31 3.3.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.83.68.77.24 1.46.21 2.01.13.61-.09 1.9-.77 2.17-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37Z"/></svg>';
}

function ppe_render_project_card( $post_id ) {
    $status      = ppe_meta( $post_id, 'project_status' );
    $payment     = ppe_meta( $post_id, 'payment_plan' );
    $price       = ppe_meta( $post_id, 'price' );
    $type        = ppe_meta( $post_id, 'property_type' );
    $location    = ppe_meta( $post_id, 'location' );
    $popup_id    = absint( ppe_meta( $post_id, 'request_visit_popup_id' ) );
    $whatsapp    = ppe_get_whatsapp_url( $post_id );
    $permalink   = get_permalink( $post_id );
    $title       = get_the_title( $post_id );

    ob_start();
    ?>
    <article class="ppe-project-card camels_box" itemscope="" itemprop="itemListElement" itemtype="https://schema.org/ListItem">
        <div class="ppe-card-image-wrap camelliass">
            <div class="camels_img">
                <?php if ( ! empty( $status ) ) : ?>
                    <div class="ppe-card-status status-badge status-under_construction"><?php echo esc_html( $status ); ?></div>
                <?php endif; ?>
                <?php if ( ! empty( $payment ) ) : ?>
                    <div class="ppe-card-payment payment-ribbon"><?php echo esc_html( sprintf( 'Payment Plan: %s', $payment ) ); ?></div>
                <?php endif; ?>
                <a href="<?php echo esc_url( $permalink ); ?>" class="ppe-card-image-link" itemprop="url" aria-label="<?php echo esc_attr( $title ); ?>">
                    <?php
                    if ( has_post_thumbnail( $post_id ) ) {
                        echo get_the_post_thumbnail( $post_id, 'large', array( 'class' => 'ppe-card-image w-100', 'loading' => 'lazy' ) );
                    } else {
                        echo '<div class="ppe-card-image ppe-card-image-placeholder w-100"></div>';
                    }
                    ?>
                </a>
            </div>
        </div>

        <a href="<?php echo esc_url( $permalink ); ?>" itemprop="url" class="ppe-card-title-link d-flex btn__dlf display_box">
            <span class="ppe-card-title text_m3m" itemprop="name"><?php echo esc_html( $title ); ?></span>
        </a>

        <div class="ppe-card-info camellias_show stock_rt display_box_content">
            <!-- PRICE -->
            <div class="ppe-card-info-row stock-box ppe-info-price">
                <span class="left">Price</span>
                <span class="right"><?php echo $price ? esc_html( $price ) : '&mdash;'; ?></span>
            </div>

            <!-- TYPE -->
            <div class="ppe-card-info-row stock-box ppe-info-type">
                <span class="left">Type</span>
                <span class="right"><?php echo $type ? esc_html( $type ) : '&mdash;'; ?></span>
            </div>

            <!-- LOCATION -->
            <div class="ppe-card-info-row stock-box ppe-info-location">
                <span class="left">Location</span>
                <span class="right"><?php echo $location ? esc_html( $location ) : '&mdash;'; ?></span>
            </div>

            <!-- BUTTONS -->
            <div class="ppe-card-actions stock-box">
                <span class="left ppe-action-visit">
                    <?php if ( $popup_id ) : ?>
                        <button type="button" class="ppe-btn ppe-btn-primary esg-btn hvr-sweep-to-right enquire-btn2 ppe-request-visit-trigger" data-ppe-request-visit data-ppe-popup-id="<?php echo esc_attr( $popup_id ); ?>" data-project-id="<?php echo esc_attr( $post_id ); ?>" data-project-title="<?php echo esc_attr( $title ); ?>">Request Visit</button>
                    <?php else : ?>
                        <button type="button" class="ppe-btn ppe-btn-primary esg-btn hvr-sweep-to-right enquire-btn2 ppe-request-visit-trigger is-disabled" disabled aria-disabled="true">Request Visit</button>
                    <?php endif; ?>
                </span>

                <span class="left right ppe-action-details">
                    <a href="<?php echo esc_url( $permalink ); ?>" class="ppe-btn ppe-btn-secondary esg-btn hvr-sweep-to-right">View Details</a>
                </span>

                <?php if ( $whatsapp ) : ?>
                    <span class="left ppe-action-wa">
                        <a href="<?php echo esc_url( $whatsapp ); ?>" class="ppe-btn ppe-btn-whatsapp esg-btn" rel="nofollow noopener" target="_blank" aria-label="<?php echo esc_attr( sprintf( 'WhatsApp about %s', $title ) ); ?>">
                            <?php echo ppe_whatsapp_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

/**
 * Render the builder/content stored in a WordPress object by ID.
 * This lets Request Visit use a PageLayer-built template/page, SiteOrigin-built
 * page, or any other content type that renders through the_content.
 */
function ppe_render_popup_content_by_id( $popup_id ) {
    $popup_id = absint( $popup_id );
    if ( ! $popup_id ) {
        return '';
    }

    $popup_post = get_post( $popup_id );
    if ( ! $popup_post ) {
        return '';
    }

    // Contact Form 7 forms are stored as posts but should be rendered by shortcode.
    if ( 'wpcf7_contact_form' === $popup_post->post_type && shortcode_exists( 'contact-form-7' ) ) {
        return do_shortcode( '[contact-form-7 id="' . $popup_id . '"]' );
    }

    global $post;
    $previous_post = $post;
    $post          = $popup_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
    setup_postdata( $post );

    $content = apply_filters( 'the_content', $popup_post->post_content );

    wp_reset_postdata();
    $post = $previous_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
    if ( $previous_post instanceof WP_Post ) {
        setup_postdata( $previous_post );
    }

    // Some PageLayer template setups expose a dedicated template shortcode.
    if ( '' === trim( wp_strip_all_tags( $content ) ) && shortcode_exists( 'pagelayer-template' ) ) {
        $content = do_shortcode( '[pagelayer-template id="' . $popup_id . '"]' );
    }

    return $content;
}

/**
 * Render one modal shell for a configured Request Visit popup/content ID.
 */
function ppe_render_request_visit_popup_modal( $popup_id ) {
    static $rendered = array();

    $popup_id = absint( $popup_id );
    if ( ! $popup_id || isset( $rendered[ $popup_id ] ) ) {
        return '';
    }

    $content = ppe_render_popup_content_by_id( $popup_id );
    if ( '' === trim( (string) $content ) ) {
        return '';
    }

    $rendered[ $popup_id ] = true;

    ob_start();
    ?>
    <div class="ppe-visit-modal ppe-builder-popup-modal" id="ppe-visit-modal-<?php echo esc_attr( $popup_id ); ?>" data-ppe-popup-modal="<?php echo esc_attr( $popup_id ); ?>" aria-hidden="true">
        <div class="ppe-visit-modal-backdrop" data-ppe-modal-close></div>
        <div class="ppe-visit-modal-dialog ppe-builder-popup-dialog" role="dialog" aria-modal="true">
            <button type="button" class="ppe-visit-modal-close" aria-label="Close" data-ppe-modal-close>&times;</button>
            <div class="ppe-builder-popup-content">
                <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function ppe_reset_project_details_rendered() {
    $GLOBALS['ppe_project_details_rendered'] = false;
}

function ppe_project_details_were_rendered() {
    return ! empty( $GLOBALS['ppe_project_details_rendered'] );
}

function ppe_render_project_heading( $post_id ) {
    return '<h1 class="ppe-project-heading">' . esc_html( get_the_title( $post_id ) ) . '</h1>';
}

function ppe_render_project_facts( $post_id ) {
    $facts = array(
        'Project Status' => ppe_meta( $post_id, 'project_status' ),
        'Payment Plan'   => ppe_meta( $post_id, 'payment_plan' ),
        'Price'          => ppe_meta( $post_id, 'price' ),
        'Property Type'  => ppe_meta( $post_id, 'property_type' ),
        'Location'       => ppe_meta( $post_id, 'location' ),
        'Total Towers'   => ppe_meta( $post_id, 'total_towers' ),
        'Total Floors'   => ppe_meta( $post_id, 'total_floors' ),
        'Total Units'    => ppe_meta( $post_id, 'total_units' ),
        'EOI Amount'     => ppe_meta( $post_id, 'eoi_amount' ),
        'RERA Status'    => ppe_meta( $post_id, 'rera_status' ),
        'Land Area'      => ppe_meta( $post_id, 'land_area' ),
    );

    $GLOBALS['ppe_project_details_rendered'] = true;

    ob_start();
    ?>
    <section class="ppe-project-details ppe-project-facts">
        <div class="ppe-facts-grid ppe-facts-3-col">
            <?php foreach ( $facts as $label => $value ) : ?>
                <?php if ( ! $value ) { continue; } ?>
                <div class="ppe-fact">
                    <span class="ppe-fact-label"><?php echo esc_html( $label ); ?></span>
                    <strong class="ppe-fact-value"><?php echo esc_html( $value ); ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * Backward-compatible full details renderer.
 * The project template now renders the heading separately so builder content
 * can replace the old plain-text Project Intro / Summary field.
 */
function ppe_render_project_details( $post_id ) {
    return ppe_render_project_heading( $post_id ) . ppe_render_project_facts( $post_id );
}

function ppe_project_grid_html( $args = array() ) {
    $defaults = array(
        'city'    => '',
        'limit'   => 8,
        'columns' => 4,
        'paged'   => false,
    );
    $args = wp_parse_args( $args, $defaults );

    $query_args = array(
        'post_type'      => 'pp_project',
        'post_status'    => 'publish',
        'posts_per_page' => max( 1, absint( $args['limit'] ) ),
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ( $args['paged'] ) {
        $query_args['paged'] = max( 1, get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : absint( get_query_var( 'page' ) ) );
    }

    if ( ! empty( $args['city'] ) ) {
        $query_args['tax_query'] = array(
            array(
                'taxonomy' => 'pp_city',
                'field'    => 'slug',
                'terms'    => sanitize_title( $args['city'] ),
            ),
        );
    }

    $query = new WP_Query( $query_args );
    $cols  = min( 4, max( 1, absint( $args['columns'] ) ) );

    $popup_ids = array();

    ob_start();
    echo '<div class="ppe-project-grid ppe-columns-' . esc_attr( $cols ) . '">';
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $project_id = get_the_ID();
            $popup_id   = absint( ppe_meta( $project_id, 'request_visit_popup_id' ) );
            if ( $popup_id ) {
                $popup_ids[ $popup_id ] = $popup_id;
            }
            echo ppe_render_project_card( $project_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
    } else {
        echo '<p class="ppe-no-projects">No projects found.</p>';
    }
    echo '</div>';

    if ( $args['paged'] && $query->max_num_pages > 1 ) {
        echo '<nav class="ppe-pagination">';
        echo wp_kses_post( paginate_links( array( 'total' => $query->max_num_pages, 'current' => max( 1, get_query_var( 'paged' ) ) ) ) );
        echo '</nav>';
    }

    foreach ( $popup_ids as $popup_id ) {
        echo ppe_render_request_visit_popup_modal( $popup_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    wp_reset_postdata();
    return ob_get_clean();
}
