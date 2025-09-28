<?php get_header(); ?>
<!-- page d'accueil -->

<!-- Bannière AVANT le main-content pour qu'elle sorte du conteneur -->
<section class="hero-banner" >
    <div class="hero-content">
       <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/header_banner.png" alt="Bilel" class="hero-logo">
    </div>
</section>

<main class="main-content">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <?php include get_template_directory() . '/templates-parts/technologies-section.php'; ?>
    </div>
    
    <div class="cta-container">
        <button class="cta-button" data-modal="contact" type="button">
            Contactez Moi
        </button>
    </div>
</main>
</main>



<?php get_footer(); ?>