<?php 
$page = get_page_by_path('offres');
if ($page) : 
?>
<section class="section section-alt" aria-labelledby="titre-inclus">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow"><?php the_field('overline', $page->ID) ?></span>
            <h2 class="section-title" id="titre-inclus"><?php the_field('title', $page->ID) ?></h2>
        </div>
        <div class="row g-4 text-center">
        <?php 
        $herbal_tea_room = get_field('herbal_tea_room', $page->ID);
        $kellness_kit = get_field('kellness_kit', $page->ID);
        $water_space = get_field('water_space', $page->ID);
        $flexible_report = get_field('flexible_report', $page->ID);
        if($herbal_tea_room) :
        ?>
            <div class="col-sm-6 col-lg-3">
                <div class="icon-circle mb-3"><i class="bi bi-cup-hot" aria-hidden="true"></i></div>
                <h3 class="h6"><?php echo esc_html($herbal_tea_room['title']); ?></h3>
                <p class="soin-meta"><?php echo esc_html($herbal_tea_room['short_desc']); ?></p>
            </div>
        <?php endif ?>
        <?php if($kellness_kit) : ?>
            <div class="col-sm-6 col-lg-3">
                <div class="icon-circle mb-3"><i class="bi bi-basket" aria-hidden="true"></i></div>
                <h3 class="h6"><?php echo esc_html($kellness_kit['title']); ?></h3>
                <p class="soin-meta"><?php echo esc_html($kellness_kit['short_desc']); ?></p>
            </div>
        <?php endif ?>
        <?php if($water_space) : ?>
            <div class="col-sm-6 col-lg-3">
                <div class="icon-circle mb-3"><i class="bi bi-water" aria-hidden="true"></i></div>
                <h3 class="h6"><?php echo esc_html($water_space['title']); ?></h3>
                <p class="soin-meta"><?php echo esc_html($water_space['short_desc']); ?></p>
            </div>
        <?php endif ?>
        <?php if($flexible_report) : ?>
            <div class="col-sm-6 col-lg-3">
                <div class="icon-circle mb-3"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></div>
                <h3 class="h6"><?php echo esc_html($flexible_report['title']); ?></h3>
                <p class="soin-meta"><?php echo esc_html($flexible_report['short_desc']); ?></p>
            </div>
        <?php endif ?>
        </div>
        <div class="text-center mt-5">
            <a class="btn btn-lumeo btn-lg" href="<?php echo esc_url( spa_reservation_link() ); ?>">Réserver maintenant</a>
        </div>
    </div>
</section>
<?php endif ?>