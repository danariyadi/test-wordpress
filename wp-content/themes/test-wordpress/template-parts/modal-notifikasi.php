<?php
/**
 * Komponen Notifikasi Sukses / Gagal untuk Formulir.
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! isset( $_GET['fc_status'] ) ) {
    return;
}

$status = sanitize_text_field( wp_unslash( $_GET['fc_status'] ) );
$msg    = isset( $_GET['fc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['fc_msg'] ) ) : '';

$is_success = ( 'success' === $status );
if ( $is_success ) {
    $success_messages = array(
        'penyelenggara' => __( 'Terima kasih! Pendaftaran sebagai penyelenggara pelatihan berhasil dikirim dan tercatat. Tim kami akan segera menghubungi Anda.', 'test-wordpress' ),
        'peserta'       => __( 'Terima kasih! Pendaftaran peserta pelatihan berhasil dikirim dan tercatat. Tim kami akan segera menghubungi Anda.', 'test-wordpress' ),
    );
    $alert_text = isset( $success_messages[ $msg ] )
        ? $success_messages[ $msg ]
        : __( 'Terima kasih! Pendaftaran pelatihan Anda berhasil dikirim dan tercatat. Tim kami akan segera menghubungi Anda.', 'test-wordpress' );
} else {
    $alert_text = __( 'Mohon maaf, pengiriman gagal. Pastikan semua kolom wajib (Nama, Perusahaan, Email valid, No HP minimal 8 digit) sudah diisi dengan benar.', 'test-wordpress' );

    if ( 'nonce' === $msg ) {
        $alert_text = __( 'Sesi formulir kadaluarsa demi keamanan. Silakan muat ulang halaman dan coba kirim kembali.', 'test-wordpress' );
    }
}
?>

<div class="fc-toast-wrap" role="status" aria-live="polite">
    <div class="container">
        <div class="fc-alert <?php echo $is_success ? 'fc-alert--success' : 'fc-alert--error'; ?>" id="fc-status-alert">
            <div class="fc-alert__content">
                <strong><?php echo $is_success ? esc_html__( 'Berhasil!', 'test-wordpress' ) : esc_html__( 'Gagal!', 'test-wordpress' ); ?></strong>
                <span><?php echo esc_html( $alert_text ); ?></span>
            </div>
            <button type="button" class="fc-alert__close" onclick="this.closest('.fc-toast-wrap').remove();" aria-label="<?php esc_attr_e( 'Tutup notifikasi', 'test-wordpress' ); ?>">&times;</button>
        </div>
    </div>
</div>