    </div><!-- #main-content -->

    <footer id="site-footer" role="contentinfo">
        <div class="site-wrapper">
            <div class="footer-top">

                <div class="footer-brand">
                    <p class="site-title"><?php bloginfo('name'); ?></p>
                    <p class="site-tagline"><?php esc_html_e('Locuri pitorești din Moldova', 'moldova-pitoreasca'); ?></p>
                    <p><?php esc_html_e('Un jurnal vizual dedicat frumuseților ascunse ale Republicii Moldova — de la codrile seculare și mănăstirile rupestre, până la podgoriile aurii și satele tradiționale.', 'moldova-pitoreasca'); ?></p>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading"><?php esc_html_e('Regiuni', 'moldova-pitoreasca'); ?></h3>
                    <ul class="footer-links">
                        <?php
                        $cats = get_categories(['number' => 6, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true]);
                        if (!empty($cats)) :
                            foreach ($cats as $cat) :
                                echo '<li><a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a></li>';
                            endforeach;
                        else :
                            $regions = ['Codrul Moldovei', 'Nistrul', 'Orheiul Vechi', 'Purcari', 'Soroca', 'Cahul'];
                            foreach ($regions as $region) :
                                echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html($region) . '</a></li>';
                            endforeach;
                        endif;
                        ?>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading"><?php esc_html_e('Categorii', 'moldova-pitoreasca'); ?></h3>
                    <ul class="footer-links">
                        <?php
                        $links = [
                            __('Mănăstiri și Schituri',   'moldova-pitoreasca'),
                            __('Podgorii și Crame',        'moldova-pitoreasca'),
                            __('Cetăți și Situri Rupestre','moldova-pitoreasca'),
                            __('Lacuri și Râuri',          'moldova-pitoreasca'),
                            __('Sate Tradiționale',        'moldova-pitoreasca'),
                            __('Muzee și Cultură',         'moldova-pitoreasca'),
                        ];
                        foreach ($links as $link) :
                            echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html($link) . '</a></li>';
                        endforeach;
                        ?>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading"><?php esc_html_e('Info', 'moldova-pitoreasca'); ?></h3>
                    <ul class="footer-links">
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'footer',
                            'menu_id'        => 'footer-menu',
                            'depth'          => 1,
                            'container'      => false,
                            'items_wrap'     => '%3$s',
                            'fallback_cb'    => function() {
                                $pages = get_pages(['number' => 5]);
                                foreach ($pages as $page) {
                                    echo '<li><a href="' . get_page_link($page->ID) . '">' . esc_html($page->post_title) . '</a></li>';
                                }
                            },
                        ]);
                        ?>
                    </ul>
                </div>

            </div><!-- .footer-top -->

            <div class="footer-bottom">
                <p>
                    &copy; <?php echo date('Y'); ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>.
                    <?php esc_html_e('Toate drepturile rezervate.', 'moldova-pitoreasca'); ?>
                    &mdash;
                    <?php
                    printf(
                        esc_html__('Realizat cu %s pentru frumusețea Moldovei.', 'moldova-pitoreasca'),
                        '<span style="color:var(--col-wine);">♥</span>'
                    );
                    ?>
                </p>
                <p>
                    <?php printf(
                        esc_html__('Temă: %s &mdash; Laborator USM', 'moldova-pitoreasca'),
                        '<a href="' . esc_url(home_url('/')) . '">Moldova Pitorească</a>'
                    ); ?>
                </p>
            </div>

        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
