<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
?>
<main id="primary" class="ppe-single-project-site-main">
    <div class="ppe-shell">
        <?php
        while ( have_posts() ) :
            the_post();
            echo ppe_render_project_details( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>
            <div class="ppe-builder-content">
                <?php the_content(); ?>
            </div>
            <?php
        endwhile;
        ?>
    </div>
</main>
<?php
get_footer();
