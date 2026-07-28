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
        
                    <?php get_template_part('template-parts/cards/soins') ?>
        

        <p class="text-center soin-meta mt-4 d-none" id="soins-aucun">
            Aucun soin ne correspond à ces critères — essayez d'élargir vos filtres.
        </p>
    </div>
</section>
<?php
get_footer();
