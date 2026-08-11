import { registerBlockType } from "@wordpress/blocks";

import heroMetadata from "../blocks/hero/block.json";
import heroEdit from "../blocks/hero/edit";
import heroSave from "../blocks/hero/save";

import atoutsMetadata from "../blocks/atouts/block.json";
import atoutsEdit from "../blocks/atouts/edit";
import atoutsSave from "../blocks/atouts/save";

import galleryMetadata from "../blocks/gallery/block.json";
import galleryEdit from "../blocks/gallery/edit";
import gallerySave from "../blocks/gallery/save";

import accesMetadata from "../blocks/acces/block.json";
import accesEdit from "../blocks/acces/edit";
import accesSave from "../blocks/acces/save";

import avisMetadata from "../blocks/avis/block.json";
import avisEdit from "../blocks/avis/edit";
import avisSave from "../blocks/avis/save";

import soinsPharesMetadata from "../blocks/lumeo-soins-phares/block.json";
import soinsPharesEdit from "../blocks/lumeo-soins-phares/edit";
import soinsPharesSave from "../blocks/lumeo-soins-phares/save";

import headerMetadata from "../blocks/header/block.json";
import headerEdit from "../blocks/header/edit";
import headerSave from "../blocks/header/save";

import philosophieMetadata from "../blocks/philosophie/block.json";
import philosophieEdit from "../blocks/philosophie/edit";
import philosophieSave from "../blocks/philosophie/save";

import installationsMetadata from "../blocks/installations/block.json";
import installationsEdit from "../blocks/installations/edit";
import installationsSave from "../blocks/installations/save";

import galleriepartielleMetadata from "../blocks/gallerie-partielle/block.json";
import galleriepartielleEdit from "../blocks/gallerie-partielle/edit";
import galleriepartielleSave from "../blocks/gallerie-partielle/save";

registerBlockType(heroMetadata.name, {
  ...heroMetadata,
  edit: heroEdit,
  save: heroSave,
});

registerBlockType(atoutsMetadata.name, {
  ...atoutsMetadata,
  edit: atoutsEdit,
  save: atoutsSave,
});

registerBlockType(galleryMetadata.name, {
  ...galleryMetadata,
  edit: galleryEdit,
  save: gallerySave,
});

registerBlockType(accesMetadata.name, {
  ...accesMetadata,
  edit: accesEdit,
  save: accesSave,
});

registerBlockType(avisMetadata.name, {
  ...avisMetadata,
  edit: avisEdit,
  save: avisSave,
});

registerBlockType(soinsPharesMetadata.name, {
  ...soinsPharesMetadata,
  edit: soinsPharesEdit,
  save: soinsPharesSave,
});

registerBlockType(headerMetadata.name, {
  ...headerMetadata,
  edit: headerEdit,
  save: headerSave,
});

registerBlockType(philosophieMetadata.name, {
  ...philosophieMetadata,
  edit: philosophieEdit,
  save: philosophieSave,
});

registerBlockType(installationsMetadata.name, {
  ...installationsMetadata,
  edit: installationsEdit,
  save: installationsSave,
});

registerBlockType(galleriepartielleMetadata.name, {
  ...galleriepartielleMetadata,
  edit: galleriepartielleEdit,
  save: galleriepartielleSave,
});