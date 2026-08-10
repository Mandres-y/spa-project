import { __ } from "@wordpress/i18n";

import {
  InspectorControls,
  RichText,
  useBlockProps,
} from "@wordpress/block-editor";

import {
  Button,
  PanelBody,
  PanelRow,
  SelectControl,
  TextControl,
  Notice,
} from "@wordpress/components";

import { useSelect } from "@wordpress/data";

const MAX_IMAGES = 4;

export default function Edit({ attributes, setAttributes }) {
  const { eyebrow, title, buttonText, buttonUrl, selectedImages } = attributes;

  const blockProps = useBlockProps({
    className: "section",
  });

  /* ---------- Récupération des posts du CPT "gallery" ---------- */
  const galleryPosts = useSelect((select) => {
    const posts = select("core").getEntityRecords("postType", "gallery", {
      per_page: -1,
      _embed: true,
    });
    return posts || [];
  }, []);

  const getPostById = (id) => galleryPosts.find((p) => p.id === id);

  const getThumbnail = (post) =>
    post?._embedded?.["wp:featuredmedia"]?.[0]?.source_url || "";

  /* ---------- Helpers repeater ordonné ---------- */

  const availablePosts = galleryPosts.filter(
    (post) => !selectedImages.includes(post.id),
  );

  const addImage = (id) => {
    if (!id) return;
    const numericId = parseInt(id, 10);
    if (selectedImages.length >= MAX_IMAGES) return;
    if (selectedImages.includes(numericId)) return;
    setAttributes({ selectedImages: [...selectedImages, numericId] });
  };

  const removeImage = (id) => {
    setAttributes({
      selectedImages: selectedImages.filter((imgId) => imgId !== id),
    });
  };

  const moveImage = (index, direction) => {
    const newIndex = index + direction;
    if (newIndex < 0 || newIndex >= selectedImages.length) return;

    const newImages = [...selectedImages];
    [newImages[index], newImages[newIndex]] = [
      newImages[newIndex],
      newImages[index],
    ];
    setAttributes({ selectedImages: newImages });
  };

  return (
    <>
      {/* ========================= INSPECTOR ========================= */}
      <InspectorControls>
        <PanelBody title={__("Images de la galerie", "spa")} initialOpen={true}>
          {selectedImages.length >= MAX_IMAGES && (
            <Notice status="info" isDismissible={false}>
              {__("Maximum de 4 images atteint.", "spa")}
            </Notice>
          )}

          {galleryPosts.length === 0 && (
            <Notice status="warning" isDismissible={false}>
              {__("Aucune image trouvée dans la galerie (CPT).", "spa")}
            </Notice>
          )}

          {selectedImages.length < MAX_IMAGES && availablePosts.length > 0 && (
            <SelectControl
              label={__("Ajouter une image", "spa")}
              value=""
              options={[
                { label: __("— Choisir —", "spa"), value: "" },
                ...availablePosts.map((post) => ({
                  label: post.title.rendered || __("(sans titre)", "spa"),
                  value: post.id,
                })),
              ]}
              onChange={addImage}
            />
          )}

          {/* Liste ordonnée des images sélectionnées */}
          {selectedImages.map((id, index) => {
            const post = getPostById(id);
            const thumbUrl = getThumbnail(post);

            return (
              <div className="ambiance-repeater-item" key={id}>
                <PanelRow>
                  <div className="ambiance-repeater-preview">
                    {thumbUrl && <img src={thumbUrl} alt="" />}
                    <span className="ambiance-repeater-title">
                      {post?.title?.rendered || __("Image introuvable", "spa")}
                    </span>
                  </div>
                </PanelRow>

                <div className="repeater-item-actions">
                  <Button
                    icon="arrow-up-alt2"
                    label={__("Monter", "spa")}
                    onClick={() => moveImage(index, -1)}
                    disabled={index === 0}
                  />
                  <Button
                    icon="arrow-down-alt2"
                    label={__("Descendre", "spa")}
                    onClick={() => moveImage(index, 1)}
                    disabled={index === selectedImages.length - 1}
                  />
                  <Button
                    icon="trash"
                    label={__("Retirer", "spa")}
                    isDestructive
                    onClick={() => removeImage(id)}
                  />
                </div>
              </div>
            );
          })}
        </PanelBody>

        <PanelBody title={__("Bouton", "spa")} initialOpen={false}>
          <TextControl
            label={__("URL du bouton", "spa")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            placeholder="galerie.html"
          />
        </PanelBody>
      </InspectorControls>

      {/* ========================= CANVA ========================= */}
      <section {...blockProps} aria-labelledby="titre-ambiance">
        <div className="container">
          <div className="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
              <RichText
                tagName="span"
                className="section-eyebrow"
                value={eyebrow}
                onChange={(value) => setAttributes({ eyebrow: value })}
                placeholder={__("Eyebrow", "spa")}
              />

              <RichText
                tagName="h2"
                id="titre-ambiance"
                className="section-title mb-0"
                value={title}
                onChange={(value) => setAttributes({ title: value })}
                placeholder={__("Titre", "spa")}
              />
            </div>

            <RichText
              tagName="span"
              className="btn btn-lumeo-outline"
              value={buttonText}
              onChange={(value) => setAttributes({ buttonText: value })}
              placeholder={__("Texte du bouton", "spa")}
            />
          </div>

          <div className="row g-3">
            {selectedImages.length === 0 && (
              <p className="ambiance-empty-notice">
                {__(
                  "Aucune image sélectionnée — choisis jusqu'à 4 images dans l'inspecteur.",
                  "spa",
                )}
              </p>
            )}

            {selectedImages.map((id) => {
              const post = getPostById(id);
              const thumbUrl = getThumbnail(post);

              return (
                <div className="col-6 col-md-3" key={id}>
                  <div className="galerie-item">
                    {thumbUrl ? (
                      <img src={thumbUrl} alt={post?.title?.rendered || ""} />
                    ) : (
                      <div className="ambiance-missing-thumb">
                        {__("Image manquante", "spa")}
                      </div>
                    )}
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      </section>
    </>
  );
}
