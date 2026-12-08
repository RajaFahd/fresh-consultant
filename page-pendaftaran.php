<?php
/* Template Name: Pendaftaran Pelatihan */
get_header();
$chosen_training = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : '';
?>
<main>
	<section class="fc-register"><div class="fc-container"><div class="fc-register__card">
		<aside class="fc-register__side"><div><span class="fc-eyebrow" style="color:#afc8ff">Fresh Consultant</span><h2>Pendaftaran Pelatihan</h2><p>Lengkapi data secara bertahap. Tim kami akan menghubungi Anda untuk konfirmasi.</p></div><div><strong>PT FRESH GALANG MANDIRI</strong><p>Pelatihan kompetensi dan keselamatan kerja.</p></div></aside>
		<div class="fc-register__form"><h1>Daftarkan kebutuhan pelatihan Anda</h1><div class="fc-form-notice" data-form-notice role="alert" aria-live="polite"></div>
			<div class="fc-progress" aria-label="Langkah pendaftaran"><span class="is-active"></span><span></span><span></span></div><div class="fc-step-label"><span data-step-counter>Langkah 1 dari 3</span><span data-step-name>Kebutuhan Pelatihan</span></div>
			<?php fresh_consultant_form_start( 'fc-multistep-form' ); ?><input type="hidden" name="fc_form_type" value="registration">
			<div class="fc-form-step is-active" data-form-step="1"><h2 class="fc-step-title">Informasi Pelatihan</h2><div class="fc-form-grid">
				<?php fresh_consultant_field( 'fc_training_title', 'Judul Pelatihan', 'Masukan judul pelatihan', 'text', true ); ?><?php fresh_consultant_field( 'fc_participants', 'Jumlah Peserta', 'Contoh: 10 peserta', 'number', true ); ?><?php fresh_consultant_field( 'fc_company', 'Nama Perusahaan', 'Masukan nama perusahaan', 'text', true, 'fc-field--full' ); ?>
			</div><div class="fc-form-actions"><button class="fc-button" type="button" data-next>Selanjutnya <span aria-hidden="true">›</span></button></div></div>
			<div class="fc-form-step" data-form-step="2"><h2 class="fc-step-title">Informasi Kontak</h2><div class="fc-form-grid">
				<?php fresh_consultant_field( 'fc_name', 'Nama Lengkap', 'Masukan nama lengkap Anda', 'text', true ); ?><?php fresh_consultant_field( 'fc_phone', 'No. HP', 'Masukan nomor HP Anda', 'tel', true ); ?><?php fresh_consultant_field( 'fc_email', 'Email', 'nama@perusahaan.com', 'email', true, 'fc-field--full' ); ?>
			</div><div class="fc-form-actions"><button class="fc-button fc-button--light" type="button" data-previous>‹ Kembali</button><button class="fc-button" type="button" data-next>Selanjutnya <span aria-hidden="true">›</span></button></div></div>
			<div class="fc-form-step" data-form-step="3"><h2 class="fc-step-title">Kebutuhan Tambahan</h2><div class="fc-form-grid">
				<?php fresh_consultant_field( 'fc_message', 'Pesan', 'Tuliskan kebutuhan atau jadwal yang diinginkan', 'textarea', true, 'fc-field--full' ); ?>
			</div><div class="fc-form-actions"><button class="fc-button fc-button--light" type="button" data-previous>‹ Kembali</button><button class="fc-button" type="submit">Kirim Pendaftaran <span aria-hidden="true">✓</span></button></div></div>
			</form>
		</div>
	</div></div></section>
</main>
<?php get_footer(); ?>
