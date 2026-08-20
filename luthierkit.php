<?php
/**
 * Plugin Name: LuthierKit
 * Plugin URI: https://github.com/SEU-USUARIO/luthierkit
 * Description: Ferramentas simples para luthierias: cadastro de instrumentos, serviços e solicitações de orçamento.
 * Version: 0.1.0
 * Author: Comunidade LuthierKit
 * License: GPL-2.0-or-later
 * Text Domain: luthierkit
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'LUTHIERKIT_VERSION', '0.1.0' );
define( 'LUTHIERKIT_PATH', plugin_dir_path( __FILE__ ) );
define( 'LUTHIERKIT_URL', plugin_dir_url( __FILE__ ) );

require_once LUTHIERKIT_PATH . 'includes/class-luthierkit-post-types.php';
require_once LUTHIERKIT_PATH . 'includes/class-luthierkit-shortcodes.php';
require_once LUTHIERKIT_PATH . 'includes/class-luthierkit-assets.php';

function luthierkit_init() {
    LuthierKit_Post_Types::register();
}
add_action( 'init', 'luthierkit_init' );

function luthierkit_activate() {
    LuthierKit_Post_Types::register();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'luthierkit_activate' );

function luthierkit_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'luthierkit_deactivate' );
