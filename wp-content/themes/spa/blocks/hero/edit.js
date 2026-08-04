import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl, PanelBody, Button } from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';

const HERO_FALLBACK = '/wp-content/themes/spa/assets/img/hero.svg';

export default function Edit( { attributes, setAttributes } ) {
    const blockProps = useBlockProps();
    const { eyebrow, title, description, buttonText, buttonUrl, secondaryText, secondaryUrl, mediaUrl, mediaId } = attributes;

    const onSelectImage = ( media ) => {
        setAttributes( {
            mediaId: media.id,
            mediaUrl: media.url,
        } );
    };

    return (
        <>
            <div { ...blockProps }>
                <div className="hero-editor-preview">
                    <section className="hero" aria-label="Présentation">
                        <img className="hero-media" src={ mediaUrl || HERO_FALLBACK } alt="" aria-hidden="true" />
                        <div className="hero-overlay" aria-hidden="true"></div>
                        <div className="container py-5">
                            <div className="row">
                                <div className="col-lg-7">
                                    <span className="section-eyebrow">{ eyebrow }</span>
                                    <h1>{ title }</h1>
                                    <p className="lead my-4">{ description }</p>
                                    <div className="d-flex flex-wrap gap-3">
                                        <a className="btn btn-lumeo btn-lg" href={ buttonUrl }>
                                            <i className="bi bi-calendar-heart me-2" aria-hidden="true"></i>{ buttonText }
                                        </a>
                                        <a className="btn btn-lumeo-outline btn-lg" href={ secondaryUrl }>{ secondaryText }</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <div className="block-editor__tools">
                <PanelBody title={ __( 'Contenu du hero', 'spa' ) } initialOpen={ true }>
                    <TextControl label={ __( 'Étiquette', 'spa' ) } value={ eyebrow } onChange={ ( value ) => setAttributes( { eyebrow: value } ) } />
                    <TextControl label={ __( 'Titre', 'spa' ) } value={ title } onChange={ ( value ) => setAttributes( { title: value } ) } />
                    <TextareaControl label={ __( 'Description', 'spa' ) } value={ description } onChange={ ( value ) => setAttributes( { description: value } ) } />
                    <TextControl label={ __( 'Texte du bouton principal', 'spa' ) } value={ buttonText } onChange={ ( value ) => setAttributes( { buttonText: value } ) } />
                    <TextControl label={ __( 'Lien du bouton principal', 'spa' ) } value={ buttonUrl } onChange={ ( value ) => setAttributes( { buttonUrl: value } ) } />
                    <TextControl label={ __( 'Texte du bouton secondaire', 'spa' ) } value={ secondaryText } onChange={ ( value ) => setAttributes( { secondaryText: value } ) } />
                    <TextControl label={ __( 'Lien du bouton secondaire', 'spa' ) } value={ secondaryUrl } onChange={ ( value ) => setAttributes( { secondaryUrl: value } ) } />
                </PanelBody>
                <PanelBody title={ __( 'Image de fond', 'spa' ) } initialOpen={ false }>
                    <MediaUploadCheck>
                        <MediaUpload
                            onSelect={ onSelectImage }
                            allowedTypes={ [ 'image' ] }
                            value={ mediaId }
                            render={ ( { open } ) => (
                                <Button variant="secondary" onClick={ open }>
                                    { __( 'Choisir une image', 'spa' ) }
                                </Button>
                            ) }
                        />
                    </MediaUploadCheck>
                </PanelBody>
            </div>
        </>
    );
}
