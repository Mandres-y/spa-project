<?php

function spa_add_theme_options_page() {

    add_menu_page(
        'Paramètres du thème',
        'SPA',
        'manage_options',
        'spa-theme-options',
        'spa_theme_options_page',
        'dashicons-admin-generic',
        30
    );

}

add_action('admin_menu', 'spa_add_theme_options_page');

function spa_theme_options_page() {
    ?>

    <div class="wrap">

        <h1>Paramètres du thème</h1>

        <form method="post" action="options.php">

            <?php

            settings_fields('spa_settings');

            do_settings_sections('spa-theme-options');

            submit_button();

            ?>

        </form>

    </div>

    <?php
}

function spa_register_settings() {

    register_setting(
        'spa_settings',
        'spa_address',
        [
            'sanitize_callback' => 'sanitize_text_field'
        ]
    );

    register_setting(
        'spa_settings',
        'spa_phone',
        [
            'sanitize_callback' => 'sanitize_text_field'
        ]
    );

    register_setting(
        'spa_settings',
        'spa_email',
        [
            'sanitize_callback' => 'sanitize_email'
        ]
    );

    register_setting(
        'spa_settings',
        'spa_schedule',
        [
            'sanitize_callback' => 'sanitize_text_field'
        ]
    );

    add_settings_section(
        'spa_general_section',
        'Informations générales',
        '__return_false',
        'spa-theme-options'
    );

    add_settings_field(
        'spa_address',
        'Adresse',
        'spa_address_callback',
        'spa-theme-options',
        'spa_general_section'
    );

    add_settings_field(
        'spa_phone',
        'Téléphone',
        'spa_phone_callback',
        'spa-theme-options',
        'spa_general_section'
    );


    add_settings_field(
        'spa_email',
        'Email',
        'spa_email_callback',
        'spa-theme-options',
        'spa_general_section'
    );

    add_settings_field(
        'spa_schedule',
        'Planning',
        'spa_schedule_callback',
        'spa-theme-options',
        'spa_general_section'
    );

}

add_action('admin_init', 'spa_register_settings');

function spa_phone_callback() {
    ?>
    <input
        type="text"
        name="spa_phone"
        value="<?php echo esc_attr( get_option( 'spa_phone' ) ); ?>"
        class="regular-text"
    >
    <?php
}

function spa_email_callback() {
    ?>
    <input
        type="email"
        name="spa_email"
        value="<?php echo esc_attr(get_option('spa_email')); ?>"
        class="regular-text"
    >
    <?php
}

function spa_address_callback() {
    ?>
    <input
        type="text"
        name="spa_address"
        value="<?php echo esc_attr( get_option( 'spa_address' ) ); ?>"
        class="regular-text"
    >
    <?php
}

function spa_schedule_callback() {
    ?>
    <input
        type="text"
        name="spa_schedule"
        value="<?php echo esc_attr( get_option( 'spa_schedule' ) ); ?>"
        class="regular-text"
    >
    <?php
}