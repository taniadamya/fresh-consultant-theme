<?php
/**
 * Template Name: Form Pendaftaran Bertahap
 */
get_header(); ?>

<section class="daftar-wrap">
	<div class="container">
		<div class="daftar-card">

			<div class="daftar-side">
				<h1>Pendaftaran Pelatihan</h1>
				<p>Lengkapi data secara bertahap</p>
				<img src="<?php echo fc_img( 'foto-pekerja.png' ); ?>" alt="">
			</div>

			<div class="daftar-main">
				<h2>Daftarkan kebutuhan pelatihan Anda</h2>

				<div class="steps">
					<span class="step-bar active"></span>
					<span class="step-bar"></span>
					<span class="step-bar"></span>
				</div>
				<div class="steps-label">
					<span id="step-text">Langkah 1 dari 3</span>
					<span id="step-name">Informasi Pelatihan</span>
				</div>

				<form id="form-bertahap" class="fc-form" novalidate>
					<input type="hidden" name="action" value="fc_daftar_bertahap">
					<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fc_daftar' ) ); ?>">

					<!-- Langkah 1 -->
					<div class="step-panel active" data-step="1" data-name="Informasi Pelatihan">
						<h3 class="step-title">Informasi Pelatihan</h3>
						<div class="grid-2">
							<div class="field">
								<label for="judul">Judul Pelatihan <span>*</span></label>
								<input type="text" id="judul" name="judul" placeholder="Masukkan judul pelatihan" required>
								<small class="error-msg"></small>
							</div>
							<div class="field">
								<label for="jumlah">Jumlah Peserta <span>*</span></label>
								<input type="number" id="jumlah" name="jumlah" min="1" placeholder="Contoh : 10 Peserta" required>
								<small class="error-msg"></small>
							</div>
						</div>
						<div class="field">
							<label for="perusahaan">Nama Perusahaan <span>*</span></label>
							<input type="text" id="perusahaan" name="perusahaan" placeholder="Masukkan nama perusahaan" required>
							<small class="error-msg"></small>
						</div>
					</div>

					<!-- Langkah 2 -->
					<div class="step-panel" data-step="2" data-name="Data Kontak">
						<h3 class="step-title">Data Kontak</h3>
						<div class="field">
							<label for="nama">Nama Lengkap <span>*</span></label>
							<input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
							<small class="error-msg"></small>
						</div>
						<div class="grid-2">
							<div class="field">
								<label for="email">Email <span>*</span></label>
								<input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
								<small class="error-msg"></small>
							</div>
							<div class="field">
								<label for="hp">No Hp <span>*</span></label>
								<input type="tel" id="hp" name="hp" placeholder="Masukkan nomor HP Anda" required>
								<small class="error-msg"></small>
							</div>
						</div>
					</div>

					<!-- Langkah 3 -->
					<div class="step-panel" data-step="3" data-name="Kebutuhan Pelatihan">
						<h3 class="step-title">Kebutuhan Pelatihan</h3>
						<div class="field">
							<label for="pesan">Kebutuhan / Pesan <span>*</span></label>
							<textarea id="pesan" name="pesan" rows="5" placeholder="Jelaskan kebutuhan pelatihan Anda" required></textarea>
							<small class="error-msg"></small>
						</div>
					</div>

					<div class="step-actions">
						<button type="button" class="btn btn-outline" id="btn-prev" hidden>Kembali</button>
						<button type="button" class="btn btn-primary" id="btn-next">Selanjutnya &rsaquo;</button>
						<button type="submit" class="btn btn-primary" id="btn-submit" hidden>Kirim</button>
					</div>
				</form>
			</div>

		</div>
	</div>
</section>

<?php get_footer(); ?>