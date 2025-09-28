<?php
// ==============================
// ENQUEUE STYLES & SCRIPTS
// ==============================
function nathalie_enqueue_scripts() {
    wp_enqueue_style('nathalie-style', get_stylesheet_uri());

    // Google Fonts
    wp_enqueue_style('nathalie-google-fonts', 'https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap');

    wp_enqueue_script('jquery');

    // JS principal
    wp_enqueue_script(
        'nathalie-scripts',
        get_template_directory_uri() . '/js/scripts.js',
        ['jquery'],
        '1.0.1',
        true
    );

    // Localiser le script pour AJAX
    wp_localize_script('nathalie-scripts', 'wp_ajax_object', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('load_more_nonce')
    ]);

  

    // Swiper CSS et JS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11.0.0', true);
    
    // JS Technologies Swiper
    wp_enqueue_script(
        'technologies-swiper',
        get_template_directory_uri() . '/js/technologies-swiper.js',
        ['swiper-js'],
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'nathalie_enqueue_scripts');


// ==============================
// MENUS
// ==============================
function nathalie_register_menus() {
    register_nav_menus([
        'header' => 'Menu principal (Header)',
        'footer' => 'Menu pied de page (Footer)',
    ]);
}
add_action('after_setup_theme', 'nathalie_register_menus');

// Ajouter data-modal à l’item Contact
function nathalie_add_data_modal_to_menu($atts, $item, $args) {
    if ($args->theme_location === 'header' && strtolower($item->title) === 'contact') {
        $atts['data-modal'] = 'contact';
        $atts['href'] = '#';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'nathalie_add_data_modal_to_menu', 10, 3);



// === Custom Post Type : Projets ===
function create_projets_cpt() {
    $labels = array(
        'name' => 'Projets',
        'singular_name' => 'Projet',
        'menu_name' => 'Mes Projets',
        'all_items' => 'Tous les projets',
        'add_new_item' => 'Ajouter un projet',
        'edit_item' => 'Modifier le projet',
        'new_item' => 'Nouveau projet',
        'view_item' => 'Voir le projet',
        'search_items' => 'Rechercher un projet',
        'not_found' => 'Aucun projet trouvé',
    );

    $args = array(
        'label' => 'Projets',
        'labels' => $labels,
        'public' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor'), // pas d'image si tu veux pas d'image
        'has_archive' => true,
        'rewrite' => array('slug' => 'projets'),
        'show_in_rest' => true,
    );

    register_post_type('projets', $args);
}
add_action('init', 'create_projets_cpt');


