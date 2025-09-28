<?php get_header(); ?>

<main id="site-content" role="main" class="projets-archive">
    <h1>Mes Projets</h1>

    <?php if (have_posts()) : ?>
        <div class="projets-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article class="projet-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="projet-thumb">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php endif; ?>
                        <h2><?php the_title(); ?></h2>
                        <p><?php echo get_the_excerpt(); ?></p>
                    </a>
                    <div class="projet-techs">
                        <?php the_terms(get_the_ID(), 'technologie', 'Tech : ', ', '); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <p>Aucun projet trouvé.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
