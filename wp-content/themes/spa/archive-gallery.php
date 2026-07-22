<?php get_header() ?>
<header class="page-hero" aria-label="Titre de page">
    <div class="container">
        <span class="section-eyebrow">En images</span>
        <h1 class="section-title">La galerie</h1>
        <p class="section-lead">Cliquez sur une photo pour l'agrandir. Photos définitives fournies par le client lors de l'intégration.</p>
    </div>
</header>

<section class="section pt-4" aria-label="Photos du spa">
    <div class="container">
        <div class="row g-3">
            <?php if (have_posts()) :
                while (have_posts()) : the_post(); ?>
                    <div class="col-6 col-md-4 col-lg-3"><button class="galerie-item" type="button" data-lightbox aria-label="Agrandir : <?php the_title() ?>"><img src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" loading="lazy"></button></div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox-backdrop" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo agrandie">
    <button class="lightbox-close" type="button" aria-label="Fermer la photo">&times;</button>
    <img src="" alt="">
</div>
<?php get_footer() ?>