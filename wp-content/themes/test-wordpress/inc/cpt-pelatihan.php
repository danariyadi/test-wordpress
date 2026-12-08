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
    $modul_dasar     = get_post_meta( $post->ID, '_fc_modul_dasar', true );
    $modul_inti      = get_post_meta( $post->ID, '_fc_modul_inti', true );
    $modul_penunjang = get_post_meta( $post->ID, '_fc_modul_penunjang', true );
    $persyaratan_txt = get_post_meta( $post->ID, '_fc_persyaratan', true );
    $fasilitas_txt   = get_post_meta( $post->ID, '_fc_fasilitas', true );
    $method_txt      = get_post_meta( $post->ID, '_fc_training_method', true );
    ?>
    <tr>
            <th><label for="fc_modul_dasar"><?php esc_html_e( 'Modul: Kelompok Dasar (1 poin/baris)', 'test-wordpress' ); ?></label></th>
            <td><textarea id="fc_modul_dasar" name="fc_modul_dasar" rows="3" class="large-text" placeholder="Contoh:&#10;Peraturan Perundang-Undangan K3 (2JP)"><?php echo esc_textarea( $modul_dasar ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="fc_modul_inti"><?php esc_html_e( 'Modul: Kelompok Inti (1 poin/baris)', 'test-wordpress' ); ?></label></th>
            <td><textarea id="fc_modul_inti" name="fc_modul_inti" rows="5" class="large-text" placeholder="Tulis 1 modul per baris (tekan Enter untuk poin baru)"><?php echo esc_textarea( $modul_inti ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="fc_modul_penunjang"><?php esc_html_e( 'Modul: Kelompok Penunjang (1 poin/baris)', 'test-wordpress' ); ?></label></th>
            <td><textarea id="fc_modul_penunjang" name="fc_modul_penunjang" rows="3" class="large-text" placeholder="Tulis 1 modul per baris"><?php echo esc_textarea( $modul_penunjang ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="fc_persyaratan"><?php esc_html_e( 'Persyaratan Peserta (1 poin/baris)', 'test-wordpress' ); ?></label></th>
            <td><textarea id="fc_persyaratan" name="fc_persyaratan" rows="4" class="large-text" placeholder="Berbadan sehat&#10;Berkelakuan baik"><?php echo esc_textarea( $persyaratan_txt ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="fc_fasilitas"><?php esc_html_e( 'Fasilitas (1 poin/baris)', 'test-wordpress' ); ?></label></th>
            <td><textarea id="fc_fasilitas" name="fc_fasilitas" rows="4" class="large-text" placeholder="Training Kit&#10;Handout&#10;Sertifikat"><?php echo esc_textarea( $fasilitas_txt ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="fc_training_method"><?php esc_html_e( 'Training Method (1 poin/baris)', 'test-wordpress' ); ?></label></th>
            <td><textarea id="fc_training_method" name="fc_training_method" rows="4" class="large-text" placeholder="Pre Test&#10;Presentation&#10;Case Study"><?php echo esc_textarea( $method_txt ); ?></textarea></td>
        </tr>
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
    $textarea_fields = array(
        'fc_modul_dasar'     => '_fc_modul_dasar',
        'fc_modul_inti'      => '_fc_modul_inti',
        'fc_modul_penunjang' => '_fc_modul_penunjang',
        'fc_persyaratan'     => '_fc_persyaratan',
        'fc_fasilitas'       => '_fc_fasilitas',
        'fc_training_method' => '_fc_training_method',
    );

    foreach ( $textarea_fields as $input_name => $meta_key ) {
        if ( isset( $_POST[ $input_name ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input_name ] ) ) );
        }
    }
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );