<?php
$eyebrow = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'Ils nous font confiance';
$title   = isset( $attributes['title'] ) ? $attributes['title'] : 'Avis de nos hôtes';
$items   = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();

if ( empty( $items ) ) {
    $items = array(
        array(
            'rating' => 5,
            'quote' => 'Le rituel Évasion Polynésienne est une pure merveille. Deux heures hors du temps, dans un cadre magnifique.',
            'author' => 'Claire M.',
            'meta' => 'séjour en mai',
        ),
        array(
            'rating' => 5,
            'quote' => 'Réservation en ligne très simple, accueil chaleureux, massage deep tissue exceptionnel. On reviendra !',
            'author' => 'Julien R.',
            'meta' => 'séjour en juin',
        ),
        array(
            'rating' => 4,
            'quote' => "L'accès piscine + hammam en demi-journée est le complément parfait d'un séjour au resort. Cadre superbe.",
            'author' => 'Aina R.',
            'meta' => 'séjour en avril',
        ),
    );
}
?>
<section class="section section-alt" aria-labelledby="titre-avis">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
            <h2 class="section-title" id="titre-avis"><?php echo esc_html( $title ); ?></h2>
        </div>
        <div id="carousel-avis" class="carousel slide avis-carousel" data-bs-ride="carousel" data-bs-interval="7000">
            <div class="carousel-inner">
                <?php foreach ( $items as $index => $item ) : ?>
                    <?php
                    $rating = isset( $item['rating'] ) ? (int) $item['rating'] : 5;
                    $quote = isset( $item['quote'] ) ? $item['quote'] : '';
                    $author = isset( $item['author'] ) ? $item['author'] : '';
                    $meta = isset( $item['meta'] ) ? $item['meta'] : '';
                    ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <div class="avis-card text-center">
                            <p class="stars mb-2" aria-label="Note : <?php echo esc_attr( $rating ); ?> étoiles sur 5">
                                <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                    <i class="bi <?php echo $i <= $rating ? 'bi-star-fill' : 'bi-star'; ?>" aria-hidden="true"></i>
                                <?php endfor; ?>
                            </p>
                            <blockquote class="mb-2">« <?php echo esc_html( $quote ); ?> »</blockquote>
                            <footer class="soin-meta"><?php echo esc_html( $author ); ?> — <?php echo esc_html( $meta ); ?></footer>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carousel-avis" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(0.6) sepia(1) saturate(4) hue-rotate(290deg);"></span>
                <span class="visually-hidden">Avis précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel-avis" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(0.6) sepia(1) saturate(4) hue-rotate(290deg);"></span>
                <span class="visually-hidden">Avis suivant</span>
            </button>
        </div>
    </div>
</section>
