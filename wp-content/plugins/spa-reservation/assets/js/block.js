/* Bloc éditeur du tunnel de réservation.
   Pas de JSX ni de build : le rendu front est entièrement serveur, l'éditeur
   n'a besoin que d'un aperçu statique. */
(function (blocks, element, blockEditor, i18n) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType('spa-reservation/tunnel', {
		edit: function () {
			return el(
				'div',
				blockEditor.useBlockProps({
					style: {
						border: '1px dashed #c3c4c7',
						borderRadius: '8px',
						padding: '2rem',
						textAlign: 'center'
					}
				}),
				el(
					'strong',
					null,
					__('Tunnel de réservation', 'spa-reservation')
				),
				el(
					'p',
					{ style: { margin: '0.5rem 0 0', color: '#646970' } },
					__(
						'Soins, date et créneau, coordonnées puis confirmation. Le contenu est généré à l’affichage de la page.',
						'spa-reservation'
					)
				)
			);
		},
		save: function () {
			return null;
		}
	});
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.i18n);
