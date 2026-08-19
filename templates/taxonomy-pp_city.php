<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
$term = get_queried_object();
?>
<main id="primary" class="ppe-city-site-main">
    <div class="ppe-shell">
        <header class="ppe-city-header">
            <h1><?php echo esc_html( $term->name ); ?> Projects</h1>
            <?php if ( ! empty( $term->description ) ) : ?>
                <div class="ppe-city-description"><?php echo wp_kses_post( wpautop( $term->description ) ); ?></div>
            <?php endif; ?>
        </header>
        <?php echo ppe_project_grid_html( array( 'city' => $term->slug, 'limit' => 12, 'columns' => 4, 'paged' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </div>
</main>
<?php
get_footer();
