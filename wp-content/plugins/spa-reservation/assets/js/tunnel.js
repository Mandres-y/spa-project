/* ============================================================
   Tunnel de réservation — Spa Réservation
   Reprend la navigation de la maquette, mais toutes les données
   (créneaux, montants, disponibilité) viennent du serveur.
   Aucun prix n'est calculé ici : ils sont affichés tels que
   renvoyés par l'API, qui seule fait autorité.
   ============================================================ */
(function () {
	'use strict';

	var resa = document.getElementById('resa');

	if (!resa || typeof window.spaReservation === 'undefined') {
		return;
	}

	var config = window.spaReservation;
	var TOTAL_ETAPES = 4;

	var etapeCourante = 1;
	var dateChoisie = null;
	var creneauChoisi = null;
	var hold = null;

	var panels = resa.querySelectorAll('.resa-panel');
	var steps = resa.querySelectorAll('.stepper .step');
	var zoneCreneaux = document.getElementById('resa-creneaux');
	var selectDate = document.getElementById('resa-date');
	var infoHold = document.getElementById('resa-hold-info');

	/* ---------- Utilitaires ---------- */

	function panneau(n) {
		return resa.querySelector('.resa-panel[data-etape="' + n + '"]');
	}

	function afficherErreur(n, message) {
		var zone = panneau(n) ? panneau(n).querySelector('.resa-erreur') : null;

		if (!zone) {
			return;
		}

		zone.textContent = message || '';
		zone.classList.toggle('d-none', !message);
	}

	function soinsCoches() {
		return Array.prototype.slice.call(
			resa.querySelectorAll('input[name="soin"]:checked')
		).map(function (input) {
			return parseInt(input.value, 10);
		});
	}

	function formatPrix(valeur) {
		return new Intl.NumberFormat('fr-FR', {
			style: 'currency',
			currency: 'EUR',
			minimumFractionDigits: 0,
			maximumFractionDigits: 2
		}).format(valeur);
	}

	/* ---------- Voile d'attente ---------- */

	var voile = document.getElementById('resa-overlay');
	var voileTexte = document.getElementById('resa-overlay-text');

	function attendre(message) {
		if (!voile) {
			return;
		}

		if (voileTexte) {
			voileTexte.textContent = message || '';
		}

		voile.classList.add('is-visible');
	}

	function finAttente() {
		if (voile) {
			voile.classList.remove('is-visible');
		}
	}

	/* Remplace le libellé d'un bouton par un indicateur, et rend de quoi
	   revenir à l'état initial si la requête échoue. */
	function occuper(bouton, message) {
		var initial = bouton.innerHTML;

		bouton.disabled = true;
		bouton.innerHTML =
			'<span class="resa-btn-spinner" aria-hidden="true"></span>' + message;

		return function () {
			bouton.disabled = false;
			bouton.innerHTML = initial;
		};
	}

	function api(chemin, options) {
		options = options || {};

		var params = {
			method: options.method || 'GET',
			headers: { 'Content-Type': 'application/json' },
			credentials: 'same-origin'
		};

		// `X-WP-Nonce` maintient le contexte d'authentification côté WordPress.
		// Sans lui, une visiteuse connectée verrait sa requête traitée comme
		// anonyme, et le nonce du plugin — généré pour son compte — serait rejeté.
		if (config.restNonce) {
			params.headers['X-WP-Nonce'] = config.restNonce;
		}

		if (params.method !== 'GET') {
			params.headers['X-Spa-Nonce'] = config.nonce;
			params.body = JSON.stringify(options.body || {});
		}

		return fetch(config.root + chemin, params).then(function (reponse) {
			return reponse.json().then(function (donnees) {
				if (!reponse.ok) {
					var erreur = new Error(
						donnees && donnees.message ? donnees.message : config.i18n.genericError
					);

					// La charge utile sert à ramener la personne sur l'étape qui
					// porte le champ fautif, plutôt que d'afficher l'erreur là où
					// elle ne peut rien corriger.
					erreur.payload = donnees;

					throw erreur;
				}

				return donnees;
			});
		});
	}

	/* Étape à laquelle une erreur serveur doit renvoyer. 0 = rester sur place. */
	function etapePourErreur(payload) {
		if (!payload || !payload.code) {
			return 0;
		}

		switch (payload.code) {
			case 'spa_reservation_empty_selection':
			case 'spa_reservation_invalid_soin':
			case 'spa_reservation_no_duration':
				return 1;

			case 'spa_reservation_hold_expired':
			case 'spa_reservation_slot_taken':
			case 'spa_reservation_closed':
			case 'spa_reservation_too_soon':
			case 'spa_reservation_bad_datetime':
				return 2;
		}

		if (
			payload.code === 'rest_invalid_param' ||
			payload.code === 'rest_missing_callback_param'
		) {
			var params =
				payload.data && payload.data.params
					? Object.keys(payload.data.params)
					: [];

			var champsClient = ['name', 'email', 'phone', 'requests'];

			var estClient = params.some(function (p) {
				return champsClient.indexOf(p) !== -1;
			});

			if (estClient) {
				return 3;
			}

			if (params.indexOf('date') !== -1 || params.indexOf('time') !== -1) {
				return 2;
			}

			if (params.indexOf('soins') !== -1) {
				return 1;
			}
		}

		return 0;
	}

	/* Ramène sur l'étape concernée et y affiche le message. */
	function renvoyerVers(etape, message) {
		if (etape && etape !== etapeCourante) {
			etapeCourante = etape;

			if (2 === etape) {
				// Le créneau n'est plus fiable : on repart d'une liste à jour.
				hold = null;
				creneauChoisi = null;
				chargerCreneaux();
			}

			majAffichage();
		}

		afficherErreur(etapeCourante, message);
	}

	/* ---------- Navigation ---------- */

	function majAffichage() {
		panels.forEach(function (p) {
			p.classList.toggle(
				'is-active',
				parseInt(p.dataset.etape, 10) === etapeCourante
			);
		});

		steps.forEach(function (s) {
			var n = parseInt(s.dataset.etape, 10);
			s.classList.toggle('is-active', n === etapeCourante);
			s.classList.toggle('is-done', n < etapeCourante);
		});

		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	/* ---------- Étape 2 : dates et créneaux ---------- */

	function remplirDates() {
		if (!selectDate || selectDate.options.length > 1) {
			return;
		}

		var fmt = new Intl.DateTimeFormat('fr-FR', {
			weekday: 'long',
			day: 'numeric',
			month: 'long'
		});

		var aujourdhui = new Date();

		for (var i = 0; i <= config.settings.windowDays; i++) {
			var jour = new Date(aujourdhui.getTime());
			jour.setDate(jour.getDate() + i);

			// getDay() : 0 = dimanche. Le serveur raisonne en ISO-8601 (7 = dimanche).
			var iso = jour.getDay() === 0 ? 7 : jour.getDay();

			if (config.settings.openDays.indexOf(iso) === -1) {
				continue;
			}

			var valeur =
				jour.getFullYear() +
				'-' +
				String(jour.getMonth() + 1).padStart(2, '0') +
				'-' +
				String(jour.getDate()).padStart(2, '0');

			var option = document.createElement('option');
			option.value = valeur;
			option.textContent = fmt.format(jour);
			selectDate.appendChild(option);
		}
	}

	function chargerCreneaux() {
		if (!zoneCreneaux) {
			return;
		}

		creneauChoisi = null;

		if (!dateChoisie) {
			zoneCreneaux.innerHTML =
				'<p class="text-muted mb-0">' + config.i18n.chooseDate + '</p>';
			return;
		}

		zoneCreneaux.innerHTML =
			'<p class="resa-creneaux-loading mb-0">' +
			'<span class="resa-spinner" aria-hidden="true"></span>' +
			config.i18n.loading +
			'</p>';

		var query = soinsCoches()
			.map(function (id) {
				return 'soins[]=' + id;
			})
			.join('&');

		api('/slots?date=' + encodeURIComponent(dateChoisie) + '&' + query)
			.then(function (donnees) {
				zoneCreneaux.innerHTML = '';

				if (!donnees.slots || !donnees.slots.length) {
					zoneCreneaux.innerHTML =
						'<p class="text-muted mb-0">' + config.i18n.noSlot + '</p>';
					return;
				}

				donnees.slots.forEach(function (slot) {
					var bouton = document.createElement('button');
					bouton.type = 'button';
					bouton.className = 'creneau-btn me-2 mb-2';
					bouton.textContent = slot.start;

					if (!slot.available) {
						bouton.disabled = true;
						bouton.setAttribute(
							'aria-label',
							slot.start + ' — ' + config.i18n.full
						);
					} else {
						bouton.addEventListener('click', function () {
							zoneCreneaux
								.querySelectorAll('.creneau-btn')
								.forEach(function (x) {
									x.classList.remove('is-selected');
								});
							bouton.classList.add('is-selected');
							creneauChoisi = slot.start;
							afficherErreur(2, '');
						});
					}

					zoneCreneaux.appendChild(bouton);
				});
			})
			.catch(function (erreur) {
				zoneCreneaux.innerHTML = '';
				afficherErreur(2, erreur.message);
			});
	}

	/* ---------- Étape 3 : tenue temporaire ---------- */

	function poserTenue() {
		attendre(config.i18n.holding);

		return api('/hold', {
			method: 'POST',
			body: {
				date: dateChoisie,
				time: creneauChoisi,
				soins: soinsCoches()
			}
		}).then(function (donnees) {
			hold = donnees;

			if (infoHold) {
				infoHold.textContent = config.i18n.holdActive.replace(
					'%s',
					config.settings.holdMinutes
				);
			}

			return donnees;
		});
	}

	/* ---------- Étape 4 : récapitulatif ---------- */

	function majRecap() {
		if (!hold) {
			return;
		}

		var liste = document.getElementById('recap-soins');
		liste.innerHTML = '';

		hold.lines.forEach(function (ligne) {
			var li = document.createElement('li');
			li.className = 'list-group-item d-flex justify-content-between';
			li.innerHTML =
				'<span></span><strong>' + formatPrix(ligne.price) + '</strong>';
			li.querySelector('span').textContent =
				ligne.title + ' (' + ligne.duration + ' ' + config.i18n.perPerson + ')';
			liste.appendChild(li);
		});

		document.getElementById('recap-total').textContent = formatPrix(hold.total);

		var debut = new Date(hold.starts_at);
		document.getElementById('recap-date').textContent = new Intl.DateTimeFormat(
			'fr-FR',
			{
				weekday: 'long',
				day: 'numeric',
				month: 'long',
				hour: '2-digit',
				minute: '2-digit'
			}
		).format(debut);

		var nom = document.getElementById('client-nom');
		document.getElementById('recap-client').textContent =
			nom && nom.value ? nom.value : '—';
	}

	/* ---------- Validation d'étape ---------- */

	function validerEtape(n) {
		if (n === 1) {
			if (!soinsCoches().length) {
				afficherErreur(1, config.i18n.chooseSoin);
				return Promise.resolve(false);
			}

			afficherErreur(1, '');
			return Promise.resolve(true);
		}

		if (n === 2) {
			if (!dateChoisie || !creneauChoisi) {
				afficherErreur(2, config.i18n.chooseSlot);
				return Promise.resolve(false);
			}

			afficherErreur(2, '');

			// La tenue est posée en quittant l'étape 2 : le créneau est bloqué
			// pendant que le client saisit ses coordonnées.
			return poserTenue()
				.then(function () {
					finAttente();
					return true;
				})
				.catch(function (erreur) {
					finAttente();

					var cible = etapePourErreur(erreur.payload);

					// Un soin devenu indisponible renvoie à l'étape 1 ; tout le
					// reste se corrige ici même.
					if (1 === cible) {
						renvoyerVers(1, erreur.message);
					} else {
						afficherErreur(2, erreur.message);
						chargerCreneaux();
					}

					return false;
				});
		}

		if (n === 3) {
			var form = document.getElementById('resa-form-client');
			form.classList.add('was-validated');

			if (!form.checkValidity()) {
				return Promise.resolve(false);
			}

			afficherErreur(3, '');
			return Promise.resolve(true);
		}

		return Promise.resolve(true);
	}

	/* ---------- Écouteurs ---------- */

	resa.querySelectorAll('[data-suivant]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			btn.disabled = true;

			validerEtape(etapeCourante)
				.then(function (ok) {
					btn.disabled = false;

					if (!ok) {
						return;
					}

					etapeCourante = Math.min(etapeCourante + 1, TOTAL_ETAPES);

					if (etapeCourante === 2) {
						remplirDates();
						chargerCreneaux();
					}

					if (etapeCourante === 4) {
						majRecap();
					}

					majAffichage();
				})
				.catch(function () {
					btn.disabled = false;
				});
		});
	});

	resa.querySelectorAll('[data-precedent]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			etapeCourante = Math.max(etapeCourante - 1, 1);
			majAffichage();
		});
	});

	if (selectDate) {
		selectDate.addEventListener('change', function () {
			dateChoisie = selectDate.value || null;
			chargerCreneaux();
		});
	}

	// Changer de soin invalide la durée : le créneau retenu peut ne plus tenir.
	resa.querySelectorAll('input[name="soin"]').forEach(function (input) {
		input.addEventListener('change', function () {
			creneauChoisi = null;
			hold = null;
		});
	});

	var formPaiement = document.getElementById('resa-form-paiement');

	if (formPaiement) {
		formPaiement.addEventListener('submit', function (e) {
			e.preventDefault();

			if (!hold) {
				afficherErreur(4, config.i18n.chooseSlot);
				return;
			}

			var bouton = formPaiement.querySelector('button[type="submit"]');
			var restaurer = occuper(bouton, config.i18n.submitting);

			attendre(config.i18n.confirming);

			api('/booking', {
				method: 'POST',
				body: {
					hold_token: hold.hold_token,
					soins: soinsCoches(),
					name: document.getElementById('client-nom').value,
					email: document.getElementById('client-email').value,
					phone: document.getElementById('client-tel').value,
					requests: document.getElementById('client-demandes').value
				}
			})
				.then(function (donnees) {
					finAttente();
					document.getElementById('resa-tunnel').classList.add('d-none');

					var confirmation = document.getElementById('resa-confirmation');
					confirmation.classList.remove('d-none');

					document.getElementById('conf-date').textContent =
						new Intl.DateTimeFormat('fr-FR', {
							weekday: 'long',
							day: 'numeric',
							month: 'long',
							hour: '2-digit',
							minute: '2-digit'
						}).format(new Date(donnees.starts_at));

					if (donnees.message) {
						document.getElementById('conf-message').textContent =
							donnees.message;
					}

					window.scrollTo({ top: 0, behavior: 'smooth' });
				})
				.catch(function (erreur) {
					finAttente();
					restaurer();

					// Les coordonnées et le créneau ne sont validés côté serveur
					// qu'ici : sans ce renvoi, le message s'afficherait sur une
					// étape où le champ fautif n'est même pas visible.
					var cible = etapePourErreur(erreur.payload);

					if (3 === cible) {
						var form = document.getElementById('resa-form-client');
						form.classList.add('was-validated');
					}

					renvoyerVers(cible, erreur.message);
				});
		});
	}

	/* Pré-sélection d'un soin via ?soin=slug, depuis les cartes du catalogue. */
	var slug = new URLSearchParams(window.location.search).get('soin');

	if (slug) {
		var cible = resa.querySelector('input[name="soin"][data-slug="' + slug + '"]');

		if (cible) {
			cible.checked = true;
		}
	}

	majAffichage();
})();
