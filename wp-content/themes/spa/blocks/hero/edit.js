import { __ } from '@wordpress/i18n';
import {
    InspectorControls,
    MediaUpload,
    MediaUploadCheck,
    RichText,
    useBlockProps,
} from '@wordpress/block-editor';
import { TextControl, PanelBody, Button, ToggleControl } from '@wordpress/components';

const HERO_FALLBACK = '/wp-content/themes/spa/assets/img/hero.svg';

export default function Edit( { attributes, setAttributes } ) {
    const blockProps = useBlockProps();
    const {
        eyebrow,
        title,
        description,
        buttonText,
        buttonUrl,
        secondaryText,
        secondaryUrl,
        showPrimaryButton,
        showSecondaryButton,
        mediaUrl,
        mediaId,
    } = attributes;

    const onSelectImage = ( media ) => {
        setAttributes( {
            mediaId: media.id,
            mediaUrl: media.url,
        } );
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Contenu du hero', 'spa' ) } initialOpen={ true }>
                    <ToggleControl
                        label={ __( 'Afficher le bouton principal', 'spa' ) }
                        checked={ !! showPrimaryButton }
                        onChange={ ( value ) => setAttributes( { showPrimaryButton: value } ) }
                    />
                    <TextControl label={ __( 'Texte du bouton principal', 'spa' ) } value={ buttonText } onChange={ ( value ) => setAttributes( { buttonText: value } ) } />
                    <TextControl label={ __( 'Lien du bouton principal', 'spa' ) } value={ buttonUrl } onChange={ ( value ) => setAttributes( { buttonUrl: value } ) } />
                    <ToggleControl
                        label={ __( 'Afficher le bouton secondaire', 'spa' ) }
                        checked={ !! showSecondaryButton }
                        onChange={ ( value ) => setAttributes( { showSecondaryButton: value } ) }
                    />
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
            </InspectorControls>

            <div { ...blockProps }>
                <div className="hero-editor-preview">
                    <section className="hero" aria-label="Présentation">
                        <img className="hero-media" src={ mediaUrl || HERO_FALLBACK } alt="" aria-hidden="true" />
                        <div className="hero-overlay" aria-hidden="true"></div>
                        <div className="container py-5">
                            <div className="row">
                                <div className="col-lg-7">
                                    <RichText
                                        tagName="span"
                                        className="section-eyebrow"
                                        value={ eyebrow }
                                        onChange={ ( value ) => setAttributes( { eyebrow: value } ) }
                                        placeholder={ __( 'Étiquette', 'spa' ) }
                                    />
                                    <RichText
                                        tagName="h1"
                                        value={ title }
                                        onChange={ ( value ) => setAttributes( { title: value } ) }
                                        placeholder={ __( 'Titre du hero', 'spa' ) }
                                    />
                                    <RichText
                                        tagName="p"
                                        className="lead my-4"
                                        value={ description }
                                        onChange={ ( value ) => setAttributes( { description: value } ) }
                                        placeholder={ __( 'Description du hero', 'spa' ) }
                                    />
                                    <div className="d-flex flex-wrap gap-3">
                                        { showPrimaryButton && (
                                            <a className="btn btn-lumeo btn-lg" href={ buttonUrl }>
                                                <i className="bi bi-calendar-heart me-2" aria-hidden="true"></i>
                                                <RichText
                                                    tagName="span"
                                                    value={ buttonText }
                                                    onChange={ ( value ) => setAttributes( { buttonText: value } ) }
                                                    placeholder={ __( 'Bouton principal', 'spa' ) }
                                                />
                                            </a>
                                        ) }
                                        { showSecondaryButton && (
                                            <a className="btn btn-lumeo-outline btn-lg" href={ secondaryUrl }>
                                                <RichText
                                                    tagName="span"
                                                    value={ secondaryText }
                                                    onChange={ ( value ) => setAttributes( { secondaryText: value } ) }
                                                    placeholder={ __( 'Bouton secondaire', 'spa' ) }
                                                />
                                            </a>
                                        ) }
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </>
    );
}
