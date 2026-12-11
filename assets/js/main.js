document.addEventListener('DOMContentLoaded', function () {

	/* =========================================
	   1. Menu hamburger (HP)
	   ========================================= */
	var navToggle = document.getElementById('nav-toggle');
	var mainNav = document.getElementById('main-nav');
	if (navToggle && mainNav) {
		navToggle.addEventListener('click', function () {
			var terbuka = mainNav.classList.toggle('open');
			navToggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
		});
	}

	/* =========================================
	   2. Tab navigasi: tandai tab aktif saat scroll
	   ========================================= */
	var tabs = document.querySelectorAll('#detail-tabs a');
	if (tabs.length) {
		var sections = [];
		tabs.forEach(function (tab) {
			var target = document.querySelector(tab.getAttribute('href'));
			if (target) sections.push({ tab: tab, el: target });
		});

		window.addEventListener('scroll', function () {
			var posisi = window.scrollY + 200;
			var aktif = sections[0];
			sections.forEach(function (s) {
				if (s.el.offsetTop <= posisi) aktif = s;
			});
			tabs.forEach(function (t) { t.classList.remove('active'); });
			if (aktif) aktif.tab.classList.add('active');
		});
	}

	/* =========================================
	   3. Form pendaftaran: validasi + kirim AJAX
	   ========================================= */
	var form = document.getElementById('form-pendaftaran');
	if (form) {

		var pesanErrorKosong = 'Kolom ini wajib diisi.';

		function setError(field, teks) {
			var wrap = field.closest('.field');
			wrap.classList.add('has-error');
			wrap.querySelector('.error-msg').textContent = teks;
		}

		function clearError(field) {
			var wrap = field.closest('.field');
			wrap.classList.remove('has-error');
			wrap.querySelector('.error-msg').textContent = '';
		}

		function validasi() {
			var valid = true;
			form.querySelectorAll('input[required], textarea[required]').forEach(function (el) {
				clearError(el);
				var nilai = el.value.trim();
				if (!nilai) {
					setError(el, pesanErrorKosong);
					valid = false;
				} else if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nilai)) {
					setError(el, 'Format email tidak valid.');
					valid = false;
				} else if (el.type === 'tel' && !/^[0-9+\-\s]{8,16}$/.test(nilai)) {
					setError(el, 'Nomor HP tidak valid (8-16 digit).');
					valid = false;
				}
			});
			return valid;
		}

		// Hapus pesan error saat pengguna mengetik lagi
		form.addEventListener('input', function (e) {
			if (e.target.closest('.field')) clearError(e.target);
		});

		// Notifikasi (toast)
		function tampilToast(teks, tipe) {
			var toast = document.createElement('div');
			toast.className = 'toast toast-' + tipe;
			toast.textContent = teks;
			document.body.appendChild(toast);
			setTimeout(function () { toast.classList.add('show'); }, 10);
			setTimeout(function () {
				toast.classList.remove('show');
				setTimeout(function () { toast.remove(); }, 300);
			}, 4000);
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validasi()) {
				tampilToast('Periksa kembali isian Anda.', 'error');
				return;
			}

			var tombol = form.querySelector('button[type="submit"]');
			var teksAsli = tombol.textContent;
			tombol.disabled = true;
			tombol.textContent = 'Mengirim...';

			fetch(fcData.ajaxUrl, { method: 'POST', body: new FormData(form) })
				.then(function (res) { return res.json(); })
				.then(function (hasil) {
					if (hasil.success) {
						tampilToast(hasil.data.message, 'success');
						form.reset();
					} else {
						tampilToast(hasil.data.message || 'Terjadi kesalahan.', 'error');
					}
				})
				.catch(function () {
					tampilToast('Gagal terhubung ke server. Coba lagi.', 'error');
				})
				.finally(function () {
					tombol.disabled = false;
					tombol.textContent = teksAsli;
				});
		});
	}
});