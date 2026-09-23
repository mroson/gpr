/* global RGPDCC */
(function () {
	'use strict';

	if (typeof RGPDCC === 'undefined') {
		return;
	}

	var COOKIE_NAME = RGPDCC.cookieName || 'rgpdcc_consent';
	var COOKIE_DAYS = parseInt(RGPDCC.cookieDays, 10) || 180;

	/* ---------- Utilidades de cookies ---------- */

	function setCookie(name, value, days) {
		var expires = '';
		if (days) {
			var date = new Date();
			date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
			expires = '; expires=' + date.toUTCString();
		}
		document.cookie = name + '=' + encodeURIComponent(value) + expires + '; path=/; SameSite=Lax';
	}

	function getCookie(name) {
		var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
		return match ? decodeURIComponent(match[2]) : null;
	}

	function uuid() {
		return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
			var r = (Math.random() * 16) | 0,
				v = c === 'x' ? r : (r & 0x3) | 0x8;
			return v.toString(16);
		});
	}

	/* ---------- Estado de consentimiento ---------- */

	function getStoredConsent() {
		var raw = getCookie(COOKIE_NAME);
		if (!raw) {
			return null;
		}
		try {
			return JSON.parse(raw);
		} catch (e) {
			return null;
		}
	}

	function buildCategoriesFromDefaults(acceptAll) {
		var categories = {};
		Object.keys(RGPDCC.categories || {}).forEach(function (key) {
			var cat = RGPDCC.categories[key];
			if (cat.locked) {
				categories[key] = true;
			} else {
				categories[key] = acceptAll ? true : !!cat.default;
			}
		});
		return categories;
	}

	function saveConsent(categories, status) {
		var existing = getStoredConsent();
		var consentId = existing && existing.consent_id ? existing.consent_id : uuid();

		var payload = {
			consent_id: consentId,
			status: status,
			categories: categories,
			timestamp: new Date().toISOString()
		};

		setCookie(COOKIE_NAME, JSON.stringify(payload), COOKIE_DAYS);

		applyConsent(categories);
		sendToServer(payload);
		unlockScripts(categories);
	}

	function sendToServer(payload) {
		if (!RGPDCC.restUrl) {
			return;
		}
		try {
			fetch(RGPDCC.restUrl, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': RGPDCC.nonce || ''
				},
				body: JSON.stringify({
					consent_id: payload.consent_id,
					status: payload.status,
					categories: payload.categories,
					url: RGPDCC.currentUrl || window.location.href
				})
			});
		} catch (e) {
			/* silencioso: si falla el registro no debe romper el sitio */
		}
	}

	/* ---------- Google Consent Mode v2 ---------- */

	function applyConsent(categories) {
		if (!RGPDCC.consentModeOn || typeof window.gtag !== 'function') {
			// Aun si gtag no está cargado todavía, dataLayer.push funciona igual
			// porque gtag.js procesa el dataLayer al cargarse.
			if (!window.dataLayer) {
				return;
			}
		}

		var map = RGPDCC.categoryMap || {};
		var update = {};

		Object.keys(map).forEach(function (category) {
			var granted = !!categories[category];
			map[category].forEach(function (param) {
				update[param] = granted ? 'granted' : 'denied';
			});
		});

		// La seguridad siempre concedida.
		update.security_storage = 'granted';

		window.dataLayer = window.dataLayer || [];
		function gtag() {
			window.dataLayer.push(arguments);
		}
		gtag('consent', 'update', update);

		document.dispatchEvent(
			new CustomEvent('rgpdcc:consent-updated', { detail: { categories: categories } })
		);
	}

	/* ---------- Desbloqueo de scripts marcados ---------- */

	function unlockScripts(categories) {
		var blocked = document.querySelectorAll('script[data-rgpdcc-category]');

		blocked.forEach(function (el) {
			var category = el.getAttribute('data-rgpdcc-category');
			if (!categories[category]) {
				return;
			}
			if (el.getAttribute('data-rgpdcc-loaded') === '1') {
				return;
			}

			var newScript = document.createElement('script');

			// Copiar atributos relevantes (excepto los propios del plugin y type).
			Array.prototype.forEach.call(el.attributes, function (attr) {
				if (
					attr.name === 'type' ||
					attr.name === 'data-rgpdcc-category' ||
					attr.name === 'data-rgpdcc-loaded'
				) {
					return;
				}
				if (attr.name === 'data-rgpdcc-src') {
					newScript.setAttribute('src', attr.value);
					return;
				}
				newScript.setAttribute(attr.name, attr.value);
			});

			if (!newScript.src && el.textContent) {
				newScript.textContent = el.textContent;
			}

			el.setAttribute('data-rgpdcc-loaded', '1');
			el.parentNode.insertBefore(newScript, el.nextSibling);
		});
	}

	/* ---------- UI: banner y modal ---------- */

	function show(el) {
		if (el) {
			el.hidden = false;
		}
	}

	function hide(el) {
		if (el) {
			el.hidden = true;
		}
	}

	function initUI() {
		var banner = document.getElementById('rgpdcc-banner');
		var modal = document.getElementById('rgpdcc-modal');
		var overlay = document.getElementById('rgpdcc-overlay');

		var btnAcceptAll = document.getElementById('rgpdcc-accept-all');
		var btnRejectAll = document.getElementById('rgpdcc-reject-all');
		var btnOpenSettings = document.getElementById('rgpdcc-open-settings');
		var btnModalClose = document.getElementById('rgpdcc-modal-close');
		var btnModalSave = document.getElementById('rgpdcc-modal-save');
		var btnModalRejectAll = document.getElementById('rgpdcc-modal-reject-all');

		function closeEverything() {
			hide(banner);
			hide(modal);
			hide(overlay);
		}

		function openModal() {
			show(modal);
			show(overlay);
		}

		function closeModal() {
			hide(modal);
			// Si ya existe un consentimiento guardado, ocultamos overlay/banner.
			if (getStoredConsent()) {
				hide(overlay);
				hide(banner);
			}
		}

		if (btnAcceptAll) {
			btnAcceptAll.addEventListener('click', function () {
				saveConsent(buildCategoriesFromDefaults(true), 'accept_all');
				closeEverything();
			});
		}

		if (btnRejectAll) {
			btnRejectAll.addEventListener('click', function () {
				saveConsent(buildCategoriesFromDefaults(false), 'reject_all');
				closeEverything();
			});
		}

		if (btnModalRejectAll) {
			btnModalRejectAll.addEventListener('click', function () {
				saveConsent(buildCategoriesFromDefaults(false), 'reject_all');
				closeEverything();
			});
		}

		if (btnOpenSettings) {
			btnOpenSettings.addEventListener('click', function () {
				openModal();
			});
		}

		if (btnModalClose) {
			btnModalClose.addEventListener('click', closeModal);
		}

		if (btnModalSave) {
			btnModalSave.addEventListener('click', function () {
				var categories = {};
				document.querySelectorAll('.rgpdcc-category-toggle').forEach(function (input) {
					categories[input.getAttribute('data-category')] = input.checked;
				});
				// Asegurar categorías bloqueadas siempre true.
				Object.keys(RGPDCC.categories || {}).forEach(function (key) {
					if (RGPDCC.categories[key].locked) {
						categories[key] = true;
					}
				});
				saveConsent(categories, 'custom');
				closeEverything();
			});
		}

		if (overlay) {
			overlay.addEventListener('click', function () {
				// Clic fuera: no forzamos decisión, solo cerramos el modal si estaba abierto,
				// el banner permanece hasta que el usuario decida.
				if (modal && !modal.hidden) {
					closeModal();
				}
			});
		}

		// Mostrar banner si no hay consentimiento previo (o ha caducado).
		var stored = getStoredConsent();
		if (!stored) {
			show(banner);
			if (document.getElementById('rgpdcc-banner') && bannerWantsOverlay()) {
				show(overlay);
			}
		} else {
			applyConsent(stored.categories || {});
			unlockScripts(stored.categories || {});
		}
	}

	function bannerWantsOverlay() {
		var banner = document.getElementById('rgpdcc-banner');
		return banner && banner.dataset && banner.dataset.overlay === '1';
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initUI);
	} else {
		initUI();
	}

	// Exponer una pequeña API pública por si el tema necesita reabrir el panel
	// (por ejemplo, desde un enlace "Configurar cookies" en el footer).
	window.rgpdccOpenSettings = function () {
		var modal = document.getElementById('rgpdcc-modal');
		var overlay = document.getElementById('rgpdcc-overlay');
		show(modal);
		show(overlay);
	};
})();
