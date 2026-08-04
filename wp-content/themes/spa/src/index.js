import { registerBlockType } from '@wordpress/blocks';

import heroMetadata from '../blocks/hero/block.json';
import heroEdit from '../blocks/hero/edit';
import heroSave from '../blocks/hero/save';

import soinsPharesMetadata from '../blocks/lumeo-soins-phares/block.json';
import soinsPharesEdit from '../blocks/lumeo-soins-phares/edit';
import soinsPharesSave from '../blocks/lumeo-soins-phares/save';

registerBlockType( heroMetadata.name, {
    ...heroMetadata,
    edit: heroEdit,
    save: heroSave,
} );

registerBlockType( soinsPharesMetadata.name, {
    ...soinsPharesMetadata,
    edit: soinsPharesEdit,
    save: soinsPharesSave,
} );
