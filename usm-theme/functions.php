<?php
/**
 * Moldova Pitorească — functions.php
 * Funcții, configurare și caracteristici ale temei
 *
 * @package moldova-pitoreasca
 * @author Danuta Semeniuc
 * @version 1.0.0
 */

if (!defined('ABSPATH')) exit;

// ============================================================
// 1. SETUP TEMĂ
// ============================================================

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


// ============================================================
// 2. STILURI ȘI SCRIPTURI
// ============================================================

function moldp_enqueue_scripts() {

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


// ============================================================
// 3. WIDGETURI
// ============================================================

function moldp_widgets_init() {
    register_sidebar([
        'name'          => esc_html__('Sidebar Principal', 'moldova-pitoreasca'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Sidebar pentru paginile de articol și arhivă.', 'moldova-pitoreasca'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'moldp_widgets_init');


// ============================================================
// 4. BREADCRUMBS PERSONALIZATE
// ============================================================

function moldp_breadcrumbs() {
    if (is_front_page()) return;
    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__('Navigare de tip breadcrumb', 'moldova-pitoreasca') . '">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Acasă', 'moldova-pitoreasca') . '</a>';
    echo '<span class="sep" aria-hidden="true"> › </span>';

    if (is_single()) {
        $cats = get_the_category();
        if (!empty($cats)) {
            echo '<a href="' . esc_url(get_category_link($cats[0]->term_id)) . '">' . esc_html($cats[0]->name) . '</a>';
            echo '<span class="sep" aria-hidden="true"> › </span>';
        }
        echo '<span aria-current="page">' . esc_html(get_the_title()) . '</span>';

    } elseif (is_page()) {
        $parent = wp_get_post_parent_id(get_the_ID());
        if ($parent) {
            echo '<a href="' . esc_url(get_page_link($parent)) . '">' . esc_html(get_the_title($parent)) . '</a>';
            echo '<span class="sep" aria-hidden="true"> › </span>';
        }
        echo '<span aria-current="page">' . esc_html(get_the_title()) . '</span>';

    } elseif (is_category()) {
        echo '<span aria-current="page">' . esc_html(single_cat_title('', false)) . '</span>';

    } elseif (is_tag()) {
        echo '<span aria-current="page">' . esc_html__('Etichetă: ', 'moldova-pitoreasca') . single_tag_title('', false) . '</span>';

    } elseif (is_archive()) {
        echo '<span aria-current="page">' . esc_html(get_the_archive_title()) . '</span>';

    } elseif (is_search()) {
        echo '<span aria-current="page">' . esc_html__('Rezultate căutare: ', 'moldova-pitoreasca') . esc_html(get_search_query()) . '</span>';

    } elseif (is_404()) {
        echo '<span>404</span>';
    }

    echo '</nav>';
}


// ============================================================
// 5. EXCERPT
// ============================================================

add_filter('excerpt_length', fn() => 25);
add_filter('excerpt_more',   fn() => '...');


// ============================================================
// 6. CLASE BODY
// ============================================================

function moldp_body_classes($classes) {
    if (is_active_sidebar('sidebar-1') && (is_single() || is_page())) {
        $classes[] = 'has-sidebar';
    }
    if (is_front_page()) {
        $classes[] = 'is-front-page';
    }
    return $classes;
}
add_filter('body_class', 'moldp_body_classes');


// ============================================================
// 7. SECURITATE & CURĂȚENIE
// ============================================================

remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');

// Filtre de securitate pentru output
add_filter('the_title',   'esc_html');


// ============================================================
// 8. CÂMPURI META PERSONALIZATE (locuri pitorești)
// ============================================================

/**
 * Adaugă meta box pentru informații despre loc
 */
function moldp_add_location_meta_box() {
    add_meta_box(
        'moldp_location_info',
        esc_html__('📍 Informații despre loc', 'moldova-pitoreasca'),
        'moldp_location_meta_box_html',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'moldp_add_location_meta_box');

function moldp_location_meta_box_html($post) {
    wp_nonce_field('moldp_location_nonce', 'moldp_location_nonce_field');
    $location = get_post_meta($post->ID, '_moldp_location', true);
    $region   = get_post_meta($post->ID, '_moldp_region', true);
    $access   = get_post_meta($post->ID, '_moldp_access', true);
    $season   = get_post_meta($post->ID, '_moldp_season', true);
    ?>
    <table style="width:100%;border-collapse:collapse;font-size:12px;">
        <tr><td style="padding:4px 0;"><label><strong>Localitate:</strong></label></td></tr>
        <tr><td style="padding-bottom:8px;"><input type="text" name="moldp_location" value="<?php echo esc_attr($location); ?>" style="width:100%;" placeholder="ex. Trebujeni, Orhei"></td></tr>
        <tr><td><label><strong>Regiune:</strong></label></td></tr>
        <tr><td style="padding-bottom:8px;"><input type="text" name="moldp_region" value="<?php echo esc_attr($region); ?>" style="width:100%;" placeholder="ex. Raionul Orhei"></td></tr>
        <tr><td><label><strong>Acces:</strong></label></td></tr>
        <tr><td style="padding-bottom:8px;"><input type="text" name="moldp_access" value="<?php echo esc_attr($access); ?>" style="width:100%;" placeholder="ex. Auto + 30 min. pe jos"></td></tr>
        <tr><td><label><strong>Sezon recomandat:</strong></label></td></tr>
        <tr><td><input type="text" name="moldp_season" value="<?php echo esc_attr($season); ?>" style="width:100%;" placeholder="ex. Primăvară, Toamnă"></td></tr>
    </table>
    <?php
}

function moldp_save_location_meta($post_id) {
    if (!isset($_POST['moldp_location_nonce_field'])) return;
    if (!wp_verify_nonce($_POST['moldp_location_nonce_field'], 'moldp_location_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = ['moldp_location' => '_moldp_location', 'moldp_region' => '_moldp_region', 'moldp_access' => '_moldp_access', 'moldp_season' => '_moldp_season'];
    foreach ($fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$input]));
        }
    }
}
add_action('save_post', 'moldp_save_location_meta');


// ============================================================
// 9. FUNCȚIE HELPER — afișare info loc în single.php
// ============================================================

function moldp_get_location_info($post_id) {
    return [
        'location' => get_post_meta($post_id, '_moldp_location', true),
        'region'   => get_post_meta($post_id, '_moldp_region',   true),
        'access'   => get_post_meta($post_id, '_moldp_access',   true),
        'season'   => get_post_meta($post_id, '_moldp_season',   true),
    ];
}
