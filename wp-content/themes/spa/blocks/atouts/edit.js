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
        icon: 'bi bi-award',
        title: 'Praticiens certifiés',
        text: 'Une équipe diplômée, formée aux techniques de massage du monde entier.',
    },
    {
        icon: 'bi bi-droplet-half',
        title: 'Produits naturels',
        text: 'Huiles et cosmétiques bio, sélectionnés auprès de producteurs locaux.',
    },
    {
        icon: 'bi bi-water',
        title: 'Espaces d\'exception',
        text: 'Piscine intérieure chauffée, hammam, sauna et salle de repos panoramique.',
    },
    {
        icon: 'bi bi-calendar-check',
        title: 'Réservation en ligne',
        text: 'Disponibilités en temps réel, confirmation immédiate par email.',
    },
];

const ICON_OPTIONS = [
    { label: 'Award', value: 'bi bi-award' },
    { label: 'Droplet', value: 'bi bi-droplet-half' },
    { label: 'Water', value: 'bi bi-water' },
    { label: 'Calendar', value: 'bi bi-calendar-check' },
    { label: 'Heart', value: 'bi bi-heart' },
    { label: 'Star', value: 'bi bi-star' },
    { label: 'Shield', value: 'bi bi-shield-check' },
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
                icon: 'bi bi-star',
                title: 'Nouvel atout',
                text: 'Description de l’atout.',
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
                <PanelBody title={ __( 'Atouts', 'spa' ) } initialOpen={ true }>
                    { previewItems.map( ( item, index ) => (
                        <div key={ `${ index }-${ item.title }` } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
                            <SelectControl
                                label={ __( `Icône ${ index + 1 }`, 'spa' ) }
                                value={ item.icon || 'bi bi-star' }
                                options={ ICON_OPTIONS }
                                onChange={ ( value ) => updateItem( index, 'icon', value ) }
                            />
                            <TextControl
                                label={ __( `Titre ${ index + 1 }`, 'spa' ) }
                                value={ item.title || '' }
                                onChange={ ( value ) => updateItem( index, 'title', value ) }
                            />
                            <TextControl
                                label={ __( `Texte ${ index + 1 }`, 'spa' ) }
                                value={ item.text || '' }
                                onChange={ ( value ) => updateItem( index, 'text', value ) }
                            />
                            <Button variant="link" isDestructive onClick={ () => removeItem( index ) }>
                                { __( 'Supprimer l’atout', 'spa' ) }
                            </Button>
                        </div>
                    ) ) }
                    <Button variant="secondary" onClick={ addItem }>
                        { __( 'Ajouter un atout', 'spa' ) }
                    </Button>
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                <section className="section section-alt" aria-labelledby="titre-atouts">
                    <div className="container">
                        <div className="text-center mb-5">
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
                                id="titre-atouts"
                                value={ title }
                                onChange={ ( value ) => setAttributes( { title: value } ) }
                                placeholder={ __( 'Titre de la section', 'spa' ) }
                            />
                        </div>
                        <div className="row g-4">
                            { previewItems.map( ( item, index ) => (
                                <div key={ `${ index }-${ item.title }` } className="col-sm-6 col-lg-3 text-center">
                                    <div className="icon-circle mb-3">
                                        <i className={ item.icon || 'bi bi-star' } aria-hidden="true"></i>
                                    </div>
                                    <RichText
                                        tagName="h3"
                                        className="h5"
                                        value={ item.title }
                                        onChange={ ( value ) => updateItem( index, 'title', value ) }
                                        placeholder={ __( 'Titre de l’atout', 'spa' ) }
                                    />
                                    <RichText
                                        tagName="p"
                                        className="soin-meta"
                                        value={ item.text }
                                        onChange={ ( value ) => updateItem( index, 'text', value ) }
                                        placeholder={ __( 'Description de l’atout', 'spa' ) }
                                    />
                                </div>
                            ) ) }
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}
