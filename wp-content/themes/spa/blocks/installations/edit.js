import { __ } from "@wordpress/i18n";
import {
  InspectorControls,
  RichText,
  MediaUpload,
  MediaUploadCheck,
  useBlockProps,
} from "@wordpress/block-editor";

import {
  Button,
  PanelBody,
  PanelRow,
  TextControl,
  TextareaControl,
  Icon,
} from "@wordpress/components";

const defaultCard = {
  imageUrl: "/wp-content/themes/spa/assets/img/piscine.svg",
  imageAlt: "",
  title: __("Nouvelle installation", "spa"),
  description: "",
};

export default function Edit({ attributes, setAttributes }) {
  const { eyebrow, title, lead, cards } = attributes;

  const blockProps = useBlockProps({
    className: "section section-alt",
  });

  /* ---------- Helpers repeater ---------- */

  const updateCard = (index, field, value) => {
    const newCards = [...cards];
    newCards[index] = { ...newCards[index], [field]: value };
    setAttributes({ cards: newCards });
  };

  const addCard = () => {
    setAttributes({ cards: [...cards, { ...defaultCard }] });
  };

  const removeCard = (index) => {
    const newCards = cards.filter((_, i) => i !== index);
    setAttributes({ cards: newCards });
  };

  const moveCard = (index, direction) => {
    const newIndex = index + direction;
    if (newIndex < 0 || newIndex >= cards.length) return;

    const newCards = [...cards];
    [newCards[index], newCards[newIndex]] = [
      newCards[newIndex],
      newCards[index],
    ];
    setAttributes({ cards: newCards });
  };

  return (
    <>
      {/* ========================= INSPECTOR ========================= */}
      <InspectorControls>
        <PanelBody
          title={__("Cartes / Installations", "spa")}
          initialOpen={true}
        >
          {cards.map((card, index) => (
            <div className="installations-repeater-item" key={index}>
              <PanelRow>
                <strong>
                  {__("Carte", "spa")} {index + 1}
                </strong>
              </PanelRow>

              {/* IMAGE */}
              <MediaUploadCheck>
                <MediaUpload
                  onSelect={(media) => {
                    const newCards = [...cards];
                    newCards[index] = {
                      ...newCards[index],
                      imageUrl: media.url,
                      imageAlt: media.alt || media.title || "",
                    };
                    setAttributes({ cards: newCards });
                  }}
                  allowedTypes={["image"]}
                  value={card.imageUrl}
                  render={({ open }) => (
                    <div className="repeater-image-preview" onClick={open}>
                      <img src={card.imageUrl} alt={card.imageAlt} />
                      <span className="repeater-image-edit-label">
                        {__("Changer l'image", "spa")}
                      </span>
                    </div>
                  )}
                />
              </MediaUploadCheck>

              <TextControl
                label={__("Texte alternatif", "spa")}
                value={card.imageAlt}
                onChange={(value) => updateCard(index, "imageAlt", value)}
              />

              <TextControl
                label={__("Titre", "spa")}
                value={card.title}
                onChange={(value) => updateCard(index, "title", value)}
              />

              <TextareaControl
                label={__("Description", "spa")}
                value={card.description}
                onChange={(value) => updateCard(index, "description", value)}
              />

              {/* ACTIONS */}
              <div className="repeater-item-actions">
                <Button
                  icon="arrow-up-alt2"
                  label={__("Monter", "spa")}
                  onClick={() => moveCard(index, -1)}
                  disabled={index === 0}
                />
                <Button
                  icon="arrow-down-alt2"
                  label={__("Descendre", "spa")}
                  onClick={() => moveCard(index, 1)}
                  disabled={index === cards.length - 1}
                />
                <Button
                  icon="trash"
                  label={__("Supprimer", "spa")}
                  isDestructive
                  onClick={() => removeCard(index)}
                />
              </div>
            </div>
          ))}

          <Button
            variant="primary"
            onClick={addCard}
            className="add-card-button"
          >
            {__("+ Ajouter une carte", "spa")}
          </Button>
        </PanelBody>
      </InspectorControls>

      {/* ========================= CANVA ========================= */}
      <section {...blockProps} aria-labelledby="titre-installations">
        <div className="container">
          <div className="text-center mb-5">
            <RichText
              tagName="span"
              className="section-eyebrow"
              value={eyebrow}
              onChange={(value) => setAttributes({ eyebrow: value })}
              placeholder={__("Eyebrow", "spa")}
            />

            <RichText
              tagName="h2"
              id="titre-installations"
              className="section-title"
              value={title}
              onChange={(value) => setAttributes({ title: value })}
              placeholder={__("Titre", "spa")}
            />

            <RichText
              tagName="p"
              className="section-lead mx-auto"
              value={lead}
              onChange={(value) => setAttributes({ lead: value })}
              placeholder={__("Texte d'introduction", "spa")}
            />
          </div>

          <div className="row g-4">
            {cards.map((card, index) => (
              <div className="col-md-6 col-lg-3" key={index}>
                <article className="card card-lumeo h-100">
                  <img
                    className="card-img-top"
                    src={card.imageUrl}
                    alt={card.imageAlt}
                  />
                  <div className="card-body">
                    <h3 className="h5">{card.title}</h3>
                    <p className="soin-meta mb-0">{card.description}</p>
                  </div>
                </article>
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
