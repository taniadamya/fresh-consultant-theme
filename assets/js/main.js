document.addEventListener('DOMContentLoaded', function () {

	/* =========================================
	   0. Fungsi bersama: notifikasi (toast)
	   ========================================= */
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

	/* =========================================
	   4. Form bertahap (halaman 3)
	   ========================================= */
	var formB = document.getElementById('form-bertahap');
	if (formB) {
		var panels = formB.querySelectorAll('.step-panel');
		var bars = document.querySelectorAll('.step-bar');
		var btnPrev = document.getElementById('btn-prev');
		var btnNext = document.getElementById('btn-next');
		var btnSubmit = document.getElementById('btn-submit');
		var langkah = 1;

		function errorField(el, teks) {
			var w = el.closest('.field');
			w.classList.toggle('has-error', !!teks);
			w.querySelector('.error-msg').textContent = teks || '';
		}

		function validasiLangkah(n) {
			var ok = true;
			formB.querySelector('[data-step="' + n + '"]').querySelectorAll('[required]').forEach(function (el) {
				var v = el.value.trim();
				errorField(el, '');
				if (!v) {
					errorField(el, 'Kolom ini wajib diisi.');
					ok = false;
				} else if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
					errorField(el, 'Format email tidak valid.');
					ok = false;
				} else if (el.type === 'tel' && !/^[0-9+\-\s]{8,16}$/.test(v)) {
					errorField(el, 'Nomor HP tidak valid (8-16 digit).');
					ok = false;
				} else if (el.type === 'number' && Number(v) < 1) {
					errorField(el, 'Minimal 1 peserta.');
					ok = false;
				}
			});
			return ok;
		}

		function tampilLangkah(n) {
			langkah = n;
			panels.forEach(function (p) { p.classList.toggle('active', Number(p.dataset.step) === n); });
			bars.forEach(function (b, i) { b.classList.toggle('active', i < n); });
			document.getElementById('step-text').textContent = 'Langkah ' + n + ' dari 3';
			document.getElementById('step-name').textContent = formB.querySelector('[data-step="' + n + '"]').dataset.name;
			btnPrev.hidden = n === 1;
			btnNext.hidden = n === 3;
			btnSubmit.hidden = n !== 3;
		}

		btnNext.addEventListener('click', function () {
			if (validasiLangkah(langkah)) {
				tampilLangkah(langkah + 1);
			} else {
				tampilToast('Lengkapi isian pada langkah ini.', 'error');
			}
		});

		btnPrev.addEventListener('click', function () {
			tampilLangkah(langkah - 1);
		});

		formB.addEventListener('input', function (e) {
			if (e.target.closest('.field')) errorField(e.target, '');
		});

		formB.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validasiLangkah(3)) {
				tampilToast('Lengkapi isian pada langkah ini.', 'error');
				return;
			}

			btnSubmit.disabled = true;
			btnSubmit.textContent = 'Mengirim...';

			fetch(fcData.ajaxUrl, { method: 'POST', body: new FormData(formB) })
				.then(function (r) { return r.json(); })
				.then(function (h) {
					if (h.success) {
						tampilToast(h.data.message, 'success');
						formB.reset();
						tampilLangkah(1);
					} else {
						tampilToast(h.data.message || 'Terjadi kesalahan.', 'error');
					}
				})
				.catch(function () {
					tampilToast('Gagal terhubung ke server. Coba lagi.', 'error');
				})
				.finally(function () {
					btnSubmit.disabled = false;
					btnSubmit.textContent = 'Kirim';
				});
		});
	}
});