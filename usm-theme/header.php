<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Bara de progres la citire -->
<?php if (is_single() || is_page()) : ?>
<div class="reading-progress" id="readingProgress"></div>
<?php endif; ?>

<div id="page" class="site">

    <a class="screen-reader-text" href="#main-content"><?php esc_html_e('Sari la conținut', 'moldova-pitoreasca'); ?></a>

    <header id="site-header" class="<?php echo (is_front_page() || is_single()) ? 'transparent' : 'scrolled'; ?>" role="banner">
        <div class="header-inner">

            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <p class="site-title"><?php bloginfo('name'); ?></p>
                        <?php $desc = get_bloginfo('description', 'display'); if ($desc) : ?>
                            <p class="site-tagline"><?php echo esc_html($desc); ?></p>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
            </div>

            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Meniu', 'moldova-pitoreasca'); ?>">
                <span>☰</span> Meniu
            </button>

            <nav class="main-navigation" id="site-navigation" role="navigation" aria-label="<?php esc_attr_e('Navigare principală', 'moldova-pitoreasca'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'fallback_cb'    => function() {
                        $pages = get_pages(['number' => 6]);
                        echo '<ul id="primary-menu">';
                        echo '<li' . (is_front_page() ? ' class="current-menu-item"' : '') . '><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Acasă', 'moldova-pitoreasca') . '</a></li>';
                        foreach ($pages as $page) {
                            echo '<li><a href="' . get_page_link($page->ID) . '">' . esc_html($page->post_title) . '</a></li>';
                        }
                        // Categories
                        $cats = get_categories(['number' => 4, 'orderby' => 'count', 'order' => 'DESC']);
                        foreach ($cats as $cat) {
                            echo '<li><a href="' . get_category_link($cat->term_id) . '">' . esc_html($cat->name) . '</a></li>';
                        }
                        echo '</ul>';
                    },
                ]);
                ?>
            </nav>

        </div>
    </header>

    <?php if (is_front_page() && is_home()) : ?>
    <!-- HERO SECȚIUNE — doar pe pagina principală -->
    <section class="hero-section" aria-label="<?php esc_attr_e('Bun venit', 'moldova-pitoreasca'); ?>">
        <div class="hero-bg" aria-hidden="true"></div>
        <div class="hero-particles" aria-hidden="true"></div>
        <div class="hero-ornament" aria-hidden="true"></div>

        <div class="hero-content">
            <p class="hero-label"><?php esc_html_e('Republica Moldova', 'moldova-pitoreasca'); ?></p>
            <h1 class="hero-title">
                <?php echo esc_html(get_bloginfo('name')); ?><br>
                <em><?php esc_html_e('O țară de poveste', 'moldova-pitoreasca'); ?></em>
            </h1>
            <p class="hero-subtitle">
                <?php echo esc_html(get_bloginfo('description')); ?>
            </p>
            <div class="hero-actions">
                <a href="#posts-section" class="btn-primary">
                    <span><?php esc_html_e('Explorează locurile', 'moldova-pitoreasca'); ?> →</span>
                </a>
                <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" class="btn-outline">
                    <?php esc_html_e('Toate articolele', 'moldova-pitoreasca'); ?>
                </a>
            </div>
        </div>

        <div class="hero-scroll" aria-hidden="true">
            <span><?php esc_html_e('Derulează', 'moldova-pitoreasca'); ?></span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>
    <?php endif; ?>

    <div id="main-content">
