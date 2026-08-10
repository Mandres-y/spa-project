import { __ } from "@wordpress/i18n";
import {
  InspectorControls,
  RichText,
  useBlockProps,
} from "@wordpress/block-editor";
export default function Edit({attributes, setAttributes}) {
  const blockprops = useBlockProps();
  const { eyebrow, title, lead } = attributes;
  return (
    <header
      {...blockprops}
      className={`${blockprops.className} page-hero`}
      aria-label="Titre de page"
    >
      <div className="container">
        <RichText
          tagName="span"
          className="section-eyebrow"
          value={eyebrow}
          onChange={(value) => setAttributes({ eyebrow: value })}
        />
        <RichText
          tagName="h1"
          className="section-title"
          value={title}
          onChange={(value) => setAttributes({ title: value })}
        />
        <RichText
          tagName="p"
          className="section-lead"
          value={lead}
          onChange={(value) => setAttributes({ lead: value })}
        />
      </div>
    </header>
  );
}
