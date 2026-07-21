<?php
get_header();
?>

<header class="page-hero" aria-label="Titre de page">
    <div class="container">
        <span class="section-eyebrow">La carte des soins</span>
        <h1 class="section-title">Nos soins &amp; prestations</h1>
        <p class="section-lead">Massages, soins du visage et du corps, rituels signature, accès aux espaces bien-être : composez votre moment de détente.</p>
    </div>
</header>
<section class="section pt-4" aria-labelledby="titre-filtres">
    <div class="container">
        <h2 class="visually-hidden" id="titre-filtres">Filtrer les soins</h2>
        <?php
        $categories = get_terms(array(
            'taxonomy'   => 'soin_category',
            'hide_empty' => true,
        ));
        ?>
        <form class="card card-lumeo p-3 p-md-4 mb-5">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="filtre-categorie">Catégorie</label>
                    <select class="form-select" id="filtre-categorie">
                        <option value="toutes">Toutes les catégories</option>
                        <?php foreach ($categories as $category) : ?>

                            <option value="<?php echo esc_attr($category->slug); ?>">
                                <?php echo esc_html($category->name); ?>
                            </option>

                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filtre-duree">Durée</label>
                    <select class="form-select" id="filtre-duree">
                        <option value="toutes" selected>Toutes les durées</option>
                        <?php if (have_posts()) :
                            while (have_posts()) : the_post();
                                $duration = get_field('price');
                            endwhile;
                        endif ?>
                        <option value="court">30 min ou moins</option>
                        <option value="moyen">30 à 60 min</option>
                        <option value="long">Plus de 60 min</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filtre-prix">Budget</label>
                    <select class="form-select" id="filtre-prix">
                        <option value="tous" selected>Tous les budgets</option>
                        <option value="eco">Moins de 60 €</option>
                        <option value="confort">60 € à 100 €</option>
                        <option value="premium">Plus de 100 €</option>
                    </select>
                </div>
                <div class="col-md-2 text-md-end">
                    <p class="mb-0 soin-meta"><strong id="soins-count"></strong> soin(s)</p>
                </div>
            </div>
        </form>

        <!-- ======================= GRILLE DES SOINS ======================= -->
        <div class="row g-4" id="soins-grid">
            <?php if (have_posts()) : ?>

                <?php while (have_posts()) : the_post();

                    $terms = get_the_terms(get_the_ID(), 'soin_category');

                    $category_slug = '';

                    if ($terms && !is_wp_error($terms)) {
                        $category_slug = $terms[0]->slug;
                    }

                ?>
                    <div class="col-sm-6 col-lg-4" data-categorie="<?php echo esc_attr($category_slug); ?>" data-duree="<?php the_field('duration') ?>" data-prix="<?php the_field('price') ?>">
                        <article class="card card-lumeo h-100">
                            <img class="card-img-top" src="<?php the_post_thumbnail_url() ?>" loading="lazy">
                            <div class="card-body">
                                <?php
                                $terms = get_the_terms(get_the_ID(), 'soin_category');

                                if ($terms && !is_wp_error($terms)) :
                                ?>

                                    <span class="badge-lumeo mb-2">
                                        <?php echo esc_html($terms[0]->name); ?>
                                    </span>

                                <?php endif; ?>
                                <h3 class="h5"><?php the_title() ?></h3>
                                <p class="soin-meta"><?php the_field('short_description'); ?></p>
                                <p class="soin-meta mb-1"><i class="bi bi-clock me-1" aria-hidden="true"></i><?php the_field('duration')?>min</p>
                                <p class="soin-prix mb-3"><?php the_field('price'); ?> €</p>
                                <a class="btn btn-lumeo-outline btn-sm" href="reservation.html?soin=massage-signature">Réserver ce soin</a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>

            <?php endif; ?>
        </div>

        <p class="text-center soin-meta mt-4 d-none" id="soins-aucun">
            Aucun soin ne correspond à ces critères — essayez d'élargir vos filtres.
        </p>
    </div>
</section>
<?php
get_footer();
