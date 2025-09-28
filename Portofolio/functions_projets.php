<?php
/**
 * Functions related to the 'projets' custom post type
 */

// Register Custom Post Type "Projets"
function cpt_projets_register() {
    $labels = array(
        'name' => 'Projets',
        'singular_name' => 'Projet',
        'add_new' => 'Ajouter un projet',
        'add_new_item' => 'Ajouter un nouveau projet',
        'edit_item' => 'Modifier le projet',
        'new_item' => 'Nouveau projet',
        'all_items' => 'Tous les projets',
        'view_item' => 'Voir le projet',
        'search_items' => 'Rechercher un projet',
        'not_found' => 'Aucun projet trouvé',
        'not_found_in_trash' => 'Aucun projet trouvé dans la corbeille',
        'menu_name' => 'Projets'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'projets'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_position' => 5,
        'show_in_rest' => false, // Pour Gutenberg
    );

    register_post_type('projets', $args);
}
add_action('init', 'cpt_projets_register');

// Redirect after saving a project (corrected hook)
function redirect_after_projet_save($post_ID, $post, $update) {
    // On ne fait rien si c'est une sauvegarde automatique
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // On ne fait rien si c'est une révision
    if (wp_is_post_revision($post_ID)) return;

    // Vérifie que c'est bien le type de post "projets" (corrected post type name)
    if ($post->post_type != 'projets') return;

    // Only redirect if we're in the admin area and not doing AJAX
    if (!is_admin() || (defined('DOING_AJAX') && DOING_AJAX)) return;

    // Récupère l'URL de la page Mes Projets via son ID
    $page_id = 116; // remplace par l'ID réel de ta page Mes Projets
    $redirect_url = get_permalink($page_id);

    // Store the redirect URL in a transient to be used after the redirect
    if ($redirect_url) {
        set_transient('projet_redirect_' . get_current_user_id(), $redirect_url, 30);
    }
}
add_action('save_post', 'redirect_after_projet_save', 10, 3);

// Handle the redirect after save
function handle_projet_redirect() {
    $user_id = get_current_user_id();
    $redirect_url = get_transient('projet_redirect_' . $user_id);
    
    if ($redirect_url) {
        delete_transient('projet_redirect_' . $user_id);
        wp_safe_redirect($redirect_url);
        exit;
    }
}
add_action('admin_init', 'handle_projet_redirect');

// Add ACF fields programmatically (optional - you can also use the ACF interface)
function add_projets_acf_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_projets',
            'title' => 'Projets',
            'fields' => array(
                array(
                    'key' => 'field_numero',
                    'label' => 'Numéro',
                    'name' => 'numero',
                    'type' => 'number',
                    'instructions' => 'Numéro du projet',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_resume',
                    'label' => 'Résumé',
                    'name' => 'resume',
                    'type' => 'textarea',
                    'instructions' => 'Résumé du projet',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_duree',
                    'label' => 'Durée',
                    'name' => 'duree',
                    'type' => 'text',
                    'instructions' => 'Durée du projet',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_scenario',
                    'label' => 'Scénario',
                    'name' => 'scenario',
                    'type' => 'textarea',
                    'instructions' => 'Scénario du projet',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_objectifs',
                    'label' => 'Objectifs',
                    'name' => 'objectifs',
                    'type' => 'textarea',
                    'instructions' => 'Objectifs du projet (un par ligne)',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_competences',
                    'label' => 'Compétences acquises',
                    'name' => 'competences',
                    'type' => 'textarea',
                    'instructions' => 'Compétences acquises (une par ligne)',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_technologies',
                    'label' => 'Technologies utilisées',
                    'name' => 'technologies',
                    'type' => 'textarea',
                    'instructions' => 'Technologies utilisées (une par ligne)',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_methodes',
                    'label' => 'Méthodes utilisées',
                    'name' => 'methodes',
                    'type' => 'textarea',
                    'instructions' => 'Méthodes utilisées (une par ligne)',
                    'required' => 0,
                ),
                array(
                    'key' => 'field_lien_github',
                    'label' => 'Lien GitHub',
                    'name' => 'lien_github',
                    'type' => 'url',
                    'instructions' => 'URL du projet sur GitHub',
                    'required' => 0,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'projets',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
        ));
    }
}
add_action('acf/init', 'add_projets_acf_fields');
?>

