/* ============================================================
   Lumeo Spa — interactions front (maquette statique)
   Navbar, sélecteur de langue (factice), filtres soins,
   stepper réservation, lightbox galerie, validation formulaires
   ============================================================ */
(function () {
  'use strict';

  /* ---------- Navbar : ombre au scroll ---------- */
  var navbar = document.querySelector('.navbar-lumeo');
  if (navbar) {
    var onScroll = function () {
      navbar.classList.toggle('is-scrolled', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Sélecteur de langue FR/EN (factice) ---------- */
  document.querySelectorAll('[data-lang]').forEach(function (item) {
    item.addEventListener('click', function (e) {
      e.preventDefault();
      var lang = item.getAttribute('data-lang');
      var label = document.querySelector('[data-lang-label]');
      if (label) { label.textContent = lang.toUpperCase(); }
      if (lang === 'en') {
        window.alert('English version coming soon — maquette FR uniquement.');
      }
    });
  });

  /* ---------- Année du footer ---------- */
  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = String(new Date().getFullYear());
  });

  /* ---------- Filtres soins (soins.html) ---------- */
  var soinsGrid = document.getElementById('soins-grid');
  if (soinsGrid) {
    var filtreCategorie = document.getElementById('filtre-categorie');
    var filtreDuree = document.getElementById('filtre-duree');
    var filtrePrix = document.getElementById('filtre-prix');
    var compteur = document.getElementById('soins-count');
    var aucun = document.getElementById('soins-aucun');

    var appliquerFiltres = function () {
      var cat = filtreCategorie.value;
      var duree = filtreDuree.value;
      var prix = filtrePrix.value;
      var visibles = 0;

      soinsGrid.querySelectorAll('[data-categorie]').forEach(function (card) {
        var okCat = cat === 'toutes' || card.dataset.categorie === cat;
        var d = parseInt(card.dataset.duree, 10);
        var okDuree = duree === 'toutes' ||
          (duree === 'court' && d <= 30) ||
          (duree === 'moyen' && d > 30 && d <= 60) ||
          (duree === 'long' && d > 60);
        var p = parseInt(card.dataset.prix, 10);
        var okPrix = prix === 'tous' ||
          (prix === 'eco' && p < 60) ||
          (prix === 'confort' && p >= 60 && p <= 100) ||
          (prix === 'premium' && p > 100);
        var visible = okCat && okDuree && okPrix;
        card.classList.toggle('d-none', !visible);
        if (visible) { visibles++; }
      });

      if (compteur) { compteur.textContent = String(visibles); }
      if (aucun) { aucun.classList.toggle('d-none', visibles !== 0); }
    };

    [filtreCategorie, filtreDuree, filtrePrix].forEach(function (sel) {
      if (sel) { sel.addEventListener('change', appliquerFiltres); }
    });
    appliquerFiltres();
  }

  /* ---------- Lightbox galerie ---------- */
  var lightbox = document.getElementById('lightbox');
  if (lightbox) {
    var lightboxImg = lightbox.querySelector('img');
    var fermer = function () {
      lightbox.classList.remove('is-open');
      document.body.style.overflow = '';
    };
    document.querySelectorAll('[data-lightbox]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var img = btn.querySelector('img');
        lightboxImg.src = img.getAttribute('src');
        lightboxImg.alt = img.getAttribute('alt') || '';
        lightbox.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        lightbox.querySelector('.lightbox-close').focus();
      });
    });
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox || e.target.closest('.lightbox-close')) { fermer(); }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightbox.classList.contains('is-open')) { fermer(); }
    });
  }

  /* ---------- Validation Bootstrap générique ---------- */
  document.querySelectorAll('form.needs-validation').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });

  /* ---------- Formulaire de contact (maquette : pas d'envoi réel) ---------- */
  var contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!contactForm.checkValidity()) { return; }
      contactForm.classList.add('d-none');
      var ok = document.getElementById('contact-success');
      if (ok) { ok.classList.remove('d-none'); }
    });
  }

  /* ---------- Tunnel de réservation (reservation.html) ---------- */
  var resa = document.getElementById('resa');
  if (resa) {
    var etapeCourante = 1;
    var TOTAL_ETAPES = 4;
    var creneauChoisi = null;
    var dateChoisie = null;

    var panels = resa.querySelectorAll('.resa-panel');
    var steps = resa.querySelectorAll('.stepper .step');

    var majAffichage = function () {
      panels.forEach(function (p) {
        p.classList.toggle('is-active', parseInt(p.dataset.etape, 10) === etapeCourante);
      });
      steps.forEach(function (s) {
        var n = parseInt(s.dataset.etape, 10);
        s.classList.toggle('is-active', n === etapeCourante);
        s.classList.toggle('is-done', n < etapeCourante);
      });
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    var soinsCoches = function () {
      return Array.prototype.slice.call(resa.querySelectorAll('input[name="soin"]:checked'));
    };

    var afficherErreur = function (etape, message) {
      var zone = resa.querySelector('.resa-panel[data-etape="' + etape + '"] .resa-erreur');
      if (zone) {
        zone.textContent = message || '';
        zone.classList.toggle('d-none', !message);
      }
    };

    var validerEtape = function (n) {
      if (n === 1) {
        if (soinsCoches().length === 0) {
          afficherErreur(1, 'Veuillez sélectionner au moins un soin pour continuer.');
          return false;
        }
        afficherErreur(1, '');
      }
      if (n === 2) {
        if (!dateChoisie || !creneauChoisi) {
          afficherErreur(2, 'Veuillez choisir une date et un créneau horaire.');
          return false;
        }
        afficherErreur(2, '');
      }
      if (n === 3) {
        var formClient = document.getElementById('resa-form-client');
        formClient.classList.add('was-validated');
        if (!formClient.checkValidity()) { return false; }
      }
      return true;
    };

    var majRecap = function () {
      var soins = soinsCoches();
      var total = 0;
      var liste = document.getElementById('recap-soins');
      liste.innerHTML = '';
      soins.forEach(function (input) {
        var prix = parseInt(input.dataset.prix, 10);
        total += prix;
        var li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between';
        li.innerHTML = '<span>' + input.dataset.nom + ' <small class="text-muted">(' + input.dataset.duree + ' min)</small></span><strong>' + prix + ' €</strong>';
        liste.appendChild(li);
      });
      document.getElementById('recap-total').textContent = total + ' €';
      document.getElementById('recap-date').textContent =
        (dateChoisie || '—') + (creneauChoisi ? ' à ' + creneauChoisi : '');
      var nom = document.getElementById('client-nom');
      document.getElementById('recap-client').textContent = nom && nom.value ? nom.value : '—';
    };

    resa.querySelectorAll('[data-suivant]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!validerEtape(etapeCourante)) { return; }
        etapeCourante = Math.min(etapeCourante + 1, TOTAL_ETAPES);
        if (etapeCourante === 4) { majRecap(); }
        majAffichage();
      });
    });
    resa.querySelectorAll('[data-precedent]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        etapeCourante = Math.max(etapeCourante - 1, 1);
        majAffichage();
      });
    });

    /* Étape 2 : génération des 14 prochains jours + créneaux factices */
    var jourSelect = document.getElementById('resa-date');
    if (jourSelect) {
      var fmt = new Intl.DateTimeFormat('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' });
      for (var i = 1; i <= 14; i++) {
        var d = new Date();
        d.setDate(d.getDate() + i);
        var opt = document.createElement('option');
        opt.value = fmt.format(d);
        opt.textContent = fmt.format(d);
        jourSelect.appendChild(opt);
      }
      jourSelect.addEventListener('change', function () {
        dateChoisie = jourSelect.value || null;
        creneauChoisi = null;
        genererCreneaux();
      });
    }

    var genererCreneaux = function () {
      var zone = document.getElementById('resa-creneaux');
      if (!zone) { return; }
      zone.innerHTML = '';
      if (!dateChoisie) {
        zone.innerHTML = '<p class="text-muted mb-0">Choisissez d’abord une date pour afficher les créneaux disponibles.</p>';
        return;
      }
      var horaires = ['9h00', '10h30', '12h00', '14h00', '15h30', '17h00', '18h30'];
      horaires.forEach(function (h, idx) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'creneau-btn me-2 mb-2';
        b.textContent = h;
        /* Maquette : un créneau sur trois est affiché complet */
        if (idx % 3 === 2) {
          b.disabled = true;
          b.setAttribute('aria-label', h + ' — complet');
        } else {
          b.addEventListener('click', function () {
            zone.querySelectorAll('.creneau-btn').forEach(function (x) { x.classList.remove('is-selected'); });
            b.classList.add('is-selected');
            creneauChoisi = h;
          });
        }
        zone.appendChild(b);
      });
    };
    genererCreneaux();

    /* Étape 4 : paiement simulé → confirmation */
    var formPaiement = document.getElementById('resa-form-paiement');
    if (formPaiement) {
      formPaiement.addEventListener('submit', function (e) {
        e.preventDefault();
        formPaiement.classList.add('was-validated');
        if (!formPaiement.checkValidity()) { return; }
        document.getElementById('resa-tunnel').classList.add('d-none');
        document.getElementById('resa-confirmation').classList.remove('d-none');
        document.getElementById('conf-date').textContent =
          (dateChoisie || '') + (creneauChoisi ? ' à ' + creneauChoisi : '');
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    /* Pré-sélection d'un soin via ?soin=slug (depuis soins.html) */
    var params = new URLSearchParams(window.location.search);
    var slug = params.get('soin');
    if (slug) {
      var cible = resa.querySelector('input[name="soin"][value="' + slug + '"]');
      if (cible) { cible.checked = true; }
    }

    majAffichage();
  }
})();
