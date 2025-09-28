<?php get_header(); ?>

<main class="main-content">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article class="page-content-wrapper">
                <h1><?php the_title(); ?></h1>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="page-featured-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="page-content">
                    <?php 
                    // Incluez le template des projets depuis le sous-dossier templates-parts
                    include get_template_directory() . '/templates-parts/template_projets_wordpress.php';
                    // Appelez la fonction pour afficher tous les projets
                    afficher_tous_les_projets();
                    ?>
                    <?php // the_content(); // Commentez ou supprimez cette ligne si vous ne voulez pas le contenu de l'éditeur WordPress ici ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
