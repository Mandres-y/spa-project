import { __ } from '@wordpress/i18n';
import {
    InspectorControls,
    RichText,
    useBlockProps,
} from '@wordpress/block-editor';
import { TextControl, TextareaControl, PanelBody, SelectControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';

export default function Edit( { attributes, setAttributes } ) {
    const blockProps = useBlockProps();
    const { title, intro, buttonText, buttonUrl, selectedPosts = [] } = attributes;

    const posts = useSelect( ( select ) => {
        const core = select( 'core' );
        return core.getEntityRecords( 'postType', 'soin', {
            per_page: -1,
            orderby: 'title',
            order: 'asc',
        } ) || [];
    }, [] );

    const options = posts.map( ( post ) => ( {
        label: post.title?.rendered || post.title || `Soin #${ post.id }`,
        value: String( post.id ),
    } ) );

    const selectedPostIds = Array.isArray( selectedPosts ) ? selectedPosts.map( String ) : [];
    const orderedSelectedPosts = selectedPostIds
        .map( ( id ) => posts.find( ( post ) => String( post.id ) === id ) )
        .filter( Boolean );

    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Soins phares', 'spa' ) } initialOpen={ true }>
                    <SelectControl
                        label={ __( 'Sélectionner les soins à afficher', 'spa' ) }
                        value={ selectedPostIds }
                        options={ options }
                        multiple={ true }
                        onChange={ ( value ) => setAttributes( { selectedPosts: value } ) }
                    />
                    <TextControl label={ __( 'Texte du bouton', 'spa' ) } value={ buttonText } onChange={ ( value ) => setAttributes( { buttonText: value } ) } />
                    <TextControl label={ __( 'Lien du bouton', 'spa' ) } value={ buttonUrl } onChange={ ( value ) => setAttributes( { buttonUrl: value } ) } />
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                <section className="section" aria-labelledby="titre-soins-phares">
                    <div className="container">
                        <div className="text-center mb-5">
                            <span className="section-eyebrow">Nos incontournables</span>
                            <RichText
                                tagName="h2"
                                className="section-title"
                                id="titre-soins-phares"
                                value={ title }
                                onChange={ ( value ) => setAttributes( { title: value } ) }
                                placeholder={ __( 'Titre de la section', 'spa' ) }
                            />
                            <RichText
                                tagName="p"
                                className="section-lead mx-auto"
                                value={ intro }
                                onChange={ ( value ) => setAttributes( { intro: value } ) }
                                placeholder={ __( 'Introduction de la section', 'spa' ) }
                            />
                        </div>
                        <div className="row g-4">
                            { orderedSelectedPosts.map( ( post ) => (
                                <div key={ post.id } className="col-sm-6 col-lg-3">
                                    <article className="card card-lumeo h-100">
                                        <div className="card-body">
                                            <h3 className="h5">{ post.title?.rendered || post.title }</h3>
                                            <p className="soin-meta mb-2"><i className="bi bi-clock me-1" aria-hidden="true"></i>{ post.duration || '60 min' }</p>
                                            <p className="soin-prix mb-3">{ post.price || '95 €' }</p>
                                            <a className="btn btn-lumeo-outline btn-sm" href={ `reservation.html?soin=${ post.slug || post.id }` }>Réserver ce soin</a>
                                        </div>
                                    </article>
                                </div>
                            ) ) }
                        </div>
                        <div className="text-center mt-5">
                            <a className="btn btn-lumeo" href={ buttonUrl }>{ buttonText }</a>
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}
