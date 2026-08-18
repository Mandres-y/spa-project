<!-- ======================= FOOTER ======================= -->
  <footer class="footer-lumeo" aria-label="Pied de page">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <p class="navbar-brand d-block mb-2" style="font-family:'Playfair Display',serif;font-size:1.5rem;color:#fff;">Lumeo <span style="color:var(--lumeo-secondary);">Spa</span></p>
          <p class="mb-3">L'écrin bien-être du Canopée Resort : massages, soins, rituels signature, piscine intérieure et hammam.</p>
          <div class="d-flex gap-2">
            <a class="social-link" href="#" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
            <a class="social-link" href="#" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
            <a class="social-link" href="#" aria-label="TikTok"><i class="bi bi-tiktok" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="col-md-6 col-lg-2">
          <h5 class="mb-3">Navigation</h5>
          <ul class="list-unstyled">
            <?php 
            $menu_name = 'footer_nav';
            $menu_locations = get_nav_menu_locations();
            $menu_id = isset($menu_locations[$menu_name]) ? $menu_locations[$menu_name] : null;
            if ($menu_id) {
              $menu_items = wp_get_nav_menu_items($menu_id); 
              foreach ($menu_items as $item) {
                echo '<li class="mb-2"><a href="' . $item->url . '">' . $item->title . '</a></li>';
              }
            }
            ?>
          </ul>
        </div>
        <div class="col-md-6 col-lg-3">
          <h5 class="mb-3">Contact</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-geo-alt me-2" aria-hidden="true"></i><?php echo esc_html(get_option('spa_address'))?></li>
            <li class="mb-2"><i class="bi bi-telephone me-2" aria-hidden="true"></i><a href="tel:<?php echo esc_html(get_option('spa_phone'))?>"><?php echo esc_html(get_option('spa_phone'))?></a></li>
            <li class="mb-2"><i class="bi bi-envelope me-2" aria-hidden="true"></i><a href="mailto:<?php echo esc_html(get_option('spa_email'))?>"><?php echo esc_html(get_option('spa_email'))?></a></li>
            <li class="mb-2"><i class="bi bi-clock me-2" aria-hidden="true"></i><?php echo esc_html(get_option('spa_schedule')) ?></li>
          </ul>
        </div>
        <div class="col-md-6 col-lg-3">
          <h5 class="mb-3">Informations légales</h5>
          <ul class="list-unstyled">
            <?php 
            $name = 'mention';
            $locations = get_nav_menu_locations();
            $menuID = isset($locations[$name]) ? $locations[$name] : null;
            if ($menuID) {
              $menuItems = wp_get_nav_menu_items($menuID);
              if ($menuItems) {
                foreach ($menuItems as $item) {
                  echo '<li class="mb-2"><a href="' . $item->url . '">' . $item->title . '</a></li>';
                }
              }
            }
            ?>
          </ul>
        </div>
      </div>
      <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
        <span>© <span data-year>2026</span> Lumeo Spa — Tous droits réservés.</span>
        <span>
          Réalisé par
          <a href="#" data-mail="cmF2bWFuZHJlc3lAZ21haWwuY29t">Mandresy</a>
          &amp;
          <a href="#" data-mail="Z3JhemFmaW5kcmFtb25qeUBnbWFpbC5jb20=">Gino</a>
          — <button type="button" class="btn btn-link btn-sm p-0 align-baseline" data-demo-open>site de démonstration</button>
        </span>
      </div>
    </div>
  </footer>
</main>

<!-- Avertissement de démonstration.
     Le tunnel enregistre de vraies réservations et déclenche de vrais emails :
     un visiteur doit savoir avant, pas après, qu'il ne réserve rien de réel. -->
<div class="modal fade" id="demo-modal" tabindex="-1" aria-labelledby="demo-modal-titre" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content card-lumeo">
      <div class="modal-header border-0">
        <h2 class="modal-title h5" id="demo-modal-titre">
          <i class="bi bi-info-circle me-2" aria-hidden="true"></i><?php esc_html_e( 'Site de démonstration', 'spa' ); ?>
        </h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Fermer', 'spa' ); ?>"></button>
      </div>
      <div class="modal-body">
        <p><?php esc_html_e( 'Lumeo Spa est un projet de démonstration. L\'établissement, les soins et les tarifs présentés ici sont fictifs.', 'spa' ); ?></p>
        <p class="mb-3"><?php esc_html_e( 'Le tunnel de réservation est pleinement fonctionnel : une réservation enregistrée déclenche un email. Aucun paiement n\'est en revanche encaissé, et aucun rendez-vous ne sera honoré.', 'spa' ); ?></p>
        <p class="soin-meta mb-0">
          <?php esc_html_e( 'Réalisé par Mandresy et Gino —', 'spa' ); ?>
          <a href="#" data-mail="cmF2bWFuZHJlc3lAZ21haWwuY29t" data-mail-affiche>ravmandresy [chez] gmail [point] com</a>,
          <a href="#" data-mail="Z3JhemFmaW5kcmFtb25qeUBnbWFpbC5jb20=" data-mail-affiche>grazafindramonjy [chez] gmail [point] com</a>
        </p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-lumeo" data-bs-dismiss="modal"><?php esc_html_e( 'J\'ai compris', 'spa' ); ?></button>
      </div>
    </div>
  </div>
</div>

<!-- Lightbox partagée : main.js cible #lightbox et tous les [data-lightbox] de la page. -->
<div class="lightbox-backdrop" id="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo agrandie', 'spa' ); ?>">
  <button class="lightbox-close" type="button" aria-label="<?php esc_attr_e( 'Fermer la photo', 'spa' ); ?>">&times;</button>
  <img src="" alt="">
</div>

<?php wp_footer(); ?>

</body>
</html>
