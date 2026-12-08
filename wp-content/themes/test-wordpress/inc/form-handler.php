<?php
/**
 * Handler PHP untuk Formulir Pendaftaran (Design 1.2 & Design 1.3).
 * Memisahkan menu Pendaftaran Peserta (Sidebar) dan Pendaftaran Penyelenggara (Multi-Step).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Mendaftarkan 2 CPT Private terpisah di WP Admin.
 */
function fc_register_pendaftaran_cpt() {
    // Menu 1: Pendaftaran Peserta (dari form Detail Pelatihan - Design 1.2)
    register_post_type(
        'fc_pendaftaran',
        array(
            'labels'       => array(
                'name'          => __( 'Pendaftaran Peserta', 'test-wordpress' ),
                'singular_name' => __( 'Pendaftaran Peserta', 'test-wordpress' ),
            ),
            'public'       => false,
            'show_ui'      => true,
            'menu_icon'    => 'dashicons-groups',
            'supports'     => array( 'title', 'editor' ),
            'capabilities' => array( 'create_posts' => 'do_not_allow' ),
            'map_meta_cap' => true,
        )
    );

    // Menu 2: Pendaftaran Penyelenggara (dari form Multi-Step - Design 1.3)
    register_post_type(
        'fc_penyelenggara',
        array(
            'labels'       => array(
                'name'          => __( 'Pendaftaran Penyelenggara', 'test-wordpress' ),
                'singular_name' => __( 'Pendaftaran Penyelenggara', 'test-wordpress' ),
            ),
            'public'       => false,
            'show_ui'      => true,
            'menu_icon'    => 'dashicons-building',
            'supports'     => array( 'title', 'editor' ),
            'capabilities' => array( 'create_posts' => 'do_not_allow' ),
            'map_meta_cap' => true,
        )
    );
}
add_action( 'init', 'fc_register_pendaftaran_cpt' );

/**
 * 2. Memproses pengiriman form dari Sidebar (Design 1.2) & Multi-Step (Design 1.3).
 */
function fc_handle_pendaftaran_submit() {
    $redirect_url = wp_get_referer() ?: home_url( '/' );
    $redirect_url = remove_query_arg( array( 'fc_status', 'fc_msg' ), $redirect_url );

    // A. Verifikasi Keamanan Nonce.
    if ( ! isset( $_POST['fc_daftar_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_daftar_nonce'] ) ), 'fc_daftar_nonce_action' ) ) {
        wp_safe_redirect( add_query_arg( array( 'fc_status' => 'error', 'fc_msg' => 'nonce' ), $redirect_url ) );
        exit;
    }

    // B. Proteksi Anti-Spam Honeypot.
    if ( ! empty( $_POST['fc_website_hp'] ) ) {
        wp_safe_redirect( add_query_arg( array( 'fc_status' => 'error', 'fc_msg' => 'spam' ), $redirect_url ) );
        exit;
    }

    // C. Sanitization seluruh input.
    $source          = isset( $_POST['form_source'] ) ? sanitize_text_field( wp_unslash( $_POST['form_source'] ) ) : 'sidebar';
    $nama_lengkap    = isset( $_POST['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ) ) : '';
    $nama_perusahaan = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
    $email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $no_hp           = isset( $_POST['no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['no_hp'] ) ) : '';
    $judul_pelatihan = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
    $jumlah_peserta  = isset( $_POST['jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) : '-';
    $metode          = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '-';
    $rencana_tgl     = isset( $_POST['rencana_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ) ) : '-';
    $pesan           = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

    // D. Validasi Server-Side (PHP).
    $errors = array();
    if ( strlen( $nama_lengkap ) < 2 ) {
        $errors[] = 'nama';
    }
    if ( strlen( $nama_perusahaan ) < 2 ) {
        $errors[] = 'perusahaan';
    }
    if ( ! is_email( $email ) ) {
        $errors[] = 'email';
    }
    if ( strlen( preg_replace( '/\D/', '', $no_hp ) ) < 8 ) {
        $errors[] = 'hp';
    }
    if ( 'multistep' !== $source && ( empty( $judul_pelatihan ) || empty( $pesan ) ) ) {
        $errors[] = 'wajib';
    }

    if ( ! empty( $errors ) ) {
        wp_safe_redirect( add_query_arg( array( 'fc_status' => 'error', 'fc_msg' => 'invalid' ), $redirect_url ) );
        exit;
    }

    // E. Tentukan menu tujuan berdasarkan asal form.
    $is_multistep     = ( 'multistep' === $source );
    $target_post_type = $is_multistep ? 'fc_penyelenggara' : 'fc_pendaftaran';
    $label_sumber     = $is_multistep ? 'Pendaftaran Penyelenggara (Multi-Step)' : 'Pendaftaran Peserta (Detail Pelatihan)';

    $ringkasan = sprintf(
        "Sumber Form: %s\nNama Lengkap: %s\nPerusahaan: %s\nEmail: %s\nNo HP: %s\nJudul Pelatihan: %s\nJumlah Peserta: %s\nMetode: %s\nRencana Tanggal: %s\nPesan:\n%s",
        $label_sumber,
        $nama_lengkap,
        $nama_perusahaan,
        $email,
        $no_hp,
        $judul_pelatihan ?: '(Belum ditentukan)',
        $jumlah_peserta,
        $metode,
        $rencana_tgl,
        $pesan ?: '-'
    );

    $post_id = wp_insert_post(
        array(
            'post_type'    => $target_post_type,
            'post_title'   => sprintf( '%s — %s', $nama_lengkap, $nama_perusahaan ),
            'post_content' => $ringkasan,
            'post_status'  => 'publish',
        )
    );

    if ( is_wp_error( $post_id ) || 0 === $post_id ) {
        wp_safe_redirect( add_query_arg( array( 'fc_status' => 'error', 'fc_msg' => 'db' ), $redirect_url ) );
        exit;
    }

    // F. Kirim Notifikasi Email via wp_mail().
    $admin_email = get_option( 'admin_email' );
    $subject     = sprintf( '[%s] %s - %s', $label_sumber, $nama_lengkap, $nama_perusahaan );
    $headers     = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $nama_lengkap . ' <' . $email . '>' );
    @wp_mail( $admin_email, $subject, $ringkasan, $headers );

    // G. Redirect dengan status sukses dan tipe pendaftaran.
    $success_type = $is_multistep ? 'penyelenggara' : 'peserta';
    wp_safe_redirect( add_query_arg( array( 'fc_status' => 'success', 'fc_msg' => $success_type ), $redirect_url ) );
    exit;
}
add_action( 'admin_post_fc_submit_pendaftaran', 'fc_handle_pendaftaran_submit' );
add_action( 'admin_post_nopriv_fc_submit_pendaftaran', 'fc_handle_pendaftaran_submit' );