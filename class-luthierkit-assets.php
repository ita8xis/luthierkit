<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LuthierKit_Assets {

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
    }

    public static function enqueue() {
        wp_enqueue_style(
            'luthierkit',
            LUTHIERKIT_URL . 'assets/luthierkit.css',
            array(),
            LUTHIERKIT_VERSION
        );
    }
}

LuthierKit_Assets::init();
