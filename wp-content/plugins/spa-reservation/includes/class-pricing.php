<?php
/**
 * Tarification.
 *
 * Règle non négociable : le client n'envoie que des identifiants de soins. Prix
 * et durées sont **toujours** relus depuis le CPT `soin` et ses champs ACF. La
 * maquette portait `data-prix` et `data-duree` dans le DOM ; s'en servir
 * permettrait de régler un rituel à 240 € pour 1 €.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Calcule les montants à partir du catalogue.
 */
class Spa_Reservation_Pricing {

	const SOIN_POST_TYPE = 'soin';

	/**
	 * Lit un champ ACF avec repli sur la métadonnée brute.
	 *
	 * Le thème impose ACF, mais un plugin ne doit pas tomber en erreur fatale si
	 * l'extension est désactivée le temps d'une maintenance.
	 *
	 * @param string $field   Nom du champ.
	 * @param int    $post_id Contenu concerné.
	 * @return mixed
	 */
	private static function field( $field, $post_id ) {
		if ( function_exists( 'get_field' ) ) {
			return get_field( $field, $post_id );
		}

		return get_post_meta( $post_id, $field, true );
	}

	/**
	 * Titre d'un soin, entités HTML résolues.
	 *
	 * WordPress ré-encode les esperluettes et apostrophes typographiques dans
	 * `post_title` (« Accès Piscine &amp;amp; Hammam »). En HTML c'est correct,
	 * mais ces valeurs partent aussi en JSON vers le tunnel, qui les injecte via
	 * `textContent` : sans décodage, le client lirait « Coup d&rsquo;Œil ».
	 *
	 * @param int $soin_id Soin.
	 * @return string
	 */
	public static function get_title( $soin_id ) {
		return html_entity_decode( get_the_title( (int) $soin_id ), ENT_QUOTES, 'UTF-8' );
	}

	/**
	 * Le contenu est-il un soin publié ?
	 *
	 * @param int $soin_id Identifiant candidat.
	 * @return bool
	 */
	public static function is_valid_soin( $soin_id ) {
		$post = get_post( (int) $soin_id );

		return $post
			&& self::SOIN_POST_TYPE === $post->post_type
			&& 'publish' === $post->post_status;
	}

	/**
	 * Durée d'un soin, en minutes.
	 *
	 * @param int $soin_id Soin.
	 * @return int
	 */
	public static function get_duration( $soin_id ) {
		if ( ! self::is_valid_soin( $soin_id ) ) {
			return 0;
		}

		return max( 0, (int) self::field( 'duration', (int) $soin_id ) );
	}

	/**
	 * Prix d'un soin.
	 *
	 * @param int $soin_id Soin.
	 * @return float
	 */
	public static function get_price( $soin_id ) {
		if ( ! self::is_valid_soin( $soin_id ) ) {
			return 0.0;
		}

		return max( 0, (float) self::field( 'price', (int) $soin_id ) );
	}

	/**
	 * Devis complet pour une sélection de soins.
	 *
	 * @param int[] $soin_ids Identifiants postés par le client.
	 * @return array|WP_Error Lignes, total et durée, ou erreur si la sélection est invalide.
	 */
	public static function get_quote( array $soin_ids ) {
		$soin_ids = array_values( array_unique( array_filter( array_map( 'intval', $soin_ids ) ) ) );

		if ( ! $soin_ids ) {
			return new WP_Error(
				'spa_reservation_empty_selection',
				__( 'Veuillez sélectionner au moins un soin.', 'spa-reservation' ),
				array( 'status' => 400 )
			);
		}

		$lines    = array();
		$total    = 0.0;
		$duration = 0;

		foreach ( $soin_ids as $soin_id ) {
			if ( ! self::is_valid_soin( $soin_id ) ) {
				return new WP_Error(
					'spa_reservation_invalid_soin',
					sprintf(
						/* translators: %d : identifiant du soin refusé. */
						__( 'Le soin #%d est introuvable ou n\'est plus proposé.', 'spa-reservation' ),
						$soin_id
					),
					array( 'status' => 400 )
				);
			}

			$price       = self::get_price( $soin_id );
			$soin_length = self::get_duration( $soin_id );

			$lines[] = array(
				'id'       => $soin_id,
				'title'    => self::get_title( $soin_id ),
				'price'    => $price,
				'duration' => $soin_length,
			);

			$total    += $price;
			$duration += $soin_length;
		}

		if ( $duration <= 0 ) {
			return new WP_Error(
				'spa_reservation_no_duration',
				__( 'La durée de ces soins n\'est pas renseignée : la réservation est impossible.', 'spa-reservation' ),
				array( 'status' => 409 )
			);
		}

		return array(
			'lines'    => $lines,
			'total'    => round( $total, 2 ),
			'duration' => $duration,
		);
	}

	/**
	 * Catalogue des soins publiés, pour l'étape 1 du tunnel.
	 *
	 * @return array[]
	 */
	public static function get_catalogue() {
		$soins = get_posts(
			array(
				'post_type'      => self::SOIN_POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		$catalogue = array();

		foreach ( $soins as $soin ) {
			$duration = self::get_duration( $soin->ID );

			// Un soin sans durée ne peut pas occuper de créneau : on l'écarte du
			// tunnel plutôt que de laisser le client buter à l'étape suivante.
			if ( $duration <= 0 ) {
				continue;
			}

			$terms = get_the_terms( $soin->ID, 'soin_category' );

			$catalogue[] = array(
				'id'          => $soin->ID,
				'slug'        => $soin->post_name,
				'title'       => self::get_title( $soin->ID ),
				'description' => (string) self::field( 'short_description', $soin->ID ),
				'duration'    => $duration,
				'price'       => self::get_price( $soin->ID ),
				'category'    => ( $terms && ! is_wp_error( $terms ) )
					? html_entity_decode( $terms[0]->name, ENT_QUOTES, 'UTF-8' )
					: '',
			);
		}

		return $catalogue;
	}
}
