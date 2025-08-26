<?php get_header(); ?>
<main id="primary" class="site-main">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; else : ?>
            <p>مرحباً بك في موقع إنجاز للستائر. لا توجد تدوينات حالياً.</p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
