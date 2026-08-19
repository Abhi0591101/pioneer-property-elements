<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
?>
<main id="ppe-project-primary" class="ppe-single-project-site-main">
    <div class="ppe-shell">
        <?php
        while ( have_posts() ) :
            the_post();
            ppe_reset_project_details_rendered();

            // Project title stays automatic and consistent for every project.
            echo ppe_render_project_heading( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>

            <div class="ppe-builder-content ppe-project-intro-builder">
                <?php
                // This is now the Project Intro / Summary area.
                // PageLayer or SiteOrigin can build this content because pp_project supports the editor.
                the_content();
                ?>
            </div>

            <?php
            // If the builder did not place Project Details itself, append the fixed facts automatically.
            // This keeps existing projects working with no shortcode/widget required.
            if ( ! ppe_project_details_were_rendered() ) {
                echo ppe_render_project_facts( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
        endwhile;
        ?>
    </div>
</main>
<?php
get_footer();
