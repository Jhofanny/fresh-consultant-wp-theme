/**
 * main.js — Fresh Consultant
 *
 * - Tab detail: klik tab menggulir ke seksi + menandai tab aktif
 *   (scroll-spy via IntersectionObserver).
 * - Accordion modul: buka/tutup grup.
 * - Form sidebar: submit via fetch ke admin-post.php, tampilkan
 *   notifikasi + error per field; tanpa JS form tetap terkirim biasa.
 * - Form pendaftaran 3 langkah (page-pendaftaran.php).
 * - Animasi reveal: konten default terlihat; observer hanya menambah
 *   class .in untuk transisi masuk.
 */
(function () {
	'use strict';

	// Tandai JS aktif supaya animasi reveal boleh menyembunyikan konten
	// sementara (tanpa JS konten langsung terlihat).
	document.documentElement.classList.add('fc-js');

	/* ---------- Tab detail + scroll-spy ---------- */
	var tabLinks = document.querySelectorAll('.fc-tabs__link');
	var sections = document.querySelectorAll('.fc-detail-section[data-section]');

	// Sembunyikan tab yang seksinya tidak ada di halaman ini.
	tabLinks.forEach(function (link) {
		if (!document.querySelector(link.getAttribute('href'))) {
			link.style.display = 'none';
		}
	});

	function setActiveTab(id) {
		tabLinks.forEach(function (link) {
			link.classList.toggle('is-active', link.getAttribute('data-tab') === id);
		});
	}

	tabLinks.forEach(function (link) {
		link.addEventListener('click', function (event) {
			var target = document.querySelector(link.getAttribute('href'));
			if (!target) {
				return;
			}
			event.preventDefault();
			setActiveTab(link.getAttribute('data-tab'));
			target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			history.replaceState(null, '', link.getAttribute('href'));
		});
	});

	if ('IntersectionObserver' in window && sections.length) {
		var spy = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					setActiveTab(entry.target.getAttribute('data-section'));
				}
			});
		}, { rootMargin: '-20% 0px -70% 0px' });
		sections.forEach(function (section) { spy.observe(section); });
	}

	/* ---------- Accordion modul ---------- */
	document.querySelectorAll('.fc-acc__head').forEach(function (head) {
		head.addEventListener('click', function () {
			var acc = head.closest('.fc-acc');
			var open = acc.classList.toggle('is-open');
			head.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});

	/* ---------- Form sidebar (AJAX) ---------- */
	var sidebarForm = document.querySelector('.fc-form-card');
	if (sidebarForm) {
		var notice = sidebarForm.querySelector('[data-fc-notice]');

		function showNotice(text, ok) {
			notice.hidden = false;
			notice.textContent = text;
			notice.classList.toggle('fc-notice--success', ok);
			notice.classList.toggle('fc-notice--error', !ok);
		}

		function clearFieldErrors() {
			sidebarForm.querySelectorAll('.fc-field--error').forEach(function (field) {
				field.classList.remove('fc-field--error');
				var msg = field.querySelector('.fc-field-msg');
				if (msg) {
					msg.textContent = '';
				}
			});
		}

		sidebarForm.addEventListener('submit', function (event) {
			event.preventDefault();
			clearFieldErrors();
			notice.hidden = true;

			var submitBtn = sidebarForm.querySelector('button[type="submit"]');
			submitBtn.disabled = true;

			// Pakai getAttribute: input bernama "action" menutupi properti
			// form.action (mengembalikan elemen, bukan URL).
			fetch(sidebarForm.getAttribute('action'), {
				method: 'POST',
				body: new FormData(sidebarForm),
				credentials: 'same-origin'
			})
				.then(function (response) { return response.json(); })
				.then(function (data) {
					if (data.success) {
						showNotice(data.data.message, true);
						// reset() mengembalikan judul ke nilai awal (atribut value).
						sidebarForm.reset();
					} else {
						showNotice(data.data.message || 'Pendaftaran gagal.', false);
						var errors = data.data.errors || {};
						Object.keys(errors).forEach(function (key) {
							var input = sidebarForm.querySelector('[name="' + key + '"]');
							if (!input) {
								return;
							}
							var field = input.closest('.fc-field');
							if (!field) {
								return;
							}
							field.classList.add('fc-field--error');
							var msg = field.querySelector('.fc-field-msg');
							if (msg) {
								msg.textContent = errors[key];
							}
						});
					}
					notice.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
				})
				.catch(function () {
					showNotice('Terjadi kesalahan jaringan. Silakan coba lagi.', false);
				})
				.finally(function () {
					submitBtn.disabled = false;
				});
		});
	}

	/* ---------- Form pendaftaran 3 langkah ---------- */
	var stepsForm = document.querySelector('[data-fc-steps]');
	if (stepsForm) {
		var steps = Array.prototype.slice.call(stepsForm.querySelectorAll('.fc-step'));
		var current = 0;

		var progressSegs = stepsForm.querySelectorAll('[data-fc-seg]');
		var stepLabel = stepsForm.querySelector('[data-fc-step-label]');
		var stepName = stepsForm.querySelector('[data-fc-step-name]');
		var stepNames = ['Kebutuhan Pelatihan', 'Data Kontak', 'Pesan & Konfirmasi'];

		function showStep(index) {
			current = index;
			steps.forEach(function (step, i) {
				step.hidden = i !== index;
			});
			if (progressSegs) {
				progressSegs.forEach(function (seg, i) {
					seg.classList.toggle('is-done', i <= index);
				});
			}
			if (stepLabel) {
				stepLabel.textContent = 'Langkah ' + (index + 1) + ' dari ' + steps.length;
			}
			if (stepName) {
				stepName.textContent = stepNames[index] || '';
			}
			// Ringkasan di langkah terakhir.
			if (index === steps.length - 1) {
				fillSummary();
			}
			stepsForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}

		function fieldError(input, message) {
			var field = input.closest('.fc-field');
			if (!field) {
				return false;
			}
			field.classList.add('fc-field--error');
			var msg = field.querySelector('.fc-field-msg');
			if (msg) {
				msg.textContent = message;
			}
			return true;
		}

		function validateStep(index) {
			var valid = true;
			var firstBad = null;
			steps[index].querySelectorAll('[data-required]').forEach(function (input) {
				var field = input.closest('.fc-field');
				if (field) {
					field.classList.remove('fc-field--error');
					// Bersihkan pesan error lama supaya tidak tertinggal
					// setelah field dibetulkan.
					var oldMsg = field.querySelector('.fc-field-msg');
					if (oldMsg) {
						oldMsg.textContent = '';
					}
				}
				var value = input.value.trim();
				if (!value) {
					valid = false;
					fieldError(input, 'Kolom ini wajib diisi.');
					firstBad = firstBad || input;
				} else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
					valid = false;
					fieldError(input, 'Format email tidak valid.');
					firstBad = firstBad || input;
				} else if (input.type === 'tel') {
					// Samakan dengan validasi server (fc_valid_hp): 8–15 digit angka.
					var digits = value.replace(/\D/g, '');
					if (digits.length < 8 || digits.length > 15) {
						valid = false;
						fieldError(input, 'Nomor HP tidak valid (minimal 8 digit angka).');
						firstBad = firstBad || input;
					}
				}
			});
			if (firstBad) {
				firstBad.focus();
			}
			return valid;
		}

		function fillSummary() {
			var summary = stepsForm.querySelector('[data-fc-summary]');
			if (!summary) {
				return;
			}
			var rows = [];
			stepsForm.querySelectorAll('[data-summary]').forEach(function (input) {
				rows.push(
					'<div class="fc-summary__row"><span>' + input.dataset.summary + '</span><strong>' +
					escapeHtml(input.value.trim() || '-') + '</strong></div>'
				);
			});
			summary.innerHTML = rows.join('');
		}

		function escapeHtml(text) {
			var div = document.createElement('div');
			div.textContent = text;
			return div.innerHTML;
		}

		stepsForm.querySelectorAll('[data-next]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (validateStep(current) && current < steps.length - 1) {
					showStep(current + 1);
				}
			});
		});

		stepsForm.querySelectorAll('[data-prev]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (current > 0) {
					showStep(current - 1);
				}
			});
		});

		// Bersihkan error saat pengguna mulai mengetik; ringkasan di
		// langkah terakhir ikut diperbarui.
		stepsForm.querySelectorAll('input, textarea').forEach(function (input) {
			input.addEventListener('input', function () {
				var field = input.closest('.fc-field');
				if (field) {
					field.classList.remove('fc-field--error');
				}
				if (current === steps.length - 1) {
					fillSummary();
				}
			});
		});

		showStep(0);
	}

	/* ---------- Menu hamburger (HP) ---------- */
	var toggle = document.querySelector('.fc-header__toggle');
	var nav = document.getElementById('fc-menu-utama');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.setAttribute('aria-label', 'Buka menu');
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.setAttribute('aria-label', 'Buka menu');
				toggle.focus();
			}
		});
	}

	/* ---------- Animasi reveal (konten tetap terlihat tanpa JS) ---------- */
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var revealObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('in');
					revealObserver.unobserve(entry.target);
				}
			});
		}, { threshold: 0.08 });
		document.querySelectorAll('.reveal').forEach(function (el) {
			revealObserver.observe(el);
		});
	} else {
		document.querySelectorAll('.reveal').forEach(function (el) {
			el.classList.add('in');
		});
	}
})();
