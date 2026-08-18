<?php

$imageUrl = !empty($attributes['imageUrl'])
    ? $attributes['imageUrl']
    : get_template_directory_uri() . '/assets/img/spa-vue.svg';
$imageAlt = $attributes['imageAlt'] ?? '';

$eyebrow = $attributes['eyebrow'] ?? '';
$title = $attributes['title'] ?? '';

$paragraph1 = $attributes['paragraph1'] ?? '';
$paragraph2 = $attributes['paragraph2'] ?? '';
$paragraph3 = $attributes['paragraph3'] ?? '';

$buttonText = $attributes['buttonText'] ?? '';
$buttonUrl = ! empty( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : spa_link( 'reservation' );
?>

<section class="section" aria-labelledby="titre-philosophie">
    <div class="container">
        <div class="row g-5 align-items-center">

            <!-- Image -->
            <div class="col-lg-6">
                <?php if ($imageUrl) : ?>
                    <img
                        class="img-fluid rounded-4 shadow"
                        src="<?php echo esc_url($imageUrl); ?>"
                        alt="<?php echo esc_attr($imageAlt); ?>">
                <?php endif; ?>
            </div>

            <!-- Contenu -->
            <div class="col-lg-6">

                <?php if ($eyebrow) : ?>
                    <span class="section-eyebrow">
                        <?php echo wp_kses_post($eyebrow); ?>
                    </span>
                <?php endif; ?>

                <?php if ($title) : ?>
                    <h2
                        id="titre-philosophie"
                        class="section-title">
                        <?php echo wp_kses_post($title); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($paragraph1) : ?>
                    <p>
                        <?php echo wp_kses_post($paragraph1); ?>
                    </p>
                <?php endif; ?>

                <?php if ($paragraph2) : ?>
                    <p>
                        <?php echo wp_kses_post($paragraph2); ?>
                    </p>
                <?php endif; ?>

                <?php if ($paragraph3) : ?>
                    <p class="mb-4">
                        <?php echo wp_kses_post($paragraph3); ?>
                    </p>
                <?php endif; ?>

                <?php if ($buttonText) : ?>
                    <a
                        class="btn btn-lumeo"
                        href="<?php echo esc_url($buttonUrl); ?>">
                        <?php echo esc_html($buttonText); ?>
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>
</section>