<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LuthierKit_Post_Types {

    public static function register() {
        register_post_type(
            'lk_instrumento',
            array(
                'labels' => array(
                    'name'          => 'Instrumentos',
                    'singular_name' => 'Instrumento',
                    'add_new_item'  => 'Adicionar instrumento',
                    'edit_item'     => 'Editar instrumento',
                ),
                'public'       => false,
                'show_ui'      => true,
                'show_in_menu' => true,
                'menu_icon'    => 'dashicons-admin-tools',
                'supports'     => array( 'title', 'editor', 'custom-fields' ),
            )
        );

        register_post_type(
            'lk_servico',
            array(
                'labels' => array(
                    'name'          => 'Serviços',
                    'singular_name' => 'Serviço',
                    'add_new_item'  => 'Adicionar serviço',
                    'edit_item'     => 'Editar serviço',
                ),
                'public'       => false,
                'show_ui'      => true,
                'show_in_menu' => true,
                'menu_icon'    => 'dashicons-hammer',
                'supports'     => array( 'title', 'editor', 'custom-fields' ),
            )
        );

        register_post_type(
            'lk_orcamento',
            array(
                'labels' => array(
                    'name'          => 'Orçamentos',
                    'singular_name' => 'Orçamento',
                    'add_new_item'  => 'Adicionar orçamento',
                    'edit_item'     => 'Editar orçamento',
                ),
                'public'       => false,
                'show_ui'      => true,
                'show_in_menu' => true,
                'menu_icon'    => 'dashicons-clipboard',
                'supports'     => array( 'title', 'editor', 'custom-fields' ),
            )
        );
    }
}
