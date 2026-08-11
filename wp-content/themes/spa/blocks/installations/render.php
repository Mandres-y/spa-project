<?php

/**
 * @var array $attributes
 */

$eyebrow = $attributes['eyebrow'] ?? '';
$title   = $attributes['title'] ?? '';
$lead    = $attributes['lead'] ?? '';
$cards   = $attributes['cards'] ?? [];

$wrapper_attributes = get_block_wrapper_attributes([
    'class' => 'section section-alt',
]);
?>

<section <?php echo $wrapper_attributes; ?> aria-labelledby="titre-installations">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow"><?php echo esc_html($eyebrow); ?></span>
            <h2 class="section-title" id="titre-installations"><?php echo esc_html($title); ?></h2>
            <p class="section-lead mx-auto"><?php echo wp_kses_post($lead); ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ($cards as $card) : ?>
                <div class="col-md-6 col-lg-3">
                    <article class="card card-lumeo h-100">
                        <img
                            class="card-img-top"
                            src="<?php echo esc_url($card['imageUrl'] ?? ''); ?>"
                            alt="<?php echo esc_attr($card['imageAlt'] ?? ''); ?>"
                            loading="lazy">
                        <div class="card-body">
                            <h3 class="h5"><?php echo esc_html($card['title'] ?? ''); ?></h3>
                            <p class="soin-meta mb-0"><?php echo esc_html($card['description'] ?? ''); ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>