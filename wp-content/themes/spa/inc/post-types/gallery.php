<?php
function spa_register_gallery_cpt() {

	$labels = array(
		'name'                  => __( 'Gallery', 'spa' ),
		'singular_name'         => __( 'Gallery', 'spa' ),
		'menu_name'             => __( 'Galleries', 'spa' ),
		'name_admin_bar'        => __( 'Gallery', 'spa' ),
		'add_new'               => __( 'Ajouter', 'spa' ),
		'add_new_item'          => __( 'Ajouter une image', 'spa' ),
		'edit_item'             => __( 'Modifier l\'image', 'spa' ),
		'new_item'              => __( 'Nouvelle image', 'spa' ),
		'view_item'             => __( 'Voir l\'image', 'spa' ),
		'all_items'             => __( 'Toutes les images', 'spa' ),
		'search_items'          => __( 'Rechercher une image', 'spa' ),
		'not_found'             => __( 'Aucune image trouvée', 'spa' ),
		'not_found_in_trash'    => __( 'Aucune image dans la corbeille', 'spa' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-format-gallery',
		'supports'           => array(
			'title',
			'thumbnail',
		),
		'show_in_rest'       => true,
		'has_archive'        => true,
		'rewrite'            => array(
			'slug' => 'galleries',
		),
	);

	register_post_type( 'gallery', $args );

}

add_action( 'init', 'spa_register_gallery_cpt' );
;