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

  /* ---------- Filtres de l'archive des soins ---------- */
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

  /* ---------- Adresses email protégées des robots ----------
     Le HTML ne contient jamais d'adresse exploitable : ni « @ » ni domaine
     assemblés. Les collecteurs de spam travaillant par expression régulière sur
     la source repartent donc bredouilles. Sans JavaScript, le lien reste inerte
     mais l'adresse demeure lisible par un humain (« [chez] », « [point] »). */
  document.querySelectorAll('a[data-mail]').forEach(function (lien) {
    var adresse;

    try {
      adresse = window.atob(lien.getAttribute('data-mail'));
    } catch (e) {
      return;
    }

    lien.setAttribute('href', 'mailto:' + adresse);

    if (lien.hasAttribute('data-mail-affiche')) {
      lien.textContent = adresse;
    }
  });

  /* ---------- Avertissement « site de démonstration » ---------- */
  var demo = document.getElementById('demo-modal');

  if (demo && window.bootstrap) {
    var demoModal = new window.bootstrap.Modal(demo);
    var CLE = 'lumeo-demo-vu';

    /* sessionStorage plutôt que localStorage : l'avertissement doit revenir
       pour chaque nouveau visiteur d'une démo, sans harceler pendant la visite.
       En navigation privée l'accès peut lever une exception : on l'ignore,
       la modale s'affichera simplement à chaque fois. */
    var dejaVu = false;

    try {
      dejaVu = window.sessionStorage.getItem(CLE) === '1';
    } catch (e) {}

    if (!dejaVu) {
      demoModal.show();

      try {
        window.sessionStorage.setItem(CLE, '1');
      } catch (e) {}
    }

    document.querySelectorAll('[data-demo-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        demoModal.show();
      });
    });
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

  /* Le tunnel de réservation est porté par le plugin spa-reservation :
     il consomme l'API REST au lieu des créneaux factices de la maquette. */
})();
