<?php get_header(); ?>
<header class="page-hero" aria-label="Titre de page">
  <div class="container">
    <span class="section-eyebrow">Formules &amp; bons plans</span>
    <h1 class="section-title">Offres &amp; Forfaits</h1>
    <p class="section-lead">Des formules pensées pour prolonger le plaisir : à deux, à la journée, ou au fil des saisons.</p>
  </div>
</header>

<section class="section pt-4" aria-labelledby="titre-forfaits">
  <div class="container">
    <h2 class="visually-hidden" id="titre-forfaits">Nos forfaits</h2>
    <div class="row g-4">
      <?php if (have_posts()): ?>
        <?php while (have_posts()): the_post(); ?>
          <?php get_template_part('template-parts/cards/offres') ?>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
      <?php endif; ?>
      <?php get_template_part('template-parts/avantages-offres/avantages') ?>
    </div>
  </div>
</section>

<?php get_footer() ?>