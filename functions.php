<?php
/** Fresh Consultant theme setup. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fresh_consultant_setup() {
	load_theme_textdomain( 'fresh-consultant', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 100, 'width' => 280, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array( 'primary' => __( 'Navigasi utama', 'fresh-consultant' ) ) );
	add_image_size( 'fc-course-card', 480, 360, true );
}
add_action( 'after_setup_theme', 'fresh_consultant_setup' );

function fresh_consultant_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'fresh-consultant-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_script( 'fresh-consultant-script', get_template_directory_uri() . '/assets/js/theme.js', array(), $version, true );
	wp_localize_script( 'fresh-consultant-script', 'freshConsultant', array(
		'homeUrl' => home_url( '/' ),
		'success' => __( 'Terima kasih! Permintaan Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ),
		'failed' => __( 'Pesan belum dapat dikirim. Silakan coba kembali atau hubungi kami melalui telepon.', 'fresh-consultant' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'fresh_consultant_assets' );

function fresh_consultant_register_training() {
	$labels = array(
		'name' => __( 'Pelatihan', 'fresh-consultant' ),
		'singular_name' => __( 'Pelatihan', 'fresh-consultant' ),
		'add_new_item' => __( 'Tambah Pelatihan', 'fresh-consultant' ),
		'edit_item' => __( 'Edit Pelatihan', 'fresh-consultant' ),
		'view_item' => __( 'Lihat Pelatihan', 'fresh-consultant' ),
		'search_items' => __( 'Cari Pelatihan', 'fresh-consultant' ),
		'not_found' => __( 'Belum ada pelatihan.', 'fresh-consultant' ),
	);
	register_post_type( 'fc_training', array(
		'labels' => $labels,
		'public' => true,
		'has_archive' => true,
		'rewrite' => array( 'slug' => 'pelatihan' ),
		'menu_icon' => 'dashicons-welcome-learn-more',
		'show_in_rest' => true,
		'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
	) );
	register_taxonomy( 'fc_training_type', 'fc_training', array(
		'labels' => array( 'name' => __( 'Jenis Sertifikasi', 'fresh-consultant' ), 'singular_name' => __( 'Jenis Sertifikasi', 'fresh-consultant' ) ),
		'public' => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite' => array( 'slug' => 'jenis-pelatihan' ),
	) );
}
add_action( 'init', 'fresh_consultant_register_training' );

function fresh_consultant_seed_pages() {
	$pages = array(
		'tentang-kami' => array( 'title' => 'Tentang Kami', 'content' => '<p>PT Fresh Galang Mandiri menyediakan program pelatihan dan sertifikasi kompetensi untuk mendukung keselamatan dan pengembangan tenaga kerja Indonesia.</p><p>Tim kami berpengalaman mendampingi perusahaan dan tenaga kerja melalui pelatihan yang relevan, instruktur kompeten, serta materi yang aplikatif.</p>', 'template' => '' ),
		'pendaftaran' => array( 'title' => 'Pendaftaran Pelatihan', 'content' => '', 'template' => 'page-pendaftaran.php' ),
		'kontak' => array( 'title' => 'Kontak', 'content' => '', 'template' => 'page-kontak.php' ),
		'artikel' => array( 'title' => 'Artikel', 'content' => '', 'template' => 'page-artikel.php' ),
		'aktivitas' => array( 'title' => 'Aktivitas', 'content' => '<p>Ikuti informasi kegiatan, program pelatihan, dan aktivitas Fresh Consultant. Hubungi kami untuk jadwal kegiatan terbaru.</p>', 'template' => '' ),
	);
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			if ( $page['template'] && ! get_page_template_slug( $existing->ID ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $page['template'] );
			}
			continue;
		}
		$page_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page['title'], 'post_name' => $slug, 'post_content' => $page['content'] ) );
		if ( ! is_wp_error( $page_id ) && $page['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		}
	}
}
add_action( 'after_switch_theme', 'fresh_consultant_seed_pages' );
add_action( 'after_switch_theme', 'fresh_consultant_register_training' );
add_action( 'after_switch_theme', 'fresh_consultant_seed_trainings' );
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

/** Add editable starter programs on activation when the site has no courses yet. */
function fresh_consultant_seed_trainings() {
	if ( get_posts( array( 'post_type' => 'fc_training', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
		return;
	}

	$course_types = array(
		'sertifikasi' => 'Sertifikasi',
		'non-sertifikasi' => 'Non Sertifikasi',
	);
	foreach ( $course_types as $slug => $label ) {
		if ( ! term_exists( $slug, 'fc_training_type' ) ) {
			wp_insert_term( $label, 'fc_training_type', array( 'slug' => $slug ) );
		}
	}

	$courses = array(
		array(
			'title' => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'slug' => 'tkbt-tingkat-2',
			'type' => 'sertifikasi',
			'mode' => 'Tatap Muka (Offline)',
			'certificate' => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'excerpt' => 'Program pembinaan dan sertifikasi tenaga kerja bangunan tinggi tingkat 2 untuk mendukung kompetensi serta praktik kerja aman di ketinggian.',
			'content' => '<p>Program Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 membantu peserta mengenali potensi bahaya saat bekerja di ketinggian dan menerapkan metode kerja yang aman. Materi menggabungkan pembelajaran teori, diskusi, dan praktik yang relevan dengan kondisi lapangan.</p><p>Peserta yang memenuhi ketentuan dan lulus evaluasi memperoleh sertifikat kompetensi KEMNAKER RI. Hubungi tim kami untuk persyaratan, jadwal, dan konfirmasi program.</p>',
		),
		array(
			'title' => 'Pelatihan Ahli K3 Umum',
			'slug' => 'pelatihan-ahli-k3-umum',
			'type' => 'sertifikasi',
			'mode' => 'Online',
			'certificate' => 'Informasi sertifikasi dikonfirmasi sesuai program',
			'excerpt' => 'Tingkatkan pemahaman dan kompetensi keselamatan dan kesehatan kerja untuk penerapan di lingkungan perusahaan.',
			'content' => '<p>Pelatihan Ahli K3 Umum membahas prinsip keselamatan dan kesehatan kerja, identifikasi bahaya, pengendalian risiko, serta dukungan terhadap penerapan sistem K3 di perusahaan.</p><p>Rincian persyaratan, jadwal, dan skema sertifikasi dapat dikonfirmasi melalui formulir pendaftaran.</p>',
		),
		array(
			'title' => 'Bekerja Aman di Ketinggian',
			'slug' => 'bekerja-aman-di-ketinggian',
			'type' => 'non-sertifikasi',
			'mode' => 'Tatap Muka (Offline)',
			'certificate' => 'Sertifikat penyelesaian pelatihan',
			'excerpt' => 'Kenali risiko kerja di ketinggian dan praktikkan langkah pencegahan yang tepat untuk mengurangi risiko cedera.',
			'content' => '<p>Jatuh dari ketinggian merupakan salah satu risiko utama di lokasi konstruksi. Pelatihan ini membantu peserta mengenali bahaya pada tangga, perancah, atap, dan struktur lain, lalu memilih metode kerja aman serta pengendalian risiko yang sesuai.</p><p>Materi dapat disesuaikan dengan kebutuhan dan aktivitas kerja perusahaan.</p>',
		),
		array(
			'title' => 'Kesadaran K3 di Tempat Kerja',
			'slug' => 'kesadaran-k3-di-tempat-kerja',
			'type' => 'non-sertifikasi',
			'mode' => 'Tatap Muka (Offline)',
			'certificate' => 'Sertifikat penyelesaian pelatihan',
			'excerpt' => 'Bangun kebiasaan kerja aman melalui pengenalan bahaya dan peran setiap pekerja dalam keselamatan kerja.',
			'content' => '<p>Pelatihan pengenalan K3 untuk membantu pekerja mengenali bahaya di lingkungan kerja, memahami prosedur keselamatan dasar, dan berpartisipasi dalam pencegahan insiden.</p>',
		),
		array(
			'title' => 'Pertolongan Pertama pada Kecelakaan',
			'slug' => 'pertolongan-pertama-pada-kecelakaan',
			'type' => 'non-sertifikasi',
			'mode' => 'Tatap Muka (Offline)',
			'certificate' => 'Sertifikat penyelesaian pelatihan',
			'excerpt' => 'Pelajari respons awal dan langkah pertolongan pertama yang tepat saat terjadi keadaan darurat.',
			'content' => '<p>Peserta mempelajari prinsip respons awal, komunikasi keadaan darurat, dan praktik pertolongan pertama yang sesuai dengan materi pelatihan.</p>',
		),
		array(
			'title' => 'Tanggap Darurat dan Evakuasi',
			'slug' => 'tanggap-darurat-dan-evakuasi',
			'type' => 'non-sertifikasi',
			'mode' => 'Tatap Muka (Offline)',
			'certificate' => 'Sertifikat penyelesaian pelatihan',
			'excerpt' => 'Siapkan peserta memahami peran dan prosedur evakuasi ketika menghadapi kondisi darurat.',
			'content' => '<p>Program ini membahas kesiapsiagaan, komunikasi, jalur evakuasi, dan koordinasi dasar saat keadaan darurat di tempat kerja.</p>',
		),
	);

	foreach ( $courses as $course ) {
		$post_id = wp_insert_post( array(
			'post_type' => 'fc_training',
			'post_status' => 'publish',
			'post_title' => $course['title'],
			'post_name' => $course['slug'],
			'post_excerpt' => $course['excerpt'],
			'post_content' => $course['content'],
		) );
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		wp_set_object_terms( $post_id, $course['type'], 'fc_training_type' );
		update_post_meta( $post_id, 'fc_training_mode', $course['mode'] );
		update_post_meta( $post_id, 'fc_training_city', 'Yogyakarta' );
		update_post_meta( $post_id, 'fc_training_date', 'Hubungi kami untuk jadwal terbaru' );
		update_post_meta( $post_id, 'fc_training_certificate', $course['certificate'] );
	}
}

function fresh_consultant_training_meta() {
	$fields = array(
		'fc_training_mode' => __( 'Metode pelatihan', 'fresh-consultant' ),
		'fc_training_city' => __( 'Kota', 'fresh-consultant' ),
		'fc_training_date' => __( 'Jadwal pelatihan', 'fresh-consultant' ),
		'fc_training_certificate' => __( 'Sertifikasi', 'fresh-consultant' ),
	);
	foreach ( $fields as $key => $label ) {
		register_post_meta( 'fc_training', $key, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field', 'auth_callback' => function() { return current_user_can( 'edit_posts' ); } ) );
	}
}
add_action( 'init', 'fresh_consultant_training_meta' );

function fresh_consultant_add_training_box() {
	add_meta_box( 'fresh-consultant-training-details', __( 'Informasi Jadwal & Sertifikasi', 'fresh-consultant' ), 'fresh_consultant_render_training_box', 'fc_training', 'normal', 'high' );
}
add_action( 'add_meta_boxes_fc_training', 'fresh_consultant_add_training_box' );

function fresh_consultant_render_training_box( $post ) {
	wp_nonce_field( 'fresh_consultant_save_training', 'fresh_consultant_training_nonce' );
	$fields = array(
		'fc_training_mode' => array( 'Metode pelatihan', 'Contoh: Online atau Tatap Muka' ),
		'fc_training_city' => array( 'Kota', 'Contoh: Yogyakarta' ),
		'fc_training_date' => array( 'Jadwal pelatihan', 'Contoh: 12–16 Agustus 2026' ),
		'fc_training_certificate' => array( 'Informasi sertifikasi', 'Contoh: Sertifikat Kompetensi KEMNAKER RI' ),
	);
	echo '<p>Lengkapi informasi yang akan tampil pada kartu dan detail pelatihan.</p>';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p><label style="display:block;margin-bottom:5px;font-weight:600" for="' . esc_attr( $key ) . '">' . esc_html( $field[0] ) . '</label><input class="widefat" type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $field[1] ) . '"></p>';
	}
}

function fresh_consultant_save_training_meta( $post_id ) {
	if ( ! isset( $_POST['fresh_consultant_training_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_consultant_training_nonce'] ) ), 'fresh_consultant_save_training' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'fc_training_mode', 'fc_training_city', 'fc_training_date', 'fc_training_certificate' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}
}
add_action( 'save_post_fc_training', 'fresh_consultant_save_training_meta' );

function fresh_consultant_request_value( $key ) {
	return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
}

function fresh_consultant_handle_inquiry() {
	$referer = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( 'fc_status', $referer );
	if ( ! isset( $_POST['fc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_nonce'] ) ), 'fc_inquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'fc_status', 'failed', $redirect ) );
		exit;
	}
	if ( ! empty( $_POST['fc_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'fc_status', 'success', $redirect ) );
		exit;
	}

	$name = fresh_consultant_request_value( 'fc_name' );
	$company = fresh_consultant_request_value( 'fc_company' );
	$email = isset( $_POST['fc_email'] ) ? sanitize_email( wp_unslash( $_POST['fc_email'] ) ) : '';
	$phone = fresh_consultant_request_value( 'fc_phone' );
	$title = fresh_consultant_request_value( 'fc_training_title' );
	$participants = fresh_consultant_request_value( 'fc_participants' );
	$form_type = fresh_consultant_request_value( 'fc_form_type' );
	$message = sanitize_textarea_field( isset( $_POST['fc_message'] ) ? wp_unslash( $_POST['fc_message'] ) : '' );
	$errors = ( '' === $name || '' === $company || '' === $phone || '' === $title || '' === $message || ! is_email( $email ) || ( 'registration' === $form_type && '' === $participants ) || ( '' !== $participants && ( ! ctype_digit( $participants ) || (int) $participants < 1 ) ) );
	if ( $errors ) {
		wp_safe_redirect( add_query_arg( 'fc_status', 'failed', $redirect ) );
		exit;
	}

	$recipient = sanitize_email( get_option( 'admin_email' ) );
	$subject = sprintf( '[Fresh Consultant] Permintaan pelatihan: %s', $title );
	$body = "Permintaan pelatihan baru dari situs Fresh Consultant\n\nNama: {$name}\nPerusahaan: {$company}\nEmail: {$email}\nNo. HP: {$phone}\nPelatihan: {$title}\nJumlah peserta: {$participants}\n\nPesan / kebutuhan:\n{$message}";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	$status = wp_mail( $recipient, $subject, $body, $headers ) ? 'success' : 'failed';
	wp_safe_redirect( add_query_arg( 'fc_status', $status, $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_fc_inquiry', 'fresh_consultant_handle_inquiry' );
add_action( 'admin_post_fc_inquiry', 'fresh_consultant_handle_inquiry' );

function fresh_consultant_form_start( $class = '' ) {
	?>
	<form class="<?php echo esc_attr( $class ); ?> fc-inquiry-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="fc_inquiry">
		<?php wp_nonce_field( 'fc_inquiry', 'fc_nonce' ); ?>
		<div class="fc-honeypot" aria-hidden="true"><label><?php esc_html_e( 'Biarkan kosong', 'fresh-consultant' ); ?><input type="text" name="fc_website" tabindex="-1" autocomplete="off"></label></div>
	<?php
}

function fresh_consultant_field( $key, $label, $placeholder, $type = 'text', $required = true, $class = '' ) {
	?>
	<div class="fc-field <?php echo esc_attr( $class ); ?>">
		<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?><?php if ( $required ) : ?> <span class="required" aria-hidden="true">*</span><?php endif; ?></label>
		<?php if ( 'textarea' === $type ) : ?>
			<textarea class="fc-textarea" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $required ? 'required' : ''; ?>></textarea>
		<?php else : ?>
			<input class="fc-input" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $type ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $required ? 'required' : ''; ?> <?php echo 'email' === $type ? 'autocomplete="email"' : ''; ?>>
		<?php endif; ?>
	</div>
	<?php
}

function fresh_consultant_footer_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Fresh Consultant">
		<span class="fc-brand__mark" aria-hidden="true">F</span><span class="fc-brand__name">FRESH<span>Consultant</span></span>
	</a>
	<?php
}
