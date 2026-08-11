import { __ } from '@wordpress/i18n';
import {
    InspectorControls,
    RichText,
    useBlockProps,
} from '@wordpress/block-editor';
import {
    Button,
    PanelBody,
    SelectControl,
    TextControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

export default function Edit( { attributes, setAttributes } ) {
    const blockProps = useBlockProps();
    const {
        eyebrow,
        title,
        buttonText,
        buttonUrl,
        selectedGallery = [],
    } = attributes;

    const galleryPosts = useSelect( ( select ) => {
        const core = select( 'core' );
        return core.getEntityRecords( 'postType', 'gallery', {
            per_page: -1,
            orderby: 'title',
            order: 'asc',
        } ) || [];
    }, [] );

    const options = galleryPosts.map( ( post ) => ( {
        label: post.title?.rendered || post.title || `Image #${ post.id }`,
        value: String( post.id ),
    } ) );

    const selectedGalleryIds = Array.isArray( selectedGallery ) ? selectedGallery.map( String ) : [];
    const orderedSelectedGallery = selectedGalleryIds
        .map( ( id ) => galleryPosts.find( ( post ) => String( post.id ) === id ) )
        .filter( Boolean );

    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Galerie', 'spa' ) } initialOpen={ true }>
                    <SelectControl
                        label={ __( 'Sélectionner les images à afficher', 'spa' ) }
                        value={ selectedGalleryIds }
                        options={ options }
                        multiple={ true }
                        onChange={ ( value ) => setAttributes( { selectedGallery: value } ) }
                    />
                    <TextControl
                        label={ __( 'Texte du bouton', 'spa' ) }
                        value={ buttonText }
                        onChange={ ( value ) => setAttributes( { buttonText: value } ) }
                    />
                    <TextControl
                        label={ __( 'Lien du bouton', 'spa' ) }
                        value={ buttonUrl }
                        onChange={ ( value ) => setAttributes( { buttonUrl: value } ) }
                    />
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                <section className="section" aria-labelledby="titre-galerie">
                    <div className="container">
                        <div className="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
                            <div>
                                <RichText
                                    tagName="span"
                                    className="section-eyebrow"
                                    value={ eyebrow }
                                    onChange={ ( value ) => setAttributes( { eyebrow: value } ) }
                                    placeholder={ __( 'Étiquette', 'spa' ) }
                                />
                                <RichText
                                    tagName="h2"
                                    className="section-title mb-0"
                                    id="titre-galerie"
                                    value={ title }
                                    onChange={ ( value ) => setAttributes( { title: value } ) }
                                    placeholder={ __( 'Titre de la galerie', 'spa' ) }
                                />
                            </div>
                            <Button variant="secondary" href={ buttonUrl }>{ buttonText }</Button>
                        </div>
                        <div className="row g-3">
                            { orderedSelectedGallery.map( ( post ) => (
                                <div key={ post.id } className="col-6 col-md-4">
                                    <a className="galerie-item" href={ buttonUrl }>
                                        <img
                                            src={ post.featured_media_url || post.thumbnail || '' }
                                            alt={ post.title?.rendered || post.title || '' }
                                            loading="lazy"
                                        />
                                    </a>
                                </div>
                            ) ) }
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}
