<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PPE_SiteOrigin {
    public static function init() {
        add_filter( 'siteorigin_widgets_widget_folders', array( __CLASS__, 'widget_folders' ) );
    }

    public static function widget_folders( $folders ) {
        $folders[] = PPE_PATH . 'widgets/';
        return $folders;
    }
}
