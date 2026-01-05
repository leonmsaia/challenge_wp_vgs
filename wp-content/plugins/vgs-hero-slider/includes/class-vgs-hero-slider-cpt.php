<?php
if (!defined('ABSPATH')) exit;

class VGS_Hero_Slider_CPT
{
    public const POST_TYPE = 'vgs_hero_slide';

    public static function init(): void
    {
        add_action('init', [__CLASS__, 'register']);
    }

    public static function register(): void
    {
        $labels = [
            'name'          => 'Hero Slides',
            'singular_name' => 'Hero Slide',
            'menu_name'     => 'Hero Slider',
            'add_new_item'  => 'Add New Slide',
            'edit_item'     => 'Edit Slide',
        ];

        register_post_type(self::POST_TYPE, [
            'labels'        => $labels,
            'public'        => false,
            'show_ui'       => true,
            'show_in_menu'  => true,
            'menu_icon'     => 'dashicons-images-alt2',
            'supports'      => ['title', 'thumbnail'],
            'show_in_rest'  => true,
            'capability_type' => 'post',
        ]);
    }
}
