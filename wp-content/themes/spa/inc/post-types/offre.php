<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enregistre le Custom Post Type "Offres"
 */
function spa_register_offre_cpt() {

	$labels = array(
		'name'                  => __( 'Offres', 'spa' ),
		'singular_name'         => __( 'Offre', 'spa' ),
		'menu_name'             => __( 'Offres', 'spa' ),
		'name_admin_bar'        => __( 'Offre', 'spa' ),
		'add_new'               => __( 'Ajouter', 'spa' ),
		'add_new_item'          => __( 'Ajouter une offre', 'spa' ),
		'edit_item'             => __( 'Modifier l\'offre', 'spa' ),
		'new_item'              => __( 'Nouvelle offre', 'spa' ),
		'view_item'             => __( 'Voir l\'offre', 'spa' ),
		'all_items'             => __( 'Toutes les offres', 'spa' ),
		'search_items'          => __( 'Rechercher une offre', 'spa' ),
		'not_found'             => __( 'Aucune offre trouvée', 'spa' ),
		'not_found_in_trash'    => __( 'Aucune offre dans la corbeille', 'spa' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'menu_position'      => 7,
		'menu_icon'          => 'dashicons-archive',
		'supports'           => array(
			'title',
			'thumbnail',
		),
		'show_in_rest'       => true,
		'has_archive'        => true,
		'rewrite'            => array(
			'slug' => 'offres',
		),
	);

	register_post_type( 'offre', $args );

}

add_action( 'init', 'spa_register_offre_cpt' );

/**
 * Catégories des soins
 */
function spa_register_offre_taxonomy() {

	$labels = array(
		'name'              => __( 'Catégories', 'spa' ),
		'singular_name'     => __( 'Catégorie', 'spa' ),
		'search_items'      => __( 'Rechercher une catégorie', 'spa' ),
		'all_items'         => __( 'Toutes les catégories', 'spa' ),
		'edit_item'         => __( 'Modifier la catégorie', 'spa' ),
		'update_item'       => __( 'Mettre à jour la catégorie', 'spa' ),
		'add_new_item'      => __( 'Ajouter une catégorie', 'spa' ),
		'new_item_name'     => __( 'Nom de la catégorie', 'spa' ),
		'menu_name'         => __( 'Catégories', 'spa' ),
	);

	register_taxonomy(
		'offre_category',
		'offre',
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug' => 'categorie-offre',
			),
		)
	);

}

add_action( 'init', 'spa_register_offre_taxonomy' );