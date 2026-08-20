<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LuthierKit_Shortcodes {

    public static function init() {
        add_shortcode( 'luthierkit_orcamento', array( __CLASS__, 'quote_form' ) );
        add_shortcode( 'luthierkit_servicos', array( __CLASS__, 'services' ) );
    }

    public static function quote_form() {
        if ( isset( $_POST['lk_submit_quote'] ) ) {
            self::save_quote();
        }

        ob_start();
        ?>
        <div class="luthierkit-form">
            <?php if ( isset( $_GET['lk_enviado'] ) ) : ?>
                <div class="luthierkit-success">Solicitação enviada. Entraremos em contato em breve.</div>
            <?php endif; ?>

            <form method="post">
                <?php wp_nonce_field( 'lk_quote', 'lk_nonce' ); ?>

                <label>Nome
                    <input type="text" name="lk_nome" required>
                </label>

                <label>WhatsApp ou telefone
                    <input type="text" name="lk_contato" required>
                </label>

                <label>Instrumento
                    <select name="lk_instrumento" required>
                        <option value="">Selecione</option>
                        <option>Guitarra</option>
                        <option>Violão</option>
                        <option>Baixo</option>
                        <option>Ukulele</option>
                        <option>Outro</option>
                    </select>
                </label>

                <label>Serviço desejado
                    <input type="text" name="lk_servico" required placeholder="Ex.: regulagem completa">
                </label>

                <label>Descreva o problema ou o que você deseja
                    <textarea name="lk_descricao" rows="5" required></textarea>
                </label>

                <button type="submit" name="lk_submit_quote" value="1">Solicitar orçamento</button>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    private static function save_quote() {
        if (
            ! isset( $_POST['lk_nonce'] ) ||
            ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lk_nonce'] ) ), 'lk_quote' )
        ) {
            return;
        }

        $nome = sanitize_text_field( wp_unslash( $_POST['lk_nome'] ?? '' ) );
        $contato = sanitize_text_field( wp_unslash( $_POST['lk_contato'] ?? '' ) );
        $instrumento = sanitize_text_field( wp_unslash( $_POST['lk_instrumento'] ?? '' ) );
        $servico = sanitize_text_field( wp_unslash( $_POST['lk_servico'] ?? '' ) );
        $descricao = sanitize_textarea_field( wp_unslash( $_POST['lk_descricao'] ?? '' ) );

        if ( ! $nome || ! $contato || ! $instrumento || ! $servico || ! $descricao ) {
            return;
        }

        $post_id = wp_insert_post(
            array(
                'post_type'    => 'lk_orcamento',
                'post_status'  => 'publish',
                'post_title'   => $nome . ' — ' . $instrumento,
                'post_content' => $descricao,
            )
        );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, '_lk_contato', $contato );
            update_post_meta( $post_id, '_lk_instrumento', $instrumento );
            update_post_meta( $post_id, '_lk_servico', $servico );

            wp_safe_redirect( add_query_arg( 'lk_enviado', '1', wp_get_referer() ?: home_url( '/' ) ) );
            exit;
        }
    }

    public static function services() {
        $query = new WP_Query(
            array(
                'post_type'      => 'lk_servico',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            )
        );

        if ( ! $query->have_posts() ) {
            return '<p>Nenhum serviço cadastrado ainda.</p>';
        }

        ob_start();
        echo '<div class="luthierkit-services">';
        while ( $query->have_posts() ) {
            $query->the_post();
            echo '<article class="luthierkit-service">';
            echo '<h3>' . esc_html( get_the_title() ) . '</h3>';
            echo '<div>' . wp_kses_post( wpautop( get_the_content() ) ) . '</div>';
            echo '</article>';
        }
        echo '</div>';
        wp_reset_postdata();

        return ob_get_clean();
    }
}

LuthierKit_Shortcodes::init();
