<?php

$eyebrow        = $attributes['eyebrow'] ?? '';
$title          = $attributes['title'] ?? '';
$button_text    = $attributes['buttonText'] ?? '';
$button_url     = $attributes['buttonUrl'] ?? '#';
$selected_images = $attributes['selectedImages'] ?? [];

// force la limite à 4, même si l'attribut a été manipulé côté front-end.
$selected_images = array_slice($selected_images, 0, 4);

$wrapper_attributes = get_block_wrapper_attributes();

$gallery_posts = [];

if (! empty($selected_images)) {
    $query = new WP_Query([
        'post_type'      => 'gallery',
        'post__in'       => $selected_images,
        'orderby'        => 'post__in', // respecte l'ordre choisi dans l'inspecteur
        'posts_per_page' => 4,
    ]);

    $gallery_posts = $query->posts;
}
?>

<section <?php echo $wrapper_attributes; ?> aria-labelledby="titre-ambiance">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <span class="section-eyebrow"><?php echo esc_html($eyebrow); ?></span>
                <h2 class="section-title mb-0" id="titre-ambiance"><?php echo esc_html($title); ?></h2>
            </div>
            <a class="btn btn-lumeo-outline" href="<?php echo esc_url($button_url); ?>">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>

        <?php if (! empty($gallery_posts)) : ?>
            <div class="row g-3">
                <?php foreach ($gallery_posts as $post) :
                    $thumb_url = get_the_post_thumbnail_url($post->ID, 'medium');
                    $thumb_alt = get_post_meta(get_post_thumbnail_id($post->ID), '_wp_attachment_image_alt', true);
                    if (empty($thumb_alt)) {
                        $thumb_alt = get_the_title($post->ID);
                    }
                ?>
                    <div class="col-6 col-md-3">
                        <a class="galerie-item" href="<?php echo esc_url($button_url); ?>">
                            <img
                                src="<?php echo esc_url($thumb_url); ?>"
                                alt="<?php echo esc_attr($thumb_alt); ?>"
                                loading="lazy">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>