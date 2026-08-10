<?php
function spa_register_blocks()
{
    register_block_type(get_template_directory() . '/blocks/hero');
    register_block_type(get_template_directory() . '/blocks/atouts');
    register_block_type(get_template_directory() . '/blocks/gallery');
    register_block_type(get_template_directory() . '/blocks/acces');
    register_block_type(get_template_directory() . '/blocks/avis');
    register_block_type(get_template_directory() . '/blocks/lumeo-soins-phares');
    register_block_type(get_template_directory() . '/blocks/header');
    register_block_type(get_template_directory() . '/blocks/philosophie');
    register_block_type(get_template_directory() . '/blocks/installations');
    register_block_type(get_template_directory() . '/blocks/gallerie-partielle');
}
add_action('init', 'spa_register_blocks');