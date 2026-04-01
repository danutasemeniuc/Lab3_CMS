<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<?php
$thumb_hero = get_the_post_thumbnail_url(get_the_ID(), 'full');
$cats       = get_the_category();
$category   = !empty($cats) ? $cats[0] : null;
$word_count = str_word_count(strip_tags(get_the_content()));
$read_time  = max(1, ceil($word_count / 200));
$tags       = get_the_tags();
?>

<!-- HERO ARTICOL -->
<div class="single-hero">
    <?php if ($thumb_hero) : ?>
        <img class="single-hero-img" src="<?php echo esc_url($thumb_hero); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
    <?php else : ?>
        <div class="single-hero-placeholder"></div>
    <?php endif; ?>
    <div class="single-hero-overlay"></div>

    <div class="single-hero-content site-wrapper">
        <?php if ($category) : ?>
            <p class="single-category-label">
                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" style="color:inherit;">
                    <?php echo esc_html($category->name); ?>
                </a>
            </p>
        <?php endif; ?>

        <?php the_title('<h1 class="single-title">', '</h1>'); ?>

        <?php if (has_excerpt()) : ?>
            <p class="single-subtitle"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- META BAR -->
<div class="single-meta-bar" role="complementary">
    <div class="single-meta-inner">
        <div class="single-meta-items">
            <span class="single-meta-item">
                📅 <strong><?php echo esc_html(get_the_date('j F Y')); ?></strong>
            </span>
            <span class="single-meta-item">
                ✍️
                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" style="color:var(--col-stone);">
                    <strong><?php the_author(); ?></strong>
                </a>
            </span>
            <?php if ($category) : ?>
            <span class="single-meta-item">
                📍 <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" style="color:var(--col-stone);">
                    <strong><?php echo esc_html($category->name); ?></strong>
                </a>
            </span>
            <?php endif; ?>
            <span class="single-meta-item">
                ⏱ <?php echo $read_time . ' ' . esc_html__('min. lectură', 'moldova-pitoreasca'); ?>
            </span>
            <span class="single-meta-item">
                💬 <?php comments_number(
                    esc_html__('0 comentarii', 'moldova-pitoreasca'),
                    esc_html__('1 comentariu', 'moldova-pitoreasca'),
                    esc_html__('% comentarii', 'moldova-pitoreasca')
                ); ?>
            </span>
        </div>

        <div class="single-share">
            <span style="font-family:var(--font-ui);font-size:0.62rem;letter-spacing:0.1em;color:var(--col-stone);margin-right:0.5rem;">
                <?php esc_html_e('SHARE', 'moldova-pitoreasca'); ?>
            </span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_the_permalink()); ?>"
               target="_blank" rel="noopener" class="share-btn" aria-label="Facebook">f</a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_the_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>"
               target="_blank" rel="noopener" class="share-btn" aria-label="Twitter">𝕏</a>
            <a href="mailto:?subject=<?php echo rawurlencode(get_the_title()); ?>&body=<?php echo rawurlencode(get_the_permalink()); ?>"
               class="share-btn" aria-label="Email">@</a>
        </div>
    </div>
</div>

<!-- BREADCRUMBS -->
<?php moldp_breadcrumbs(); ?>

<!-- CONȚINUT PRINCIPAL -->
<div class="entry-wrapper">
    <div class="entry-layout">

        <main id="main" class="main-content" role="main">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <!-- INFO BOX — Date rapide despre loc -->
                <?php if (is_single()) : ?>
                <div class="location-info-box reveal">
                    <p class="info-box-title">📌 <?php esc_html_e('Date rapide despre acest loc', 'moldova-pitoreasca'); ?></p>
                    <?php if ($category) : ?>
                    <div class="info-row">
                        <span class="info-icon">🗂️</span>
                        <span class="info-key"><?php esc_html_e('Categorie', 'moldova-pitoreasca'); ?></span>
                        <span class="info-val"><a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"><?php echo esc_html($category->name); ?></a></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-row">
                        <span class="info-icon">🌍</span>
                        <span class="info-key"><?php esc_html_e('Țara', 'moldova-pitoreasca'); ?></span>
                        <span class="info-val"><?php esc_html_e('Republica Moldova', 'moldova-pitoreasca'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-icon">📅</span>
                        <span class="info-key"><?php esc_html_e('Publicat', 'moldova-pitoreasca'); ?></span>
                        <span class="info-val"><?php echo esc_html(get_the_date('j F Y')); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-icon">✍️</span>
                        <span class="info-key"><?php esc_html_e('Autor', 'moldova-pitoreasca'); ?></span>
                        <span class="info-val"><?php the_author(); ?></span>
                    </div>
                    <?php if ($tags) : ?>
                    <div class="info-row">
                        <span class="info-icon">🏷️</span>
                        <span class="info-key"><?php esc_html_e('Etichete', 'moldova-pitoreasca'); ?></span>
                        <span class="info-val"><?php the_tags('', ', '); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="entry-content reveal">
                    <?php
                    the_content(sprintf(
                        '<span class="screen-reader-text">%s</span>',
                        esc_html__('Continuă lectura', 'moldova-pitoreasca')
                    ));
                    wp_link_pages([
                        'before' => '<div class="page-links" style="margin:2rem 0;font-family:var(--font-ui);font-size:0.8rem;">' . esc_html__('Pagini:', 'moldova-pitoreasca'),
                        'after'  => '</div>',
                    ]);
                    ?>
                </div>

                <!-- ETICHETE & EDIT LINK -->
                <?php if ($tags) : ?>
                <div class="entry-tags reveal" style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--col-border);">
                    <p style="font-family:var(--font-ui);font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--col-wine);margin-bottom:0.75rem;">
                        <?php esc_html_e('ETICHETE', 'moldova-pitoreasca'); ?>
                    </p>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                        <?php foreach ($tags as $tag) : ?>
                            <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                               style="display:inline-block;padding:0.35rem 0.8rem;border:1px solid var(--col-border);border-radius:100px;font-family:var(--font-ui);font-size:0.65rem;letter-spacing:0.08em;color:var(--col-stone);transition:all 0.3s;"
                               onmouseover="this.style.background='var(--col-wine)';this.style.color='var(--col-cream)';this.style.borderColor='var(--col-wine)';"
                               onmouseout="this.style.background='';this.style.color='var(--col-stone)';this.style.borderColor='var(--col-border)';">
                                # <?php echo esc_html($tag->name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php edit_post_link(
                    esc_html__('✏️ Editează articolul', 'moldova-pitoreasca'),
                    '<div style="margin-top:1.5rem;"><span style="font-family:var(--font-ui);font-size:0.72rem;color:var(--col-stone);">',
                    '</span></div>'
                ); ?>

            </article>
        </main>

        <?php get_sidebar(); ?>

    </div>
</div>

<!-- NAVIGARE PREV / NEXT -->
<nav class="post-navigation" aria-label="<?php esc_attr_e('Articole adiacente', 'moldova-pitoreasca'); ?>">
    <div class="post-nav-grid">
        <?php
        $prev = get_previous_post();
        $next = get_next_post();
        if ($prev) : ?>
            <a href="<?php echo esc_url(get_permalink($prev->ID)); ?>" class="post-nav-item">
                <span class="post-nav-dir">← <?php esc_html_e('Articolul anterior', 'moldova-pitoreasca'); ?></span>
                <span class="post-nav-title"><?php echo esc_html($prev->post_title); ?></span>
            </a>
        <?php else : ?>
            <div></div>
        <?php endif;

        if ($next) : ?>
            <a href="<?php echo esc_url(get_permalink($next->ID)); ?>" class="post-nav-item">
                <span class="post-nav-dir"><?php esc_html_e('Articolul următor', 'moldova-pitoreasca'); ?> →</span>
                <span class="post-nav-title"><?php echo esc_html($next->post_title); ?></span>
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- COMENTARII -->
<?php if (comments_open() || get_comments_number()) : ?>
<div class="site-wrapper">
    <div class="comments-section">
        <?php comments_template('/comments.php', true); ?>
    </div>
</div>
<?php endif; ?>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
