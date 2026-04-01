<aside id="secondary" class="sidebar" role="complementary" aria-label="<?php esc_attr_e('Sidebar', 'moldova-pitoreasca'); ?>">

    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <?php dynamic_sidebar('sidebar-1'); ?>

    <?php else : ?>

        <!-- Căutare -->
        <div class="widget">
            <h3 class="widget-title"><?php esc_html_e('Caută un loc', 'moldova-pitoreasca'); ?></h3>
            <div class="widget-search">
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" name="s" placeholder="<?php esc_attr_e('ex. Orheiul Vechi...', 'moldova-pitoreasca'); ?>" value="<?php echo get_search_query(); ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>
        </div>

        <!-- Postări recente -->
        <div class="widget">
            <h3 class="widget-title"><?php esc_html_e('Explorări recente', 'moldova-pitoreasca'); ?></h3>
            <?php
            $recent = new WP_Query(['posts_per_page' => 5, 'post_status' => 'publish']);
            if ($recent->have_posts()) :
                while ($recent->have_posts()) : $recent->the_post();
                    $thumb_r = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
            ?>
            <div class="widget-recent-post">
                <div class="widget-recent-thumb">
                    <?php if ($thumb_r) : ?>
                        <img src="<?php echo esc_url($thumb_r); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                    <?php else : ?>
                        <div class="widget-recent-thumb-placeholder">🌿</div>
                    <?php endif; ?>
                </div>
                <div class="widget-recent-info">
                    <a href="<?php the_permalink(); ?>" class="widget-recent-title"><?php the_title(); ?></a>
                    <p class="widget-recent-meta">
                        <?php echo esc_html(get_the_date('j M Y')); ?>
                    </p>
                </div>
            </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <!-- Categorii / Regiuni -->
        <div class="widget">
            <h3 class="widget-title"><?php esc_html_e('Regiuni', 'moldova-pitoreasca'); ?></h3>
            <ul>
                <?php
                wp_list_categories([
                    'show_count' => true,
                    'title_li'   => '',
                    'orderby'    => 'count',
                    'order'      => 'DESC',
                    'number'     => 8,
                ]);
                ?>
            </ul>
        </div>

        <!-- Etichete -->
        <div class="widget">
            <h3 class="widget-title"><?php esc_html_e('Etichete populare', 'moldova-pitoreasca'); ?></h3>
            <div style="display:flex;flex-wrap:wrap;gap:0.4rem;margin-top:0.5rem;">
                <?php
                $tags = get_tags(['number' => 15, 'orderby' => 'count', 'order' => 'DESC']);
                if ($tags) :
                    foreach ($tags as $tag) :
                        echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" style="display:inline-block;padding:0.3rem 0.7rem;border:1px solid var(--col-border);border-radius:100px;font-family:var(--font-ui);font-size:0.62rem;letter-spacing:0.08em;color:var(--col-stone);transition:all 0.3s;" onmouseover="this.style.background=\'var(--col-wine)\';this.style.color=\'var(--col-cream)\';this.style.borderColor=\'var(--col-wine)\';" onmouseout="this.style.background=\'\';this.style.color=\'var(--col-stone)\';this.style.borderColor=\'var(--col-border)\';">' . esc_html($tag->name) . '</a>';
                    endforeach;
                else :
                    $default_tags = ['mănăstiri','natură','viticultură','istorie','cetăți','nistru','codru','tradiții','gastronomie','turism'];
                    foreach ($default_tags as $dt) {
                        echo '<span style="display:inline-block;padding:0.3rem 0.7rem;border:1px solid var(--col-border);border-radius:100px;font-family:var(--font-ui);font-size:0.62rem;color:var(--col-stone);">' . esc_html($dt) . '</span>';
                    }
                endif;
                ?>
            </div>
        </div>

        <!-- Arhive -->
        <div class="widget">
            <h3 class="widget-title"><?php esc_html_e('Arhivă lunară', 'moldova-pitoreasca'); ?></h3>
            <ul><?php wp_get_archives(['type' => 'monthly', 'show_post_count' => true]); ?></ul>
        </div>

    <?php endif; ?>

</aside>
