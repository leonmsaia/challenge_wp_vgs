<?php
/**
 * Register Custom Post Types
 *
 * @package vgs_challenge
 * 
 * @author Leon M. Saia
 * @author URI https://leonmsaia.com/
 * @email leonmsaia@gmail.com
 * @phone +54 9 11 2374 7372
 */

/**
 * Register Productos Custom Post Type
 *
 * Registers the 'vgs_product' custom post type for managing Panel Sandwich products.
 * This CPT supports title, editor, thumbnail, and excerpt fields.
 *
 * @author Leon M. Saia
 * @since 1.0.0
 */
function vgs_register_product_post_type() {
	$labels = array(
		'name'                  => _x( 'Productos', 'Post Type General Name', 'vgs_challenge' ),
		'singular_name'         => _x( 'Producto', 'Post Type Singular Name', 'vgs_challenge' ),
		'menu_name'             => __( 'Productos', 'vgs_challenge' ),
		'name_admin_bar'        => __( 'Producto', 'vgs_challenge' ),
		'archives'              => __( 'Archivo de Productos', 'vgs_challenge' ),
		'attributes'            => __( 'Atributos del Producto', 'vgs_challenge' ),
		'parent_item_colon'     => __( 'Producto padre:', 'vgs_challenge' ),
		'all_items'             => __( 'Todos los Productos', 'vgs_challenge' ),
		'add_new_item'          => __( 'Agregar Nuevo Producto', 'vgs_challenge' ),
		'add_new'               => __( 'Agregar Nuevo', 'vgs_challenge' ),
		'new_item'              => __( 'Nuevo Producto', 'vgs_challenge' ),
		'edit_item'             => __( 'Editar Producto', 'vgs_challenge' ),
		'update_item'           => __( 'Actualizar Producto', 'vgs_challenge' ),
		'view_item'             => __( 'Ver Producto', 'vgs_challenge' ),
		'view_items'            => __( 'Ver Productos', 'vgs_challenge' ),
		'search_items'          => __( 'Buscar Producto', 'vgs_challenge' ),
		'not_found'             => __( 'No encontrado', 'vgs_challenge' ),
		'not_found_in_trash'    => __( 'No encontrado en papelera', 'vgs_challenge' ),
		'featured_image'        => __( 'Imagen Destacada', 'vgs_challenge' ),
		'set_featured_image'     => __( 'Establecer imagen destacada', 'vgs_challenge' ),
		'remove_featured_image' => __( 'Remover imagen destacada', 'vgs_challenge' ),
		'use_featured_image'    => __( 'Usar como imagen destacada', 'vgs_challenge' ),
		'insert_into_item'      => __( 'Insertar en producto', 'vgs_challenge' ),
		'uploaded_to_this_item' => __( 'Subido a este producto', 'vgs_challenge' ),
		'items_list'            => __( 'Lista de productos', 'vgs_challenge' ),
		'items_list_navigation' => __( 'Navegación de lista de productos', 'vgs_challenge' ),
		'filter_items_list'     => __( 'Filtrar lista de productos', 'vgs_challenge' ),
	);

	$args = array(
		'label'                 => __( 'Producto', 'vgs_challenge' ),
		'description'           => __( 'Productos de Panel Sandwich', 'vgs_challenge' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 20,
		'menu_icon'             => 'dashicons-products',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rewrite'               => array(
			'slug'       => 'productos',
			'with_front' => false,
		),
	);

	register_post_type( 'vgs_product', $args );
}
add_action( 'init', 'vgs_register_product_post_type', 0 );

