<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enregistre le Custom Post Type "Soins"
 */
function spa_register_soins_cpt() {

	$labels = array(
		'name'                  => __( 'Soins', 'spa' ),
		'singular_name'         => __( 'Soin', 'spa' ),
		'menu_name'             => __( 'Soins', 'spa' ),
		'name_admin_bar'        => __( 'Soin', 'spa' ),
		'add_new'               => __( 'Ajouter', 'spa' ),
		'add_new_item'          => __( 'Ajouter un soin', 'spa' ),
		'edit_item'             => __( 'Modifier le soin', 'spa' ),
		'new_item'              => __( 'Nouveau soin', 'spa' ),
		'view_item'             => __( 'Voir le soin', 'spa' ),
		'all_items'             => __( 'Tous les soins', 'spa' ),
		'search_items'          => __( 'Rechercher un soin', 'spa' ),
		'not_found'             => __( 'Aucun soin trouvé', 'spa' ),
		'not_found_in_trash'    => __( 'Aucun soin dans la corbeille', 'spa' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-heart',
		'supports'           => array(
			'title',
			'thumbnail',
		),
		'show_in_rest'       => true,
		'has_archive'        => true,
		'rewrite'            => array(
			'slug' => 'soins',
		),
	);

	register_post_type( 'soin', $args );

}

add_action( 'init', 'spa_register_soins_cpt' );

/**
 * Catégories des soins
 */
function spa_register_soin_taxonomy() {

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
		'soin_category',
		'soin',
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug' => 'categorie-soin',
			),
		)
	);

}

add_action( 'init', 'spa_register_soin_taxonomy' );