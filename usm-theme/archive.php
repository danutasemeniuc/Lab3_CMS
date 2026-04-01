<?php get_header(); ?>

<!-- HERO ARHIVĂ -->
<div class="archive-hero">
    <div class="site-wrapper" style="position:relative;z-index:1;">
        <p class="section-label" style="color:var(--col-gold-light);">
            <?php
            if (is_category()) echo esc_html__('Categorie', 'moldova-pitoreasca');
            elseif (is_tag()) echo esc_html__('Etichetă', 'moldova-pitoreasca');
            elseif (is_date()) echo esc_html__('Arhivă', 'moldova-pitoreasca');
            else the_archive_title('');
            ?>
        </p>
        <?php the_archive_title('<h1 class="section-title" style="color:var(--col-cream);">', '</h1>'); ?>
        <?php the_archive_description('<p style="font-family:var(--font-body);font-size:1rem;color:rgba(245,240,232,0.65);max-width:550px;line-height:1.75;margin-top:0.75rem;">', '</p>'); ?>
    </div>
</div>

<?php moldp_breadcrumbs(); ?>

<section class="posts-grid-section">
    <div class="site-wrapper">

        <?php if (have_posts()) : ?>

            <div class="posts-grid">
                <?php while (have_posts()) : the_post();
                    $thumb_a = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                    $cats_a  = get_the_category();
                    $cat_a   = !empty($cats_a) ? $cats_a[0] : null;
                ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card reveal'); ?>>
                    <div class="post-card-thumb">
                        <?php if ($thumb_a) : ?>
                            <img src="<?php echo esc_url($thumb_a); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                        <?php else : ?>
                            <div class="post-card-thumb-placeholder" style="background:linear-gradient(135deg,#2C3E1A,#3A5F3A);">🏔️</div>
                        <?php endif; ?>
                        <?php if ($cat_a) : ?>
                            <span class="post-card-badge"><?php echo esc_html($cat_a->name); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="post-card-body">
                        <?php if ($cat_a) : ?>
                            <p class="post-card-category"><?php echo esc_html($cat_a->name); ?></p>
                        <?php endif; ?>
                        <h2 class="post-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="post-card-excerpt">
                            <?php echo wp_trim_words(has_excerpt() ? get_the_excerpt() : get_the_content(), 20, '...'); ?>
                        </p>
                        <div class="post-card-footer">
                            <span><?php echo esc_html(get_the_date('j M Y')); ?></span>
                            <a href="<?php the_permalink(); ?>" class="post-card-read">
                                <?php esc_html_e('Citește', 'moldova-pitoreasca'); ?> →
                            </a>
                        </div>
                    </div>
                </article>

                <?php endwhile; ?>
            </div>

            <?php
            the_posts_pagination([
                'prev_text' => '←',
                'next_text' => '→',
                'before_page_number' => '',
                'type' => 'list',
                'class' => 'pagination',
            ]);
            ?>

        <?php else : ?>
            <div class="no-posts-found">
                <h2><?php esc_html_e('Niciun articol găsit', 'moldova-pitoreasca'); ?></h2>
                <p><?php esc_html_e('Nu există articole în această categorie momentan.', 'moldova-pitoreasca'); ?></p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-wine"><?php esc_html_e('← Înapoi acasă', 'moldova-pitoreasca'); ?></a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
