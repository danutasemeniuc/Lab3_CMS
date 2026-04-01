<?php get_header(); ?>
<div style="height:72px;" aria-hidden="true"></div>

<?php moldp_breadcrumbs(); ?>

<div class="site-wrapper">
    <div class="content-area">

        <main id="main" class="main-content" role="main">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>

                <?php if (has_post_thumbnail()) : ?>
                <div style="aspect-ratio:21/7;overflow:hidden;border-radius:4px;margin-bottom:2.5rem;">
                    <?php the_post_thumbnail('full', ['style' => 'width:100%;height:100%;object-fit:cover;']); ?>
                </div>
                <?php endif; ?>

                <header style="margin-bottom:2.5rem;padding-bottom:1.5rem;border-bottom:1px solid var(--col-border);">
                    <?php the_title('<h1 style="font-family:var(--font-display);font-size:clamp(1.8rem,4vw,3rem);font-weight:400;color:var(--col-earth);line-height:1.15;">', '</h1>'); ?>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            </article>

            <?php if (comments_open() || get_comments_number()) : ?>
            <div class="comments-section" style="margin-top:3rem;">
                <?php comments_template('/comments.php', true); ?>
            </div>
            <?php endif; ?>

            <?php endwhile; endif; ?>
        </main>

        <?php get_sidebar(); ?>

    </div>
</div>

<?php get_footer(); ?>
