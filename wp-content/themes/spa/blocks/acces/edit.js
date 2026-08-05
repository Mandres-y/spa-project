import { __ } from '@wordpress/i18n';
import {
    InspectorControls,
    RichText,
    useBlockProps,
} from '@wordpress/block-editor';
import {
    PanelBody,
    TextControl,
} from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
    const blockProps = useBlockProps();
    const {
        eyebrow,
        title,
        address,
        schedule,
        phoneLabel,
        phoneUrl,
        emailLabel,
        emailUrl,
        buttonText,
        buttonUrl,
        mapEmbedUrl,
    } = attributes;

    const mapPreviewUrl = mapEmbedUrl || `https://www.google.com/maps?q=${ encodeURIComponent( address ) }&z=15&output=embed`;

    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Contenu de l’accès', 'spa' ) } initialOpen={ true }>
                    <TextControl label={ __( 'Lien du bouton', 'spa' ) } value={ buttonUrl } onChange={ ( value ) => setAttributes( { buttonUrl: value } ) } />
                    <TextControl label={ __( 'URL téléphone', 'spa' ) } value={ phoneUrl } onChange={ ( value ) => setAttributes( { phoneUrl: value } ) } />
                    <TextControl label={ __( 'URL e-mail', 'spa' ) } value={ emailUrl } onChange={ ( value ) => setAttributes( { emailUrl: value } ) } />
                    <TextControl label={ __( 'URL d’intégration Google Maps', 'spa' ) } value={ mapEmbedUrl } onChange={ ( value ) => setAttributes( { mapEmbedUrl: value } ) } help={ __( 'Copie l’URL “src” de l’iframe Google Maps. Exemple : https://www.google.com/maps?q=...&output=embed', 'spa' ) } />
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                <section className="section" aria-labelledby="titre-acces">
                    <div className="container">
                        <div className="row g-4 align-items-center">
                            <div className="col-lg-5">
                                <RichText
                                    tagName="span"
                                    className="section-eyebrow"
                                    value={ eyebrow }
                                    onChange={ ( value ) => setAttributes( { eyebrow: value } ) }
                                    placeholder={ __( 'Étiquette', 'spa' ) }
                                />
                                <RichText
                                    tagName="h2"
                                    className="section-title"
                                    id="titre-acces"
                                    value={ title }
                                    onChange={ ( value ) => setAttributes( { title: value } ) }
                                    placeholder={ __( 'Titre de la section', 'spa' ) }
                                />
                                <ul className="list-unstyled">
                                    <li className="mb-3">
                                        <i className="bi bi-geo-alt me-2 text-primary" aria-hidden="true"></i>
                                        <RichText
                                            tagName="span"
                                            value={ address }
                                            onChange={ ( value ) => setAttributes( { address: value } ) }
                                            placeholder={ __( 'Adresse', 'spa' ) }
                                        />
                                    </li>
                                    <li className="mb-3">
                                        <i className="bi bi-clock me-2 text-primary" aria-hidden="true"></i>
                                        <RichText
                                            tagName="span"
                                            value={ schedule }
                                            onChange={ ( value ) => setAttributes( { schedule: value } ) }
                                            placeholder={ __( 'Horaires', 'spa' ) }
                                        />
                                    </li>
                                    <li className="mb-3">
                                        <i className="bi bi-telephone me-2 text-primary" aria-hidden="true"></i>
                                        <a href={ phoneUrl }>
                                            <RichText
                                                tagName="span"
                                                value={ phoneLabel }
                                                onChange={ ( value ) => setAttributes( { phoneLabel: value } ) }
                                                placeholder={ __( 'Téléphone', 'spa' ) }
                                            />
                                        </a>
                                    </li>
                                    <li className="mb-4">
                                        <i className="bi bi-envelope me-2 text-primary" aria-hidden="true"></i>
                                        <a href={ emailUrl }>
                                            <RichText
                                                tagName="span"
                                                value={ emailLabel }
                                                onChange={ ( value ) => setAttributes( { emailLabel: value } ) }
                                                placeholder={ __( 'E-mail', 'spa' ) }
                                            />
                                        </a>
                                    </li>
                                </ul>
                                <a className="btn btn-lumeo" href={ buttonUrl }>
                                    <RichText
                                        tagName="span"
                                        value={ buttonText }
                                        onChange={ ( value ) => setAttributes( { buttonText: value } ) }
                                        placeholder={ __( 'Bouton', 'spa' ) }
                                    />
                                </a>
                            </div>
                            <div className="col-lg-7">
                                <div className="acces-map-frame">
                                    <iframe
                                        className="acces-map-iframe"
                                        loading="lazy"
                                        referrerPolicy="no-referrer-when-downgrade"
                                        src={ mapPreviewUrl }
                                        title={ __( 'Carte Google Maps du spa', 'spa' ) }
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}
