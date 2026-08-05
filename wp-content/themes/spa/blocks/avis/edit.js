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

const DEFAULT_ITEMS = [
    {
        rating: 5,
        quote: 'Le rituel Évasion Polynésienne est une pure merveille. Deux heures hors du temps, dans un cadre magnifique.',
        author: 'Claire M.',
        meta: 'séjour en mai',
    },
    {
        rating: 5,
        quote: 'Réservation en ligne très simple, accueil chaleureux, massage deep tissue exceptionnel. On reviendra !',
        author: 'Julien R.',
        meta: 'séjour en juin',
    },
    {
        rating: 4,
        quote: "L'accès piscine + hammam en demi-journée est le complément parfait d'un séjour au resort. Cadre superbe.",
        author: 'Aina R.',
        meta: 'séjour en avril',
    },
];

const STAR_OPTIONS = [
    { label: '1 étoile', value: '1' },
    { label: '2 étoiles', value: '2' },
    { label: '3 étoiles', value: '3' },
    { label: '4 étoiles', value: '4' },
    { label: '5 étoiles', value: '5' },
];

export default function Edit( { attributes, setAttributes } ) {
    const blockProps = useBlockProps();
    const { eyebrow, title, items = [] } = attributes;
    const previewItems = items.length ? items : DEFAULT_ITEMS;

    const updateItem = ( index, field, value ) => {
        const nextItems = [ ...previewItems ];
        nextItems[ index ] = {
            ...nextItems[ index ],
            [ field ]: value,
        };

        setAttributes( { items: nextItems } );
    };

    const addItem = () => {
        const nextItems = [
            ...previewItems,
            {
                rating: 5,
                quote: 'Nouveau témoignage…',
                author: 'Nom client',
                meta: 'séjour',
            },
        ];

        setAttributes( { items: nextItems } );
    };

    const removeItem = ( index ) => {
        const nextItems = previewItems.filter( ( _, itemIndex ) => itemIndex !== index );
        setAttributes( { items: nextItems } );
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Contenu de la section', 'spa' ) } initialOpen={ true }>
                    <TextControl label={ __( 'Étiquette', 'spa' ) } value={ eyebrow } onChange={ ( value ) => setAttributes( { eyebrow: value } ) } />
                    <TextControl label={ __( 'Titre', 'spa' ) } value={ title } onChange={ ( value ) => setAttributes( { title: value } ) } />
                </PanelBody>
                <PanelBody title={ __( 'Témoignages', 'spa' ) } initialOpen={ true }>
                    { previewItems.map( ( item, index ) => (
                        <div key={ `${ index }-${ item.author }` } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
                            <SelectControl
                                label={ __( `Nombre d’étoiles ${ index + 1 }`, 'spa' ) }
                                value={ String( item.rating || 5 ) }
                                options={ STAR_OPTIONS }
                                onChange={ ( value ) => updateItem( index, 'rating', Number( value ) ) }
                            />
                            <TextControl
                                label={ __( `Témoignage ${ index + 1 }`, 'spa' ) }
                                value={ item.quote || '' }
                                onChange={ ( value ) => updateItem( index, 'quote', value ) }
                            />
                            <TextControl
                                label={ __( `Nom ${ index + 1 }`, 'spa' ) }
                                value={ item.author || '' }
                                onChange={ ( value ) => updateItem( index, 'author', value ) }
                            />
                            <TextControl
                                label={ __( `Détail ${ index + 1 }`, 'spa' ) }
                                value={ item.meta || '' }
                                onChange={ ( value ) => updateItem( index, 'meta', value ) }
                            />
                            <Button variant="link" isDestructive onClick={ () => removeItem( index ) }>
                                { __( 'Supprimer le témoignage', 'spa' ) }
                            </Button>
                        </div>
                    ) ) }
                    <Button variant="secondary" onClick={ addItem }>
                        { __( 'Ajouter un témoignage', 'spa' ) }
                    </Button>
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                <section className="section section-alt" aria-labelledby="titre-avis">
                    <div className="container">
                        <div className="text-center mb-4">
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
                                id="titre-avis"
                                value={ title }
                                onChange={ ( value ) => setAttributes( { title: value } ) }
                                placeholder={ __( 'Titre de la section', 'spa' ) }
                            />
                        </div>
                        <div id="carousel-avis" className="carousel slide avis-carousel" data-bs-ride="carousel" data-bs-interval="7000">
                            <div className="carousel-inner">
                                { previewItems.map( ( item, index ) => (
                                    <div key={ `${ index }-${ item.author }` } className={ `carousel-item ${ index === 0 ? 'active' : '' }` }>
                                        <div className="avis-card text-center">
                                            <p className="stars mb-2" aria-label={ `Note : ${ item.rating } étoiles sur 5` }>
                                                { Array.from( { length: 5 } ).map( ( _, starIndex ) => (
                                                    <i
                                                        key={ `${ item.author }-${ starIndex }` }
                                                        className={ `bi ${ starIndex < item.rating ? 'bi-star-fill' : 'bi-star' }` }
                                                        aria-hidden="true"
                                                    />
                                                ) ) }
                                            </p>
                                            <RichText
                                                tagName="blockquote"
                                                className="mb-2"
                                                value={ item.quote }
                                                onChange={ ( value ) => updateItem( index, 'quote', value ) }
                                                placeholder={ __( 'Témoignage', 'spa' ) }
                                            />
                                            <footer className="soin-meta">
                                                <RichText
                                                    tagName="span"
                                                    value={ item.author }
                                                    onChange={ ( value ) => updateItem( index, 'author', value ) }
                                                    placeholder={ __( 'Nom du client', 'spa' ) }
                                                />
                                                {' — '}
                                                <RichText
                                                    tagName="span"
                                                    value={ item.meta }
                                                    onChange={ ( value ) => updateItem( index, 'meta', value ) }
                                                    placeholder={ __( 'Détail du séjour', 'spa' ) }
                                                />
                                            </footer>
                                        </div>
                                    </div>
                                ) ) }
                            </div>
                            <button className="carousel-control-prev" type="button" data-bs-target="#carousel-avis" data-bs-slide="prev">
                                <span className="carousel-control-prev-icon" aria-hidden="true" style={ { filter: 'invert(0.6) sepia(1) saturate(4) hue-rotate(290deg)' } }></span>
                                <span className="visually-hidden">Avis précédent</span>
                            </button>
                            <button className="carousel-control-next" type="button" data-bs-target="#carousel-avis" data-bs-slide="next">
                                <span className="carousel-control-next-icon" aria-hidden="true" style={ { filter: 'invert(0.6) sepia(1) saturate(4) hue-rotate(290deg)' } }></span>
                                <span className="visually-hidden">Avis suivant</span>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}
