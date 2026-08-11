import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	RangeControl,
	SelectControl,
	Spinner,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( { className: 'section' } );
	const {
		eyebrow,
		title,
		imageIds = [],
		maxImages,
		columns,
		showButton,
		buttonText,
		buttonUrl,
	} = attributes;

	// getEntityRecords renvoie null tant que la requête n'est pas résolue :
	// on distingue « en cours de chargement » de « aucun résultat ».
	const { medias, isLoading } = useSelect(
		( select ) => {
			if ( ! imageIds.length ) {
				return { medias: [], isLoading: false };
			}

			const core = select( 'core' );
			const args = [
				'postType',
				'attachment',
				{ include: imageIds, per_page: imageIds.length },
			];

			return {
				medias: core.getEntityRecords( ...args ),
				isLoading: ! core.hasFinishedResolution( 'getEntityRecords', args ),
			};
		},
		[ imageIds ]
	);

	// L'API REST ne garantit pas l'ordre de `include` : on rétablit celui du bloc.
	const orderedMedias = imageIds
		.map( ( id ) => ( medias || [] ).find( ( media ) => media.id === id ) )
		.filter( Boolean );

	const visibleMedias =
		maxImages > 0 ? orderedMedias.slice( 0, maxImages ) : orderedMedias;

	const colClass =
		columns === 4 ? 'col-6 col-md-4 col-lg-3' : 'col-6 col-md-4';

	const getPreviewUrl = ( media ) =>
		media?.media_details?.sizes?.medium?.source_url ||
		media?.media_details?.sizes?.thumbnail?.source_url ||
		media?.source_url ||
		'';

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Images', 'spa' ) } initialOpen={ true }>
					<MediaUploadCheck>
						<MediaUpload
							multiple
							gallery
							addToGallery
							allowedTypes={ [ 'image' ] }
							value={ imageIds }
							onSelect={ ( images ) =>
								setAttributes( {
									imageIds: images.map( ( image ) => image.id ),
								} )
							}
							render={ ( { open } ) => (
								<Button variant="secondary" onClick={ open }>
									{ imageIds.length
										? __( 'Modifier la sélection', 'spa' )
										: __( 'Choisir des images', 'spa' ) }
								</Button>
							) }
						/>
					</MediaUploadCheck>

					{ imageIds.length > 0 && (
						<p className="components-base-control__help">
							{ imageIds.length }{ ' ' }
							{ __( 'image(s) sélectionnée(s)', 'spa' ) }
						</p>
					) }

					<RangeControl
						label={ __( 'Nombre maximum affiché', 'spa' ) }
						help={ __( '0 = toutes les images sélectionnées.', 'spa' ) }
						value={ maxImages }
						onChange={ ( value ) =>
							setAttributes( { maxImages: value ?? 0 } )
						}
						min={ 0 }
						max={ 24 }
					/>

					<SelectControl
						label={ __( 'Colonnes (grand écran)', 'spa' ) }
						value={ String( columns ) }
						options={ [
							{ label: '3', value: '3' },
							{ label: '4', value: '4' },
						] }
						onChange={ ( value ) =>
							setAttributes( { columns: parseInt( value, 10 ) } )
						}
					/>
				</PanelBody>

				<PanelBody title={ __( 'Bouton', 'spa' ) } initialOpen={ false }>
					<ToggleControl
						label={ __( 'Afficher le bouton', 'spa' ) }
						checked={ !! showButton }
						onChange={ ( value ) =>
							setAttributes( { showButton: value } )
						}
					/>
					{ showButton && (
						<>
							<TextControl
								label={ __( 'Texte du bouton', 'spa' ) }
								value={ buttonText }
								onChange={ ( value ) =>
									setAttributes( { buttonText: value } )
								}
							/>
							<TextControl
								label={ __( 'Lien du bouton', 'spa' ) }
								help={ __(
									'URL de la page galerie complète.',
									'spa'
								) }
								value={ buttonUrl }
								onChange={ ( value ) =>
									setAttributes( { buttonUrl: value } )
								}
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div className="container">
					<div className="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
						<div>
							<RichText
								tagName="span"
								className="section-eyebrow"
								value={ eyebrow }
								onChange={ ( value ) =>
									setAttributes( { eyebrow: value } )
								}
								placeholder={ __( 'Étiquette', 'spa' ) }
							/>
							<RichText
								tagName="h2"
								className="section-title mb-0"
								value={ title }
								onChange={ ( value ) =>
									setAttributes( { title: value } )
								}
								placeholder={ __( 'Titre de la galerie', 'spa' ) }
							/>
						</div>
						{ showButton && buttonText && (
							<span className="btn btn-lumeo-outline">
								{ buttonText }
							</span>
						) }
					</div>

					{ isLoading && <Spinner /> }

					{ ! isLoading && visibleMedias.length === 0 && (
						<Notice status="info" isDismissible={ false }>
							{ __(
								'Aucune image sélectionnée — utilisez « Choisir des images » dans la colonne de droite.',
								'spa'
							) }
						</Notice>
					) }

					{ ! isLoading && visibleMedias.length > 0 && (
						<div className="row g-3">
							{ visibleMedias.map( ( media ) => (
								<div key={ media.id } className={ colClass }>
									<span className="galerie-item">
										<img
											src={ getPreviewUrl( media ) }
											alt={ media.alt_text || '' }
											loading="lazy"
										/>
									</span>
								</div>
							) ) }
						</div>
					) }
				</div>
			</div>
		</>
	);
}
