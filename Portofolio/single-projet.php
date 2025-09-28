<?php get_header(); ?>

<main id="site-content" role="main" class="single-projet">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article>
            <h1><?php the_title(); ?></h1>

            <?php if (has_post_thumbnail()) : ?>
                <div class="projet-thumb-large">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="projet-content">
                <?php the_content(); ?>
            </div>

            <div class="projet-techs">
                <strong>Technologies utilisées :</strong>
                <?php the_terms(get_the_ID(), 'technologie', '', ', '); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
