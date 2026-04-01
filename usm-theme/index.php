<?php get_header(); ?>

<?php if (!is_front_page()) : ?>
    <!-- Spațiu pentru header fix pe alte pagini -->
    <div style="height: 72px;" aria-hidden="true"></div>
<?php endif; ?>

<!-- SECȚIUNEA INTRO -->
<?php if (is_front_page()) : ?>
<section class="intro-section">
    <div class="site-wrapper">
        <p class="section-label"><?php esc_html_e('Descoperă Moldova', 'moldova-pitoreasca'); ?></p>
        <h2 class="section-title">
            <?php esc_html_e('Un patrimoniu', 'moldova-pitoreasca'); ?><br>
            <em><?php esc_html_e('neprețuit', 'moldova-pitoreasca'); ?></em>
        </h2>
        <p class="section-lead">
            <?php esc_html_e('De la mănăstirile rupestre ale Orheiului Vechi la podgoriile aurii de la Purcari, de la cetatea Soroca la codrii seculari — Moldova ascunde o lume de frumuseți care merită să fie văzute și povestite.', 'moldova-pitoreasca'); ?>
        </p>

        <div class="stats-row">
            <div class="stat-item reveal">
                <span class="stat-number">35+</span>
                <span class="stat-label"><?php esc_html_e('Locuri explorate', 'moldova-pitoreasca'); ?></span>
            </div>
            <div class="stat-item reveal reveal-delay-1">
                <span class="stat-number">12</span>
                <span class="stat-label"><?php esc_html_e('Regiuni descrise', 'moldova-pitoreasca'); ?></span>
            </div>
            <div class="stat-item reveal reveal-delay-2">
                <span class="stat-number">500+</span>
                <span class="stat-label"><?php esc_html_e('Fotografii', 'moldova-pitoreasca'); ?></span>
            </div>
            <div class="stat-item reveal reveal-delay-3">
                <span class="stat-number"><?php echo wp_count_posts()->publish; ?>+</span>
                <span class="stat-label"><?php esc_html_e('Articole publicate', 'moldova-pitoreasca'); ?></span>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- REGIUNI — banda decorativă -->
<?php if (is_front_page()) : ?>
<section class="regions-band">
    <div class="site-wrapper">
        <p class="section-label"><?php esc_html_e('Explorează după regiune', 'moldova-pitoreasca'); ?></p>
        <div class="regions-scroll">
            <?php
            $regions = [
                ['icon' => '🏔️', 'name' => 'Orheiul Vechi',    'slug' => 'orheiul-vechi'],
                ['icon' => '🍇', 'name' => 'Podgoriile Moldovei','slug' => 'podgorii'],
                ['icon' => '⛪', 'name' => 'Mănăstiri',          'slug' => 'manastiri'],
                ['icon' => '🏰', 'name' => 'Cetatea Soroca',     'slug' => 'cetati'],
                ['icon' => '🌊', 'name' => 'Nistrul',            'slug' => 'nistrul'],
                ['icon' => '🌲', 'name' => 'Codrul Moldovei',    'slug' => 'codrul'],
                ['icon' => '🏘️', 'name' => 'Sate tradiționale', 'slug' => 'sate'],
                ['icon' => '🎨', 'name' => 'Muzee & Cultură',    'slug' => 'cultura'],
            ];

            foreach ($regions as $r) :
                $cat = get_category_by_slug($r['slug']);
                $url = $cat ? get_category_link($cat->term_id) : home_url('/');
            ?>
                <a href="<?php echo esc_url($url); ?>" class="region-pill">
                    <span class="region-pill-icon"><?php echo $r['icon']; ?></span>
                    <?php echo esc_html($r['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- POSTĂRI PRINCIPALE -->
<section class="posts-grid-section" id="posts-section">
    <div class="site-wrapper">

        <?php if (is_front_page()) : ?>
            <p class="section-label"><?php esc_html_e('Ultimele explorări', 'moldova-pitoreasca'); ?></p>
            <h2 class="section-title"><?php esc_html_e('Articole recente', 'moldova-pitoreasca'); ?></h2>
        <?php endif; ?>

        <?php
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $main_query = new WP_Query([
            'posts_per_page' => 5,
            'paged'          => $paged,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        ?>

        <?php if ($main_query->have_posts()) : ?>

            <?php if ($paged == 1 && $main_query->post_count >= 3) : ?>
            <!-- GRID FEATURED — stil revistă -->
            <div class="featured-grid reveal" style="margin-bottom:3rem;">
                <?php
                $main_query->the_post();
                $featured_id = get_the_ID();
                $thumb = get_the_post_thumbnail_url($featured_id, 'large');
                $cats  = get_the_category();
                $region = !empty($cats) ? $cats[0]->name : esc_html__('Moldova', 'moldova-pitoreasca');
                ?>

                <!-- Postarea principală mare -->
                <a href="<?php the_permalink(); ?>" class="post-card-featured">
                    <?php if ($thumb) : ?>
                        <img class="card-img" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="eager">
                    <?php else : ?>
                        <div class="card-img card-img-placeholder" style="background:linear-gradient(135deg,#2C3E1A 0%,#3A5F3A 40%,#1A3040 70%,#4A2010 100%);"></div>
                    <?php endif; ?>
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-region">📍 <?php echo esc_html($region); ?></div>
                        <h3 class="card-title-featured"><?php the_title(); ?></h3>
                        <p class="card-meta">
                            <?php echo esc_html(get_the_date('j M Y')); ?> &nbsp;·&nbsp;
                            <?php echo esc_html(get_the_author()); ?>
                        </p>
                    </div>
                </a>

                <!-- 2 postări mici -->
                <div style="display:flex;flex-direction:column;gap:1.5px;">
                    <?php for ($i = 0; $i < 2 && $main_query->have_posts(); $i++) : $main_query->the_post();
                        $thumb_s = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                        $cats_s  = get_the_category();
                        $region_s = !empty($cats_s) ? $cats_s[0]->name : 'Moldova';
                    ?>
                    <a href="<?php the_permalink(); ?>" class="post-card-small">
                        <?php if ($thumb_s) : ?>
                            <img class="card-img" src="<?php echo esc_url($thumb_s); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                        <?php else : ?>
                            <div class="card-img" style="background:linear-gradient(<?php echo $i ? '225deg,#3A2010,#1A3040' : '135deg,#1A2C10,#3A1A3A'; ?>);"></div>
                        <?php endif; ?>
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-region">📍 <?php echo esc_html($region_s); ?></div>
                            <h3 class="card-title-small"><?php the_title(); ?></h3>
                            <p class="card-meta"><?php echo esc_html(get_the_date('j M Y')); ?></p>
                        </div>
                    </a>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- GRID 3 COLOANE — restul postărilor -->
            <div class="posts-grid">
                <?php while ($main_query->have_posts()) : $main_query->the_post();
                    $thumb_c = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                    $cats_c  = get_the_category();
                    $category = !empty($cats_c) ? $cats_c[0] : null;
                ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card reveal'); ?>>
                    <div class="post-card-thumb">
                        <?php if ($thumb_c) : ?>
                            <img src="<?php echo esc_url($thumb_c); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                        <?php else : ?>
                            <div class="post-card-thumb-placeholder" style="background:linear-gradient(135deg,<?php
                                $grads = ['#2C3E1A,#3A5F3A','#2C1A0E,#6B3A1A','#1A2040,#3A4A6B','#1A3A1A,#4A6B2A'];
                                echo $grads[get_the_ID() % count($grads)]; ?>);">
                                🏔️
                            </div>
                        <?php endif; ?>
                        <?php if ($category) : ?>
                            <span class="post-card-badge"><?php echo esc_html($category->name); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="post-card-body">
                        <?php if ($category) : ?>
                            <p class="post-card-category">
                                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </a>
                            </p>
                        <?php endif; ?>

                        <h3 class="post-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <p class="post-card-excerpt">
                            <?php
                            if (has_excerpt()) {
                                echo wp_trim_words(get_the_excerpt(), 20, '...');
                            } else {
                                echo wp_trim_words(get_the_content(), 20, '...');
                            }
                            ?>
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
            </div><!-- .posts-grid -->

            <?php
            wp_reset_postdata();
            // Paginare
            $big = 999999999;
            $pagination = paginate_links([
                'base'    => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                'format'  => '?paged=%#%',
                'current' => max(1, $paged),
                'total'   => $main_query->max_num_pages,
                'prev_text' => '←',
                'next_text' => '→',
                'type'    => 'array',
            ]);
            if ($pagination) :
            ?>
            <nav class="pagination" aria-label="<?php esc_attr_e('Paginare', 'moldova-pitoreasca'); ?>">
                <?php foreach ($pagination as $page) echo $page; ?>
            </nav>
            <?php endif; ?>

        <?php else : ?>

            <div class="no-posts-found">
                <h2><?php esc_html_e('Niciun articol încă', 'moldova-pitoreasca'); ?></h2>
                <p><?php esc_html_e('Urmărește-ne — în curând vom publica ghiduri despre locurile pitorești ale Moldovei.', 'moldova-pitoreasca'); ?></p>
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- CITAT INSPIRAȚIONAL -->
<?php if (is_front_page()) : ?>
<section class="quote-section">
    <div class="pull-quote reveal">
        <blockquote>
            <?php esc_html_e('Moldova este o țară mică, dar cât de mare este în frumusețe! Fiecare colț de pământ ascunde o poveste, fiecare viță de vie respiră istorie.', 'moldova-pitoreasca'); ?>
        </blockquote>
        <cite><?php esc_html_e('— Dimitrie Cantemir, Descriptio Moldaviae', 'moldova-pitoreasca'); ?></cite>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
