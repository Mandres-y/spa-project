<?php
class PrixMetaBox
{
    // key
    const PRIX_META_KEY = 'spa_prix'; // Clé pour le prix
    const NONCE = '_spa_prix_nonce';

    public static function register()
    {
        add_action('add_meta_boxes', [self::class, 'add']);
        add_action('save_post', [self::class, 'save']);
    }

    public static function add()
    {
        add_meta_box(self::PRIX_META_KEY, 'Prix de l\'article', [self::class, 'render'], 'post', 'side');
    }

    public static function render($post)
    {
        $prix_value = get_post_meta($post->ID, self::PRIX_META_KEY, true); // Récupérer la valeur du champ de prix

        wp_nonce_field(self::NONCE, self::NONCE); // Ajouter un champ nonce pour la sécurité
        ?>
        <label for="spaprix">Prix</label>
        <input type="number" id="spaprix" name="<?= self::PRIX_META_KEY ?>" value="<?= esc_attr($prix_value) ?>" step="any">
        <?php
    }

    public static function save($post_id)
    {
        // Vérifier la présence du nonce et la vérification du nonce
        if (!isset($_POST[self::NONCE]) || !wp_verify_nonce($_POST[self::NONCE], self::NONCE)) {
            return;
        }

        // Vérifier la permission de l'utilisateur pour sauvegarder
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Sauvegarder la valeur du champ de prix
        if (array_key_exists(self::PRIX_META_KEY, $_POST)) {
            update_post_meta($post_id, self::PRIX_META_KEY, sanitize_text_field($_POST[self::PRIX_META_KEY]));
        }
    }
}

