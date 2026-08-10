import { __ } from "@wordpress/i18n";

import {
  InspectorControls,
  RichText,
  MediaUpload,
  MediaUploadCheck,
  useBlockProps,
} from "@wordpress/block-editor";

import { Button, PanelBody, TextControl } from "@wordpress/components";

export default function Edit({ attributes, setAttributes }) {
  const {
    imageUrl,
    imageAlt,
    eyebrow,
    title,
    paragraph1,
    paragraph2,
    paragraph3,
    buttonText,
    buttonUrl,
  } = attributes;

  const blockProps = useBlockProps({
    className: "section",
  });

  const defaultImageUrl = "/wp-content/themes/spa/assets/img/spa-vue.svg";

  const displayedImage = imageUrl || defaultImageUrl;

  return (
    <>
      {/* =========================
                INSPECTOR
            ========================== */}
      <InspectorControls>
        <PanelBody title={__("Bouton", "spa")} initialOpen={true}>
          <TextControl
            label={__("Texte du bouton", "spa")}
            value={buttonText}
            onChange={(value) =>
              setAttributes({
                buttonText: value,
              })
            }
          />

          <TextControl
            label={__("URL du bouton", "spa")}
            value={buttonUrl}
            onChange={(value) =>
              setAttributes({
                buttonUrl: value,
              })
            }
            placeholder="https://..."
          />
        </PanelBody>
      </InspectorControls>

      {/* canva */}
      <section {...blockProps} aria-labelledby="titre-philosophie">
        <div className="container">
          <div className="row g-5 align-items-center">
            {/* IMAGE */}
            <div className="col-lg-6">
              <MediaUploadCheck>
                <MediaUpload
                  onSelect={(media) =>
                    setAttributes({
                      imageUrl: media.url,
                      imageAlt: media.alt || media.title || "",
                    })
                  }
                  allowedTypes={["image"]}
                  render={({ open }) => (
                    <img
                      src={displayedImage}
                      alt={imageAlt}
                      className="img-fluid rounded-4 shadow"
                      onClick={open}
                      style={{
                        cursor: "pointer",
                        display: "block",
                      }}
                    />
                  )}
                />
              </MediaUploadCheck>
            </div>

            {/* CONTENU */}
            <div className="col-lg-6">
              {/* EYEBROW */}
              <RichText
                tagName="span"
                className="section-eyebrow"
                value={eyebrow}
                onChange={(value) =>
                  setAttributes({
                    eyebrow: value,
                  })
                }
                placeholder={__("Eyebrow", "spa")}
              />

              {/* TITRE */}
              <RichText
                tagName="h2"
                id="titre-philosophie"
                className="section-title"
                value={title}
                onChange={(value) =>
                  setAttributes({
                    title: value,
                  })
                }
                placeholder={__("Titre", "spa")}
              />

              {/* PARAGRAPHE 1 */}
              <RichText
                tagName="p"
                value={paragraph1}
                onChange={(value) =>
                  setAttributes({
                    paragraph1: value,
                  })
                }
                placeholder={__("Premier paragraphe", "spa")}
              />

              {/* PARAGRAPHE 2 */}
              <RichText
                tagName="p"
                value={paragraph2}
                onChange={(value) =>
                  setAttributes({
                    paragraph2: value,
                  })
                }
                placeholder={__("Deuxième paragraphe", "spa")}
              />

              {/* PARAGRAPHE 3 */}
              <RichText
                tagName="p"
                className="mb-4"
                value={paragraph3}
                onChange={(value) =>
                  setAttributes({
                    paragraph3: value,
                  })
                }
                placeholder={__("Troisième paragraphe", "spa")}
              />

              {/* BOUTON */}
              <RichText
                tagName="a"
                className="btn btn-lumeo"
                value={buttonText}
                onChange={(value) =>
                  setAttributes({
                    buttonText: value,
                  })
                }
                placeholder={__("Texte du bouton", "spa")}
                href={buttonUrl}
                onClick={(event) => {
                  event.preventDefault();
                }}
              />
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
