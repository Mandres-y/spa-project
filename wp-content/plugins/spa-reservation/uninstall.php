<?php
/**
 * Désinstallation du plugin.
 *
 * Par défaut, **rien n'est supprimé** : une désinstallation ne doit pas faire
 * disparaître des réservations réglées. La purge complète est un choix explicite,
 * à activer en déclarant dans wp-config.php :
 *
 *     define( 'SPA_RESERVATION_REMOVE_ALL_DATA', true );
 *
 * @package spa-reservation
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! defined( 'SPA_RESERVATION_REMOVE_ALL_DATA' ) || ! SPA_RESERVATION_REMOVE_ALL_DATA ) {
	return;
}

global $wpdb;

// Réservations et leurs métadonnées.
$spa_reservation_ids = get_posts(
	array(
		'post_type'      => 'spa_reservation',
		'post_status'    => 'any',
		'numberposts'    => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);

foreach ( $spa_reservation_ids as $spa_reservation_id ) {
	wp_delete_post( $spa_reservation_id, true );
}

// Table des occupations.
$spa_reservation_table = $wpdb->prefix . 'spa_reservation_slots';
$wpdb->query( "DROP TABLE IF EXISTS {$spa_reservation_table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared

// Options.
delete_option( 'spa_reservation_settings' );
delete_option( 'spa_reservation_db_version' );
delete_option( 'spa_reservation_page_id' );
