<?php
$eyebrow = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'Nous trouver';
$title = isset( $attributes['title'] ) ? $attributes['title'] : 'Au cœur du Canopée Resort';
$address = isset( $attributes['address'] ) ? $attributes['address'] : 'Hôtel Canopée Resort — Route des Plages, Nosy Be';
$schedule = isset( $attributes['schedule'] ) ? $attributes['schedule'] : 'Ouvert 7j/7 — 9h00 à 19h30';
$phone_label = isset( $attributes['phoneLabel'] ) ? $attributes['phoneLabel'] : '+261 20 00 000 00';
$phone_url = isset( $attributes['phoneUrl'] ) ? $attributes['phoneUrl'] : 'tel:+261200000000';
$email_label = isset( $attributes['emailLabel'] ) ? $attributes['emailLabel'] : 'contact@lumeospa.com';
$email_url = isset( $attributes['emailUrl'] ) ? $attributes['emailUrl'] : 'mailto:contact@lumeospa.com';
$button_text = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : 'Nous contacter';
$button_url = ! empty( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : spa_link( 'contact' );
// L’URL Google Maps est générée automatiquement à partir de l’adresse, pour éviter de stocker une URL d’embed complète dans les attributs.
$map_embed_url = 'https://www.google.com/maps?q=' . rawurlencode( $address ) . '&z=15&output=embed';
?>
<section class="section" aria-labelledby="titre-acces">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                <h2 class="section-title" id="titre-acces"><?php echo esc_html( $title ); ?></h2>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="bi bi-geo-alt me-2 text-primary" aria-hidden="true"></i><?php echo esc_html( $address ); ?></li>
                    <li class="mb-3"><i class="bi bi-clock me-2 text-primary" aria-hidden="true"></i><?php echo esc_html( $schedule ); ?></li>
                    <li class="mb-3"><i class="bi bi-telephone me-2 text-primary" aria-hidden="true"></i><a href="<?php echo esc_url( $phone_url ); ?>"><?php echo esc_html( $phone_label ); ?></a></li>
                    <li class="mb-4"><i class="bi bi-envelope me-2 text-primary" aria-hidden="true"></i><a href="<?php echo esc_url( $email_url ); ?>"><?php echo esc_html( $email_label ); ?></a></li>
                </ul>
                <a class="btn btn-lumeo" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
            </div>
            <div class="col-lg-7">
                <div class="acces-map-frame">
                    <iframe
                        class="acces-map-iframe"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        src="<?php echo esc_url( $map_embed_url ); ?>"
                        title="Carte Google Maps du spa"
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
