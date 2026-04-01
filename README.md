# USM Theme — Lucrare de Laborator Nr. 3

**Student: Semeniuc Dănuța** 
**Grupa: I2301**   
**Profesor: Nartea Nichita, asist. univ.**  

---

## 📖 Descrierea lucrării

Lucrarea de laborator nr. 3 constă în crearea de la zero a unei teme WordPress complete, numite **usm-theme**. Tema respectă ierarhia șabloanelor WordPress și implementează toate componentele obligatorii și opționale cerute.

### Scopul lucrării

- Înțelegerea structurii minime a unei teme WordPress
- Aplicarea principiilor ierarhiei șabloanelor (Template Hierarchy)
- Utilizarea funcțiilor WordPress pentru incluziunea componentelor comune
- Implementarea buclei WordPress (The Loop) pentru afișarea postărilor
- Stilizarea temei cu CSS modern și responsiv

### Ce a fost implementat

| Cerință | Status | Fișier |
|---------|--------|--------|
| Fișiere obligatorii temă | ✅ | `style.css`, `index.php` |
| Header și footer | ✅ | `header.php`, `footer.php` |
| Lista ultimelor 5 postări | ✅ | `index.php` |
| Fișierul de funcții | ✅ | `functions.php` |
| Postare individuală | ✅ | `single.php` |
| Pagini statice | ✅ | `page.php` |
| Bara laterală | ✅ | `sidebar.php` |
| Comentarii | ✅ | `comments.php` |
| Arhive | ✅ | `archive.php` |
| Stilizare CSS | ✅ | `style.css` |
| Screenshot temă (1200×900) | ✅ | `screenshot.png` |
| Script navigare mobilă | ✅ | `js/navigation.js` |

---

![](media/Figura1_lab3.png)
 
## 🚀 Instrucțiuni de instalare


### Pasul 1 — Clonare repository

```bash
git clone https://github.com/danutasemeniuc/Lab3_CMS.git
```

### Pasul 2 — Instalare temă

Copiază directorul `usm-theme` în folderul de teme WordPress:

```
C:\xampp\htdocs\wordpress\wp-content\themes\usm-theme\
```

### Pasul 3 — Activare temă

1. Accesează panoul de administrare WordPress: `http://localhost/wordpress/wp-admin`
2. Navighează la **Appearance → Themes**
3. Găsește **USM Theme** și apasă **Activate**

![](media/Figura2_lab3.png)

---

## 🗂️ Structura temei

```
usm-theme/
├── style.css           # Metadate + stiluri principale (~400 linii CSS)
├── index.php           # Șablon principal — lista ultimelor 5 postări
├── header.php          # Antet HTML, tag <head>, navigare sticky
├── footer.php          # Subsol cu 3 coloane + wp_footer()
├── sidebar.php         # Bara laterală cu widgeturi
├── single.php          # Postare individuală + nav prev/next
├── page.php            # Pagini statice WordPress
├── archive.php         # Arhive (categorii, date, etichete)
├── comments.php        # Formular + lista comentarii threaded
├── functions.php       # Funcții, hooks, configurare temă
├── screenshot.png      # Previzualizare temă (1200×900px)
└── js/
    └── navigation.js   # Toggle meniu mobil responsiv
```

### Ierarhia șabloanelor aplicată

```
Pagina principală  →  index.php
Postare            →  single.php  →  index.php
Pagină statică     →  page.php    →  index.php
Arhivă categorie   →  archive.php →  index.php
Arhivă dată        →  archive.php →  index.php
```

---

## 📚 Documentație

### style.css — Metadate și stiluri

Fișierul `style.css` începe obligatoriu cu blocul de metadate al temei:

```css
/*
Theme Name: Moldova Pitorească
Theme URI: https://github.com/danutasemeniuc/Lab3_CMS.git
Author: Semeniuc Dănuța
Author URI: https://github.com/danutasemeniuc
Description: Temă WordPress în stil muzeu-editorial pentru prezentarea locurilor pitorești din Republica Moldova. Design inspirat din revistele geografice de lux și muzee de artă moderne.
Version: 1.0.0
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: moldova-pitoreasca
Tags: blog, photography, travel, full-width-template, custom-colors, custom-logo, custom-menu, featured-images, threaded-comments
*/
```

Fără acest comentariu, WordPress nu recunoaște directorul ca temă validă.

---

### functions.php — Funcții principale

#### Configurare temă

```php
function moldp_theme_setup() {
    load_theme_textdomain('moldova-pitoreasca', get_template_directory() . '/languages');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    // Dimensiuni imagini personalizate
    set_post_thumbnail_size(1200, 675, true);
    add_image_size('moldp-hero',    1920, 900, true);
    add_image_size('moldp-wide',    1200, 500, true);
    add_image_size('moldp-card',     600, 400, true);
    add_image_size('moldp-square',   400, 400, true);
    add_image_size('moldp-thumb',    200, 200, true);

    // Meniuri
    register_nav_menus([
        'primary' => esc_html__('Meniu Principal',  'moldova-pitoreasca'),
        'footer'  => esc_html__('Meniu Footer',     'moldova-pitoreasca'),
    ]);

    // Suport HTML5
    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ]);

    // Logo, background
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 300,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    add_theme_support('custom-background', ['default-color' => 'F9F6F0']);

    // Gutenberg
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');

    // Post formats (util pentru un blog de turism/fotografie)
    add_theme_support('post-formats', [
        'aside', 'image', 'video', 'gallery', 'quote', 'link',
    ]);
}
add_action('after_setup_theme', 'moldp_theme_setup');
```

#### Încărcare stiluri cu `wp_enqueue_style()`

```php
unction moldp_enqueue_scripts() {

    // Stilul principal temei
    wp_enqueue_style(
        'moldova-pitoreasca-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    // Google Fonts (Cormorant Garamond + Montserrat + EB Garamond)
    wp_enqueue_style(
        'moldp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Montserrat:wght@300;400;500;600;700;800&family=EB+Garamond:ital,wght@0,400;0,500;1,400&display=swap',
        [],
        null
    );

    // Script principal temă
    wp_enqueue_script(
        'moldova-pitoreasca-main',
        get_template_directory_uri() . '/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );

    // Comentarii threaded
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'moldp_enqueue_scripts');
```

> ⚠️ **Important:** stilurile se includ **întotdeauna** prin `wp_enqueue_style()`, nu cu un `<link>` static în `header.php`. Aceasta permite gestionarea dependențelor și evitarea duplicatelor.

#### Înregistrare sidebar

```php
function usm_theme_widgets_init() {
    register_sidebar([
        'name'          => 'Sidebar Principal',
        'id'            => 'sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'usm_theme_widgets_init');
```

---

### index.php — Bucla WordPress și aranjarea postărilor

```php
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

```

---

### header.php — Includerea antetului

```php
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
```

> ⚠️ `<?php wp_head(); ?>` trebuie inclus **obligatoriu** înainte de `</head>` — fără el, WordPress nu poate încărca stilurile și scripturile înregistrate.

---

### single.php — Postare individuală

```php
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

```

---

### comments.php — Comentarii

```php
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
```

---

### sidebar.php — Bara laterală

```php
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
```

---

## 💡 Exemple de utilizare

### Afișare titlu și conținut postare

```php
the_title();           // afișează titlul
the_content();         // afișează conținutul complet
the_excerpt();         // afișează rezumatul
the_permalink();       // URL postare
the_author();          // nume autor
get_the_date();        // data publicării
the_category(', ');    // categorii separate prin virgulă
```

### Includere componente în șablon

```php
get_header();          // include header.php
get_footer();          // include footer.php
get_sidebar();         // include sidebar.php
get_sidebar('left');   // include sidebar-left.php
get_template_part('parts/content', 'post'); // include parts/content-post.php
```

### Verificare condiții de pagină

```php
is_front_page()   // pagina principală
is_home()         // pagina cu lista de postări
is_single()       // postare individuală
is_page()         // pagină statică
is_archive()      // orice arhivă
is_category()     // arhivă categorie
is_tag()          // arhivă etichetă
is_search()       // pagina de căutare
is_404()          // pagina 404
```

### WP_Query — interogare personalizată

```php
$query = new WP_Query([
    'posts_per_page' => 5,
    'category_name'  => 'tutoriale',
    'orderby'        => 'date',
    'order'          => 'DESC',
    'meta_key'       => 'featured',
    'meta_value'     => '1',
]);

if ($query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        the_title();
    }
    wp_reset_postdata(); // obligatoriu după WP_Query custom
}
```

---

## ❓ Răspunsuri la întrebările de control

### 1. Care sunt cele două fișiere obligatorii pentru orice temă WordPress?

Orice temă WordPress necesită obligatoriu **două fișiere**:

1. **`style.css`** — trebuie să conțină blocul de metadate al temei sub forma unui comentariu CSS special la începutul fișierului. Fără aceste metadate, WordPress nu recunoaște directorul ca temă validă și nu o va afișa în *Appearance → Themes*.

```css
/*
Theme Name: Numele Temei
Author: Autorul
Version: 1.0.0
*/
```

2. **`index.php`** — șablonul principal (fallback), utilizat pentru orice tip de pagină pentru care nu există un șablon mai specific. Este ultimul fișier verificat în ierarhia șabloanelor WordPress.

Fără aceste două fișiere, tema nu poate fi activată în WordPress.

---

### 2. Cum se includ părțile comune ale șabloanelor (header, footer, sidebar)?

WordPress oferă funcții specializate pentru includerea componentelor comune, superioare față de `include()` PHP simplu:

| Funcție | Fișier inclus | Alternativă |
|---------|---------------|-------------|
| `get_header()` | `header.php` | `get_header('custom')` → `header-custom.php` |
| `get_footer()` | `footer.php` | `get_footer('custom')` → `footer-custom.php` |
| `get_sidebar()` | `sidebar.php` | `get_sidebar('left')` → `sidebar-left.php` |
| `get_template_part('parts/content', 'post')` | `parts/content-post.php` | — |

**Avantajele față de `include()` simplu:**
- Respectă ierarhia WordPress — un child theme poate suprascrie componentele
- Declanșează hook-urile corespunzătoare (`get_header`, `get_footer`, `get_sidebar`)
- Aplică automat filtrele WordPress

---

### 3. Care este diferența dintre `index.php`, `single.php` și `page.php`?

| Fișier | Utilizat pentru | Conținut tipic |
|--------|-----------------|----------------|
| `index.php` | Fallback generic — orice pagină fără șablon specific. De obicei afișează lista de postări (blog loop). | Bucla WordPress, paginare |
| `single.php` | Postări individuale de tip **post** (articole de blog). | Conținut complet, meta-date, navigare prev/next, comentarii |
| `page.php` | **Pagini statice** WordPress (create din *wp-admin → Pages*). | Conținut pagină, fără dată/categorie |

**Ierarhia șabloanelor:**
```
Postare:       single-{tip}-{slug}.php → single-{tip}.php → single.php → index.php
Pagină statică: page-{slug}.php → page-{id}.php → page.php → index.php
```

`single.php` este mai specializat decât `index.php`, iar WordPress îl va folosi automat pentru postări individuale dacă există în temă.

---

### 4. Care este rolul fișierului `functions.php` într-o temă?

`functions.php` este **„plugin-ul implicit" al temei** — se încarcă automat la fiecare cerere WordPress, înaintea oricărui șablon. Spre deosebire de un plugin, este activ **doar când tema respectivă este activată**.

**Rolurile principale:**

1. **Configurare caracteristici temă** cu `add_theme_support()`:
```php
add_theme_support('post-thumbnails');    // imagini reprezentative
add_theme_support('title-tag');          // titlu gestionat de WP
add_theme_support('html5', [...]);       // markup HTML5
```

2. **Încărcare stiluri/scripturi** cu `wp_enqueue_style()` și `wp_enqueue_script()`:
```php
wp_enqueue_style('usm-style', get_stylesheet_uri());
wp_enqueue_script('usm-nav', get_template_directory_uri() . '/js/navigation.js', [], '1.0', true);
```

3. **Înregistrare meniuri** cu `register_nav_menus()`:
```php
register_nav_menus(['primary' => 'Meniu Principal']);
```

4. **Înregistrare zone widgeturi** cu `register_sidebar()`:
```php
register_sidebar(['name' => 'Sidebar Principal', 'id' => 'sidebar-1']);
```

5. **Funcții helper personalizate** (breadcrumbs, excerpt length, body classes etc.)

6. **Hook-uri și filtre** cu `add_action()` și `add_filter()`

---

## 🏁 Concluzii

Prin realizarea acestei lucrări de laborator am înțeles că o temă WordPress nu este doar un set de stiluri CSS, ci o **arhitectură PHP modulară** care interacționează cu nucleul WordPress prin hook-uri, filtre și funcții template.

**Principalele concluzii:**

- `style.css` și `index.php` sunt minimul necesar, dar o temă completă necesită cel puțin 8-10 fișiere șablon
- `functions.php` este fișierul central al temei — fără `wp_enqueue_style()` și `add_theme_support()`, tema nu funcționează corect
- Ierarhia șabloanelor WordPress permite flexibilitate maximă fără a modifica nucleul CMS-ului
- `WP_Query` personalizat oferă control total asupra afișării postărilor, independent de setările globale
- Funcțiile de securitate (`esc_html()`, `esc_url()`, `wp_kses_post()`) sunt esențiale pentru prevenirea atacurilor XSS
- Utilizarea `wp_enqueue_style()` în loc de `<link>` static este **best practice** WordPress

**Link repository Git:** https://github.com/student-usm/usm-theme-lab3

---

## 📎 Surse utilizate

1. WordPress.org — Theme Developer Handbook: https://developer.wordpress.org/themes/
2. WordPress.org — Template Hierarchy: https://developer.wordpress.org/themes/basics/template-hierarchy/
3. WordPress.org — The Loop: https://developer.wordpress.org/themes/basics/the-loop/
4. WordPress.org — Main Stylesheet (style.css): https://developer.wordpress.org/themes/basics/main-stylesheet-style-css/
5. WordPress.org — Template Tags: https://codex.wordpress.org/Template_Tags
6. WordPress.org — Conditional Tags: https://developer.wordpress.org/themes/basics/conditional-tags/
7. WordPress.org — wp_enqueue_style(): https://developer.wordpress.org/reference/functions/wp_enqueue_style/
8. WordPress.org — register_nav_menus(): https://developer.wordpress.org/reference/functions/register_nav_menus/
9. WordPress.org — register_sidebar(): https://developer.wordpress.org/reference/functions/register_sidebar/
10. WordPress.org — Required theme files: https://learn.wordpress.org/lesson/required-theme-files/
11. WordPress.org — Theme Structure: https://developer.wordpress.org/themes/core-concepts/theme-structure/
12. WordPress.org — Child Themes: https://developer.wordpress.org/themes/advanced-topics/child-themes/
13. WPBeginner — How to Create a Custom WordPress Theme: https://www.wpbeginner.com/wp-themes/
14. Smashing Magazine — A Guide to WordPress Theme Development: https://www.smashingmagazine.com/2017/02/a-guide-to-wordpress-theme-development/
15. Kinsta — How to Customize Your WordPress Theme: https://kinsta.com/blog/how-to-customize-wordpress-theme/
16. MDN Web Docs — CSS Flexbox: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Flexible_Box_Layout
17. MDN Web Docs — CSS Grid: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout

---
