<?php
/**
 * Registrasi Custom Post Type 'pelatihan', Taksonomi, dan Meta Box Admin.
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Mendaftarkan Custom Post Type & Taksonomi.
 */
function fc_register_pelatihan_cpt() {
    register_post_type(
        'pelatihan',
        array(
            'labels'       => array(
                'name'          => __( 'Program Pelatihan', 'test-wordpress' ),
                'singular_name' => __( 'Pelatihan', 'test-wordpress' ),
                'add_new_item'  => __( 'Tambah Pelatihan Baru', 'test-wordpress' ),
                'edit_item'     => __( 'Edit Pelatihan', 'test-wordpress' ),
            ),
            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-welcome-learn-more',
            'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'pelatihan' ),
            'show_in_rest' => true,
        )
    );

    // Taksonomi 1: Jenis Sertifikasi (Sertifikasi / Non Sertifikasi)
    register_taxonomy(
        'jenis_sertifikasi',
        'pelatihan',
        array(
            'labels'            => array(
                'name'          => __( 'Jenis Sertifikasi', 'test-wordpress' ),
                'singular_name' => __( 'Jenis Sertifikasi', 'test-wordpress' ),
            ),
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'jenis-sertifikasi' ),
        )
    );

    // Taksonomi 2: Kategori Pelatihan (misal: K3 & Safety)
    register_taxonomy(
        'kategori_pelatihan',
        'pelatihan',
        array(
            'labels'            => array(
                'name'          => __( 'Kategori Pelatihan', 'test-wordpress' ),
                'singular_name' => __( 'Kategori Pelatihan', 'test-wordpress' ),
            ),
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'kategori-pelatihan' ),
        )
    );
}
add_action( 'init', 'fc_register_pelatihan_cpt' );

/**
 * 2. Menambahkan Meta Box Informasi Pelatihan di Editor WP Admin.
 */
function fc_add_pelatihan_meta_box() {
    add_meta_box(
        'fc_pelatihan_details',
        __( 'Informasi & Jadwal Pelatihan', 'test-wordpress' ),
        'fc_render_pelatihan_meta_box',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_box' );

function fc_render_pelatihan_meta_box( $post ) {
    wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

    $metode          = get_post_meta( $post->ID, '_fc_metode', true );
    $lokasi          = get_post_meta( $post->ID, '_fc_lokasi', true );
    $tanggal         = get_post_meta( $post->ID, '_fc_tanggal', true );
    $sertifikat_info = get_post_meta( $post->ID, '_fc_sertifikat_info', true );
    $jadwal_tgl      = get_post_meta( $post->ID, '_fc_jadwal_tanggal', true );
    $jadwal_tmpt     = get_post_meta( $post->ID, '_fc_jadwal_tempat', true );
    $jadwal_kota     = get_post_meta( $post->ID, '_fc_jadwal_kota', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="fc_metode"><?php esc_html_e( 'Metode Pelatihan', 'test-wordpress' ); ?></label></th>
            <td>
                <select id="fc_metode" name="fc_metode" class="regular-text">
                    <option value="Online" <?php selected( $metode, 'Online' ); ?>>Online</option>
                    <option value="Tatap Muka (Offline)" <?php selected( $metode, 'Tatap Muka (Offline)' ); ?>>Tatap Muka (Offline)</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="fc_lokasi"><?php esc_html_e( 'Lokasi / Kota', 'test-wordpress' ); ?></label></th>
            <td><input type="text" id="fc_lokasi" name="fc_lokasi" value="<?php echo esc_attr( $lokasi ); ?>" class="regular-text" placeholder="Yogyakarta"></td>
        </tr>
        <tr>
            <th><label for="fc_tanggal"><?php esc_html_e( 'Tanggal Pelaksanaan', 'test-wordpress' ); ?></label></th>
            <td><input type="text" id="fc_tanggal" name="fc_tanggal" value="<?php echo esc_attr( $tanggal ); ?>" class="regular-text" placeholder="2 - 4 September 2026"></td>
        </tr>
        <tr>
            <th><label for="fc_sertifikat_info"><?php esc_html_e( 'Info Sertifikat', 'test-wordpress' ); ?></label></th>
            <td><input type="text" id="fc_sertifikat_info" name="fc_sertifikat_info" value="<?php echo esc_attr( $sertifikat_info ); ?>" class="large-text" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)"></td>
        </tr>
        <tr>
            <th><label for="fc_jadwal_tanggal"><?php esc_html_e( 'Jadwal Tabel: Tanggal', 'test-wordpress' ); ?></label></th>
            <td><input type="text" id="fc_jadwal_tanggal" name="fc_jadwal_tanggal" value="<?php echo esc_attr( $jadwal_tgl ); ?>" class="regular-text" placeholder="12 – 16 Agustus 2026"></td>
        </tr>
        <tr>
            <th><label for="fc_jadwal_tempat"><?php esc_html_e( 'Jadwal Tabel: Tempat', 'test-wordpress' ); ?></label></th>
            <td><input type="text" id="fc_jadwal_tempat" name="fc_jadwal_tempat" value="<?php echo esc_attr( $jadwal_tmpt ); ?>" class="regular-text" placeholder="-"></td>
        </tr>
        <tr>
            <th><label for="fc_jadwal_kota"><?php esc_html_e( 'Jadwal Tabel: Kota', 'test-wordpress' ); ?></label></th>
            <td><input type="text" id="fc_jadwal_kota" name="fc_jadwal_kota" value="<?php echo esc_attr( $jadwal_kota ); ?>" class="regular-text" placeholder="Yogyakarta"></td>
        </tr>
    </table>
    <?php
}

/**
 * 3. Menyimpan Data Meta Box dengan Nonce & Sanitization.
 */
function fc_save_pelatihan_meta( $post_id ) {
    if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(
        'fc_metode'          => '_fc_metode',
        'fc_lokasi'          => '_fc_lokasi',
        'fc_tanggal'         => '_fc_tanggal',
        'fc_sertifikat_info' => '_fc_sertifikat_info',
        'fc_jadwal_tanggal'  => '_fc_jadwal_tanggal',
        'fc_jadwal_tempat'   => '_fc_jadwal_tempat',
        'fc_jadwal_kota'     => '_fc_jadwal_kota',
    );

    foreach ( $fields as $input_name => $meta_key ) {
        if ( isset( $_POST[ $input_name ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_name ] ) ) );
        }
    }
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );