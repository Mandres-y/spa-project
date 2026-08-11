<?php
$eyebrow = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'L\'expérience Lumeo';
$title = isset( $attributes['title'] ) ? $attributes['title'] : 'Pourquoi nous choisir&nbsp;?';
$items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array(
    array(
        'icon' => 'bi bi-award',
        'title' => 'Praticiens certifiés',
        'text' => 'Une équipe diplômée, formée aux techniques de massage du monde entier.',
    ),
    array(
        'icon' => 'bi bi-droplet-half',
        'title' => 'Produits naturels',
        'text' => 'Huiles et cosmétiques bio, sélectionnés auprès de producteurs locaux.',
    ),
    array(
        'icon' => 'bi bi-water',
        'title' => 'Espaces d\'exception',
        'text' => 'Piscine intérieure chauffée, hammam, sauna et salle de repos panoramique.',
    ),
    array(
        'icon' => 'bi bi-calendar-check',
        'title' => 'Réservation en ligne',
        'text' => 'Disponibilités en temps réel, confirmation immédiate par email.',
    ),
);
?>
<section class="section section-alt" aria-labelledby="titre-atouts">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
            <h2 class="section-title" id="titre-atouts"><?php echo esc_html( $title ); ?></h2>
        </div>
        <div class="row g-4">
            <?php foreach ( $items as $item ) : ?>
                <?php
                $icon = isset( $item['icon'] ) ? $item['icon'] : 'bi bi-star';
                $item_title = isset( $item['title'] ) ? $item['title'] : '';
                $item_text = isset( $item['text'] ) ? $item['text'] : '';
                ?>
                <div class="col-sm-6 col-lg-3 text-center">
                    <div class="icon-circle mb-3"><i class="<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></i></div>
                    <h3 class="h5"><?php echo esc_html( $item_title ); ?></h3>
                    <p class="soin-meta"><?php echo esc_html( $item_text ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
