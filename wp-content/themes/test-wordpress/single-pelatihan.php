<?php
/**
 * Template Halaman Detail Pelatihan (Design 1.2).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    $post_id     = get_the_ID();
    $judul       = get_the_title();
    $sertifikat  = get_post_meta( $post_id, '_fc_sertifikat_info', true ) ?: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
    $tanggal     = get_post_meta( $post_id, '_fc_tanggal', true ) ?: '2 - 4 September 2026';
    $metode      = get_post_meta( $post_id, '_fc_metode', true ) ?: 'Tatap Muka (Offline)';
    $lokasi      = get_post_meta( $post_id, '_fc_lokasi', true ) ?: 'Yogyakarta';
    $jadwal_tgl  = get_post_meta( $post_id, '_fc_jadwal_tanggal', true ) ?: '12 – 16 Agustus 2026';
    $jadwal_tmpt = get_post_meta( $post_id, '_fc_jadwal_tempat', true ) ?: '-';
    $jadwal_kota = get_post_meta( $post_id, '_fc_jadwal_kota', true ) ?: 'Yogyakarta';

    // Data default kurikulum sesuai Design1.2.png jika meta belum diisi.
    // Helper mengubah teks per baris dari WP Admin menjadi array list.
    $parse_lines = function( $meta_key, $default_items ) use ( $post_id ) {
        $raw = trim( (string) get_post_meta( $post_id, $meta_key, true ) );
        if ( '' === $raw ) {
            return $default_items;
        }
        $lines = array_filter( array_map( 'trim', explode( "\n", $raw ) ) );
        return ! empty( $lines ) ? $lines : $default_items;
    };

    $modul_kelompok = array(
        array(
            'judul' => 'Kelompok Dasar',
            'items' => $parse_lines( '_fc_modul_dasar', array(
                'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
            ) ),
        ),
        array(
            'judul' => 'Kelompok Inti & Praktek',
            'items' => $parse_lines( '_fc_modul_inti', array(
                'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
                'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
                'Prinsip Penerapan Faktor Jatuh (1JP)',
                'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
                'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)',
                'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
            ) ),
        ),
        array(
            'judul' => 'Kelompok Penunjang',
            'items' => $parse_lines( '_fc_modul_penunjang', array(
                'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
            ) ),
        ),
    );

    $persyaratan = $parse_lines( '_fc_persyaratan', array(
        'Berpendidikan sekurang-kurangnya berpendidikan SD',
        'Berbadan sehat',
        'Berkelakuan baik',
        'Bekerja penuh di instansi yang bersangkutan',
    ) );

    $fasilitas = $parse_lines( '_fc_fasilitas', array(
        'Training Kit',
        'Handout',
        'Sertifikat',
        '1x Makan Siang & 2x Coffee Break',
        'Souvenir',
    ) );

    $metode_list = $parse_lines( '_fc_training_method', array(
        'Pre Test',
        'Presentation',
        'Discussion',
        'Case Study',
        'Post Test',
        'Evaluation',
    ) );
    ?>

    <main id="primary" class="site-main detail-page">
        <!-- 1. HERO DETAIL -->
        <section class="detail-hero">
            <div class="container detail-hero__grid">
                <div class="detail-hero__content">
                    <h1 class="detail-hero__title"><?php echo esc_html( $judul ); ?></h1>

                    <div class="detail-hero__badge-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>
                        </svg>
                        <span><?php echo esc_html( $sertifikat ); ?></span>
                    </div>

                    <a href="#form-daftar-sidebar" class="btn btn-primary btn-pill">
                        <?php esc_html_e( 'Daftar Pelatihan Sekarang', 'test-wordpress' ); ?>
                    </a>
                </div>

                <div class="detail-hero__media">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large' ); ?>
                    <?php else : ?>
                        <div class="detail-hero__placeholder" aria-hidden="true">
                            <span><?php esc_html_e( 'Foto Pelatihan', 'test-wordpress' ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- 2. INFO STRIP (3 KOLOM) -->
        <section class="detail-info-strip">
            <div class="container detail-info-strip__grid">
                <div class="info-strip-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span><?php echo esc_html( $tanggal ); ?></span>
                </div>
                <div class="info-strip-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                    <span><?php echo esc_html( $metode ); ?></span>
                </div>
                <div class="info-strip-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span><?php echo esc_html( $lokasi ); ?></span>
                </div>
            </div>
        </section>

        <!-- 3. SUB-NAVIGASI TAB ANCHOR -->
        <nav class="detail-tabs-nav" aria-label="<?php esc_attr_e( 'Navigasi Bagian Pelatihan', 'test-wordpress' ); ?>">
            <div class="container">
                <ul class="detail-tabs-list">
                    <li><a href="#overview" class="detail-tab-link is-active"><?php esc_html_e( 'Overview', 'test-wordpress' ); ?></a></li>
                    <li><a href="#kurikulum" class="detail-tab-link"><?php esc_html_e( 'Kurikulum', 'test-wordpress' ); ?></a></li>
                    <li><a href="#persyaratan" class="detail-tab-link"><?php esc_html_e( 'Persyaratan', 'test-wordpress' ); ?></a></li>
                    <li><a href="#fasilitas" class="detail-tab-link"><?php esc_html_e( 'Fasilitas', 'test-wordpress' ); ?></a></li>
                    <li><a href="#training-method" class="detail-tab-link"><?php esc_html_e( 'Training Method', 'test-wordpress' ); ?></a></li>
                    <li><a href="#jadwal" class="detail-tab-link"><?php esc_html_e( 'Jadwal', 'test-wordpress' ); ?></a></li>
                </ul>
            </div>
        </nav>

        <!-- 4. KONTEN UTAMA 2 KOLOM -->
        <section class="detail-body-section">
            <div class="container detail-body-grid">
                <!-- Kolom Kiri: Deskripsi, Modul, Persyaratan, Fasilitas, Method, Jadwal -->
                <div class="detail-main-col">
                    <div id="overview" class="detail-block">
                        <h2><?php esc_html_e( 'Tentang Pelatihan', 'test-wordpress' ); ?></h2>
                        <div class="detail-prose">
                            <?php
                            if ( get_the_content() ) {
                                the_content();
                            } else {
                                echo '<p>' . esc_html__( 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha bekerja di ketinggian adalah kegiatan berisiko tinggi. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.', 'test-wordpress' ) . '</p>';
                            }
                            ?>
                        </div>
                    </div>

                    <div id="kurikulum" class="detail-block">
                        <h2><?php esc_html_e( 'Modul yang Dipelajari', 'test-wordpress' ); ?></h2>
                        <div class="accordion-group">
                            <?php foreach ( $modul_kelompok as $idx => $kelompok ) : ?>
                                <div class="accordion-card is-open">
                                    <button type="button" class="accordion-card__header" aria-expanded="true">
                                        <span><?php echo esc_html( $kelompok['judul'] ); ?></span>
                                        <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                            <path d="M18 15l-6-6-6 6"/>
                                        </svg>
                                    </button>
                                    <div class="accordion-card__body">
                                        <ul class="check-list">
                                            <?php foreach ( $kelompok['items'] as $item ) : ?>
                                                <li>
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m9 12 2 2 4-4"/></svg>
                                                    <span><?php echo esc_html( $item ); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div id="persyaratan" class="detail-block">
                        <h2><?php esc_html_e( 'Persyaratan Peserta', 'test-wordpress' ); ?></h2>
                        <div class="soft-list-card">
                            <ul class="check-list">
                                <?php foreach ( $persyaratan as $req ) : ?>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m9 12 2 2 4-4"/></svg>
                                        <span><?php echo esc_html( $req ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div id="fasilitas" class="detail-block">
                        <h2><?php esc_html_e( 'Fasilitas', 'test-wordpress' ); ?></h2>
                        <div class="soft-list-card">
                            <ul class="check-list">
                                <?php foreach ( $fasilitas as $fas ) : ?>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m9 12 2 2 4-4"/></svg>
                                        <span><?php echo esc_html( $fas ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div id="training-method" class="detail-block">
                        <h2><?php esc_html_e( 'Training Method', 'test-wordpress' ); ?></h2>
                        <div class="soft-list-card">
                            <ul class="check-list">
                                <?php foreach ( $metode_list as $m ) : ?>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m9 12 2 2 4-4"/></svg>
                                        <span><?php echo esc_html( $m ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div id="jadwal" class="detail-block">
                        <h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'test-wordpress' ); ?></h2>
                        <div class="schedule-table-wrap">
                            <table class="schedule-table">
                                <thead>
                                    <tr>
                                        <th><?php esc_html_e( 'Tanggal', 'test-wordpress' ); ?></th>
                                        <th><?php esc_html_e( 'Tempat', 'test-wordpress' ); ?></th>
                                        <th><?php esc_html_e( 'Kota', 'test-wordpress' ); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong><?php echo esc_html( $jadwal_tgl ); ?></strong></td>
                                        <td><?php echo esc_html( $jadwal_tmpt ); ?></td>
                                        <td><?php echo esc_html( $jadwal_kota ); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Sidebar Sticky Form Pendaftaran -->
                <aside id="form-daftar-sidebar" class="detail-sidebar-col">
                    <div class="sidebar-form-card">
                        <form id="sidebar-registration-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
                            <input type="hidden" name="action" value="fc_submit_pendaftaran">
                            <?php wp_nonce_field( 'fc_daftar_nonce_action', 'fc_daftar_nonce' ); ?>
                            <!-- Honeypot anti-spam -->
                            <div class="screen-reader-text" aria-hidden="true">
                                <label for="fc_website_hp">Website</label>
                                <input type="text" id="fc_website_hp" name="fc_website_hp" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="sf-nama"><?php esc_html_e( 'Nama Lengkap', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="text" id="sf-nama" name="nama_lengkap" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="sf-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="text" id="sf-perusahaan" name="nama_perusahaan" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="sf-email"><?php esc_html_e( 'Email', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="email" id="sf-email" name="email" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="sf-hp"><?php esc_html_e( 'No Hp', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="tel" id="sf-hp" name="no_hp" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="sf-judul"><?php esc_html_e( 'Judul Pelatihan', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="text" id="sf-judul" name="judul_pelatihan" class="form-control-pill" value="<?php echo esc_attr( $judul ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="sf-pesan"><?php esc_html_e( 'Pesan', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="text" id="sf-pesan" name="pesan" class="form-control-pill" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <button type="submit" class="btn btn-primary btn-pill btn-block">
                                <?php esc_html_e( 'Daftar Pelatihan Sekarang', 'test-wordpress' ); ?>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </section>

        <!-- 5. PELATIHAN TERKAIT -->
        <section class="related-training-section">
            <div class="container">
                <h2 class="catalog-section__title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'test-wordpress' ); ?></h2>
                <div class="training-grid">
                    <?php
                    $related = new WP_Query(
                        array(
                            'post_type'      => 'pelatihan',
                            'posts_per_page' => 3,
                            'post__not_in'   => array( $post_id ),
                        )
                    );
                    if ( $related->have_posts() ) :
                        while ( $related->have_posts() ) :
                            $related->the_post();
                            get_template_part(
                                'template-parts/card-pelatihan',
                                null,
                                array(
                                    'title'    => get_the_title(),
                                    'url'      => get_permalink(),
                                    'badge'    => get_post_meta( get_the_ID(), '_fc_metode', true ) ?: 'Online',
                                    'category' => 'K3 & Safety',
                                    'location' => get_post_meta( get_the_ID(), '_fc_lokasi', true ) ?: 'Yogyakarta',
                                    'date'     => get_post_meta( get_the_ID(), '_fc_tanggal', true ) ?: '12 September 2026',
                                    'image'    => get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ?: '',
                                )
                            );
                        endwhile;
                        wp_reset_postdata();
                    else :
                        for ( $i = 1; $i <= 3; $i++ ) {
                            get_template_part(
                                'template-parts/card-pelatihan',
                                null,
                                array(
                                    'title'    => 'Pelatihan Ahli K3 Umum',
                                    'url'      => home_url( '/' ),
                                    'badge'    => 'Online',
                                    'category' => 'K3 & Safety',
                                    'location' => 'Yogyakarta',
                                    'date'     => '12 September 2026',
                                )
                            );
                        }
                    endif;
                    ?>
                </div>
            </div>
        </section>
    </main>

<?php
endwhile;

get_footer();