<?php
$eyebrow = $attributes['eyebrow'] ?? false;
$title = $attributes['title'] ?? false;
$lead = $attributes['lead'] ?? false;
?>
<header class="page-hero" aria-label="Titre de page">
    <div class="container">
        <?php if($eyebrow): ?>
        <span class="section-eyebrow"><?php echo esc_html($eyebrow) ?></span>
        <?php endif ?>
        <?php if($title): ?>
        <h1 class="section-title"><?php echo esc_html($title) ?></h1>
        <?php endif ?>
        <?php if($lead): ?>
        <p class="section-lead"><?php echo esc_html($lead) ?></p>
        <?php endif ?>
    </div>
</header>