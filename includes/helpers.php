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

function ppe_render_project_card( $post_id ) {
    $status      = ppe_meta( $post_id, 'project_status' );
    $payment     = ppe_meta( $post_id, 'payment_plan' );
    $price       = ppe_meta( $post_id, 'price' );
    $type        = ppe_meta( $post_id, 'property_type' );
    $location    = ppe_meta( $post_id, 'location' );
    $visit_url   = ppe_meta( $post_id, 'request_visit_url' );
    $whatsapp    = ppe_get_whatsapp_url( $post_id );
    $permalink   = get_permalink( $post_id );

    ob_start();
    ?>
    <article class="ppe-project-card">
        <div class="ppe-card-image-wrap">
            <a href="<?php echo esc_url( $permalink ); ?>" class="ppe-card-image-link" aria-label="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
                <?php
                if ( has_post_thumbnail( $post_id ) ) {
                    echo get_the_post_thumbnail( $post_id, 'large', array( 'class' => 'ppe-card-image', 'loading' => 'lazy' ) );
                } else {
                    echo '<div class="ppe-card-image ppe-card-image-placeholder"></div>';
                }
                ?>
            </a>
            <?php if ( $status ) : ?>
                <span class="ppe-card-status"><?php echo esc_html( $status ); ?></span>
            <?php endif; ?>
            <?php if ( $payment ) : ?>
                <span class="ppe-card-payment"><?php echo esc_html( sprintf( 'Payment Plan: %s', $payment ) ); ?></span>
            <?php endif; ?>
        </div>

        <h3 class="ppe-card-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>

        <div class="ppe-card-info">
            <?php if ( $price ) : ?><div><span>Price</span><strong><?php echo esc_html( $price ); ?></strong></div><?php endif; ?>
            <?php if ( $type ) : ?><div><span>Type</span><strong><?php echo esc_html( $type ); ?></strong></div><?php endif; ?>
            <?php if ( $location ) : ?><div><span>Location</span><strong><?php echo esc_html( $location ); ?></strong></div><?php endif; ?>
        </div>

        <div class="ppe-card-actions">
            <?php if ( $visit_url ) : ?><a class="ppe-btn ppe-btn-primary" href="<?php echo esc_url( $visit_url ); ?>">Request Visit</a><?php endif; ?>
            <a class="ppe-btn ppe-btn-secondary" href="<?php echo esc_url( $permalink ); ?>">View Details</a>
            <?php if ( $whatsapp ) : ?><a class="ppe-btn ppe-btn-whatsapp" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">WA</a><?php endif; ?>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function ppe_render_project_details( $post_id ) {
    $intro = ppe_meta( $post_id, 'project_intro' );
    $facts = array(
        'Total Towers' => ppe_meta( $post_id, 'total_towers' ),
        'Total Floors' => ppe_meta( $post_id, 'total_floors' ),
        'Total Units'  => ppe_meta( $post_id, 'total_units' ),
        'EOI Amount'   => ppe_meta( $post_id, 'eoi_amount' ),
        'RERA Status'  => ppe_meta( $post_id, 'rera_status' ),
        'Land Area'    => ppe_meta( $post_id, 'land_area' ),
    );

    ob_start();
    ?>
    <section class="ppe-project-details">
        <h1 class="ppe-project-heading"><?php echo esc_html( get_the_title( $post_id ) ); ?></h1>
        <?php if ( $intro ) : ?>
            <div class="ppe-project-intro"><?php echo wpautop( esc_html( $intro ) ); ?></div>
        <?php endif; ?>
        <div class="ppe-facts-grid">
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

    ob_start();
    echo '<div class="ppe-project-grid ppe-columns-' . esc_attr( $cols ) . '">';
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            echo ppe_render_project_card( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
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

    wp_reset_postdata();
    return ob_get_clean();
}
