# 🏔️ Moldova Pitorească — Temă WordPress

> **Lucrare de Laborator Nr. 3** — Dezvoltarea unei teme WordPress  
> **Disciplina:** Tehnologii Web / Sisteme de Gestionare a Conținutului  
> **Universitatea de Stat din Moldova, Facultatea de Matematică și Informatică

---

## 📋 Cuprins

- [Descrierea lucrării](#descrierea-lucrării)
- [Instrucțiuni de instalare](#instrucțiuni-de-instalare)
- [Structura temei](#structura-temei)
- [Documentație tehnică](#documentație-tehnică)
- [Exemple de utilizare](#exemple-de-utilizare)
- [Răspunsuri la întrebările de control](#răspunsuri-la-întrebările-de-control)
- [Concluzii](#concluzii)
- [Surse utilizate](#surse-utilizate)

---

## 📖 Descrierea lucrării

**Moldova Pitorească** este o temă WordPress în stil muzeu-editorial, creată pentru prezentarea locurilor pitorești ale Republicii Moldova. Design-ul este inspirat din revistele geografice de lux (National Geographic, Condé Nast Traveler) și muzeele de artă moderne.

### Paleta cromatică — inspirată din Moldova

| Culoare | Hex | Inspirație |
|---------|-----|-----------|
| `--col-earth`  | `#2C1A0E` | Pământul moldovenesc |
| `--col-wine`   | `#6B1F2A` | Vinul roșu de Purcari |
| `--col-gold`   | `#C8922A` | Aurul viei toamna |
| `--col-cream`  | `#F5F0E8` | Pergament vechi |
| `--col-forest` | `#3A5F3A` | Codrul Moldovei |

### Tipografie editorială

- **Cormorant Garamond** — titluri display, stil muzeu de artă
- **EB Garamond** — corp de text, lecturabilitate maximă
- **Montserrat** — interfață, etichete, meta-date

### Caracteristici distinctive

| Feature | Descriere |
|---------|-----------|
| 🎬 Hero fullscreen | Video/imagine cu animații de intrare |
| 📜 Header transparent | Devine opac la scroll cu blur |
| 📊 Bară de progres | Progresul lecturii în timp real |
| 🃏 Grid tip revistă | Postarea principală + 2 secundare |
| 🔢 Counter animat | Statistici cu numărare animată |
| 🌊 Reveal la scroll | Elemente apar la defilare |
| 🃏 Tilt card | Efect 3D subtil la hover |
| 📍 Meta box locuri | Câmpuri pentru localitate, regiune, acces, sezon |
| 🏷️ Banda regiuni | Navigare vizuală pe regiuni/categorii |

---

## 🚀 Instrucțiuni de instalare

### Cerințe

- PHP >= 7.4
- WordPress >= 5.8
- Server local: [LocalWP](https://localwp.com/), XAMPP, MAMP

### Pasul 1 — Clonare

```bash
git clone https://github.com/student-usm/moldova-pitoreasca.git
```

### Pasul 2 — Copiere în WordPress

```bash
# Linux/Mac
cp -r moldova-theme/ /var/www/html/wordpress/wp-content/themes/

# Windows (XAMPP)
# Copiați folderul în: C:\xampp\htdocs\wordpress\wp-content\themes\
```

### Pasul 3 — Activare mod debug (recomandat)

În `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### Pasul 4 — Activare temă

1. `wp-admin` → **Appearance → Themes**
2. Găsește **Moldova Pitorească** → **Activate**

### Pasul 5 — Configurare recomandată

```
Appearance → Menus          → Creează meniu și asignează la "Meniu Principal"
Settings → Reading          → Posts per page: 5
Settings → Media            → Dimensiuni: Large 1200×675
Appearance → Customize      → Logo, titlu site, descriere
```

### Pasul 6 — Categorii recomandate pentru blog Moldova

Creează categoriile:
- `orheiul-vechi` — Orheiul Vechi
- `podgorii` — Podgoriile Moldovei
- `manastiri` — Mănăstiri și Schituri
- `cetati` — Cetăți
- `nistrul` — Nistrul
- `codrul` — Codrul Moldovei
- `sate` — Sate tradiționale
- `cultura` — Muzee & Cultură

---

## 🗂️ Structura temei

```
moldova-theme/
├── style.css           # Metadate + ~900 linii CSS editorial
├── index.php           # Homepage: hero + grid revistă + 5 postări
├── header.php          # Header transparent/sticky + hero secțiune
├── footer.php          # Footer editorial cu 4 coloane
├── sidebar.php         # Sidebar cu search, postări recente, categorii
├── single.php          # Articol: hero full + meta bar + info box loc
├── page.php            # Pagini statice
├── archive.php         # Arhive cu hero section
├── comments.php        # Comentarii stil editorial + formular
├── functions.php       # Setup temă + meta box locuri + breadcrumbs
├── screenshot.png      # Previzualizare 1200×900px
└── js/
    └── main.js         # Animații, header scroll, reveal, counter
```

### Ierarhia șabloanelor

```
Pagina principală  ─→  header.php (cu hero)  ─→  index.php
Postare individuală ─→  single.php
Pagini statice     ─→  page.php
Arhive             ─→  archive.php
Fallback           ─→  index.php
```

---

## 📚 Documentație tehnică

### style.css — Sistem de variabile CSS

Toate culorile, fonturile și spațierile sunt definite ca variabile CSS:

```css
:root {
  --col-wine:    #6B1F2A;   /* vin roșu de Purcari */
  --col-gold:    #C8922A;   /* aurul viei toamna */
  --col-cream:   #F5F0E8;   /* pergament vechi */
  --col-earth:   #2C1A0E;   /* pământ moldovenesc */

  --font-display: 'Cormorant Garamond', Georgia, serif;
  --font-body:    'EB Garamond', Georgia, serif;
  --font-ui:      'Montserrat', sans-serif;
}
```

---

### functions.php — Funcții cheie

#### 1. Configurare imagini personalizate

```php
function moldp_theme_setup() {
    add_theme_support('post-thumbnails');

    // Dimensiuni speciale pentru blog de turism
    add_image_size('moldp-hero',   1920, 900,  true); // hero fullscreen
    add_image_size('moldp-card',    600, 400,  true); // carduri grid
    add_image_size('moldp-square',  400, 400,  true); // widget sidebar
}
add_action('after_setup_theme', 'moldp_theme_setup');
```

#### 2. Încărcare stiluri cu `wp_enqueue_style()`

```php
function moldp_enqueue_scripts() {
    // Stilul principal — versiunea din metadatele temei
    wp_enqueue_style(
        'moldova-pitoreasca-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    // Google Fonts — fonturi editoriale
    wp_enqueue_style(
        'moldp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Montserrat:wght@400;600&family=EB+Garamond:ital,wght@0,400;1,400&display=swap',
        [],
        null  // null = fără versiune (Google gestionează cache-ul)
    );

    // Script-ul temei — în footer
    wp_enqueue_script(
        'moldova-pitoreasca-main',
        get_template_directory_uri() . '/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true  // în footer = performanță mai bună
    );
}
add_action('wp_enqueue_scripts', 'moldp_enqueue_scripts');
```

#### 3. Meta box personalizat — date despre loc

O particularitate unică a acestei teme: câmpuri meta specializate pentru blogul de turism:

```php
function moldp_add_location_meta_box() {
    add_meta_box(
        'moldp_location_info',
        '📍 Informații despre loc',
        'moldp_location_meta_box_html',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'moldp_add_location_meta_box');
```

Câmpurile disponibile în panoul de editare al fiecărui articol:
- **Localitate** — ex. "Trebujeni, Orhei"
- **Regiune** — ex. "Raionul Orhei"
- **Acces** — ex. "Auto + 30 min. pe jos"
- **Sezon recomandat** — ex. "Primăvară, Toamnă"

---

### header.php — Header transparent adaptat

Antetul este transparent pe pagina principală și se transformă în solid la scroll:

```php
<header id="site-header"
  class="<?php echo (is_front_page() || is_single()) ? 'transparent' : 'scrolled'; ?>">
```

JavaScript detectează scroll-ul și adaugă clasa `scrolled`:
```javascript
window.addEventListener('scroll', function() {
    if (window.scrollY > 60) {
        header.classList.add('scrolled');
    } else {
        header.classList.add('transparent');
    }
});
```

---

### index.php — Grid revistă cu WP_Query

Primele 3 postări sunt afișate în format "featured grid" (o mare + 2 mici), restul în grid 3 coloane:

```php
$main_query = new WP_Query([
    'posts_per_page' => 5,
    'paged'          => $paged,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

// Prima postare → card mare
$main_query->the_post();
// A doua și a treia → carduri mici în dreapta
for ($i = 0; $i < 2 && $main_query->have_posts(); $i++) { ... }
// Restul → grid 3 coloane
while ($main_query->have_posts()) { ... }
```

---

### js/main.js — Animații interactive

```javascript
// Reveal la scroll cu IntersectionObserver
const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// Efect tilt 3D pe carduri
card.addEventListener('mousemove', function(e) {
    const x = (e.clientX - rect.left) / rect.width - 0.5;
    const y = (e.clientY - rect.top)  / rect.height - 0.5;
    card.style.transform =
        `translateY(-6px) perspective(600px) rotateX(${-y*3}deg) rotateY(${x*3}deg)`;
});
```

---

## 💡 Exemple de utilizare

### Creare articol pentru un loc pitoresc

1. Mergi la **Posts → Add New**
2. Titlu: *"Orheiul Vechi — Cetatea din stâncă"*
3. Completează conținutul cu descrierea locului
4. Adaugă **Imaginea reprezentativă** (recomandată: min. 1920×900px)
5. Selectează **Categoria**: ex. *Orheiul Vechi*
6. Adaugă **Etichete**: *rupestru, mănăstire, Orhei, natură*
7. În sidebar-ul din dreapta, completează **📍 Informații despre loc**:
   - Localitate: Trebujeni, Orhei
   - Regiune: Raionul Orhei
   - Acces: Auto din Chișinău (50km) + 30 min. drumeție
   - Sezon: Primăvară, Vară, Toamnă
8. Publish!

### Utilizare shortcode galerie WordPress

În conținutul articolului:
```
[gallery ids="1,2,3,4,5" columns="3" size="moldp-card"]
```

### Adăugare widget în sidebar

1. **Appearance → Widgets**
2. Drag widget-ul dorit în **Sidebar Principal**
3. Widgeturi recomandate: *Recent Posts, Categories, Tag Cloud, Search*

---

## ❓ Răspunsuri la întrebările de control

### 1. Care sunt cele două fișiere obligatorii pentru orice temă WordPress?

**`style.css`** și **`index.php`** sunt obligatorii.

`style.css` trebuie să conțină blocul de metadate al temei — fără el WordPress nu recunoaște tema:
```css
/*
Theme Name: Moldova Pitorească
Author: Student USM
Version: 1.0.0
Text Domain: moldova-pitoreasca
*/
```

`index.php` este șablonul fallback — ultimul din ierarhia de șabloane, utilizat când nu există un fișier mai specific.

---

### 2. Cum se includ părțile comune ale șabloanelor (header, footer, sidebar)?

Prin funcții WordPress specializate:

```php
get_header();        // include header.php
get_footer();        // include footer.php
get_sidebar();       // include sidebar.php
get_sidebar('left'); // include sidebar-left.php (alternativ)
```

**Avantaje față de `include()` PHP simplu:**
- Respectă ierarhia WordPress (child theme poate suprascrie)
- Declanșează hook-uri: `get_header`, `get_footer`, `get_sidebar`
- Suportă parametrii pentru versiuni alternative

---

### 3. Care este diferența dintre `index.php`, `single.php` și `page.php`?

| Fișier | Utilizat pentru | Conținut tipic în tema Moldova |
|--------|-----------------|-------------------------------|
| `index.php` | Fallback + homepage blog | Hero fullscreen, grid revistă, ultimele 5 locuri |
| `single.php` | Postare individuală (loc pitoresc) | Hero articol, meta bar, info box loc, comentarii |
| `page.php` | Pagini statice (Despre, Contact) | Layout simplu, fără dată/categorie |

Ierarhia verificată de WordPress:
```
Postare:  single-post-{slug}.php → single.php → index.php
Pagină:   page-{slug}.php → page-{id}.php → page.php → index.php
```

---

### 4. Care este rolul fișierului `functions.php` într-o temă?

`functions.php` este **"plugin-ul implicit" al temei** — se încarcă automat la fiecare cerere WordPress. Activ doar cât tema este activă.

**Rolurile în tema Moldova Pitorească:**

1. **Configurare temă** — `add_theme_support()` pentru thumbnail, html5, custom-logo
2. **Dimensiuni imagini** — `add_image_size()` pentru 5 formate foto specifice
3. **Stiluri & scripturi** — `wp_enqueue_style()` și `wp_enqueue_script()`
4. **Meniuri** — `register_nav_menus()` pentru primary și footer
5. **Widgeturi** — `register_sidebar()` pentru sidebar-1
6. **Breadcrumbs** — funcție `moldp_breadcrumbs()` personalizată
7. **Meta box** — câmpuri `_moldp_location`, `_moldp_region`, `_moldp_access`, `_moldp_season`
8. **Securitate** — `remove_action('wp_head', 'wp_generator')` etc.

---

## 🏁 Concluzii

Prin realizarea temei **Moldova Pitorească** am demonstrat că WordPress permite crearea unor experiențe vizuale de nivel editorial profesional, potrivite pentru un blog de turism/muzeu digital.

Aspectele cheie învățate:
- Ierarhia șabloanelor WordPress permite o flexibilitate maximă fără a modifica nucleul CMS
- `functions.php` este central — controlează tot comportamentul temei
- `wp_enqueue_style()` și `wp_enqueue_script()` sunt **singura metodă corectă** de a include stiluri/scripturi
- Câmpurile meta personalizate (`add_meta_box`) permit extinderea WordPress pentru cazuri specifice (blog de turism, muzeu etc.)
- CSS custom properties (variabile) și JavaScript modern (IntersectionObserver) creează experiențe interactive fără dependențe externe

**Link repository Git:** https://github.com/student-usm/moldova-pitoreasca-lab3

---

## 📎 Surse utilizate

1. WordPress.org — Theme Developer Handbook: https://developer.wordpress.org/themes/
2. WordPress.org — Template Hierarchy: https://developer.wordpress.org/themes/basics/template-hierarchy/
3. WordPress.org — The Loop: https://developer.wordpress.org/themes/basics/the-loop/
4. WordPress.org — add_image_size(): https://developer.wordpress.org/reference/functions/add_image_size/
5. WordPress.org — add_meta_box(): https://developer.wordpress.org/reference/functions/add_meta_box/
6. WordPress.org — wp_enqueue_style(): https://developer.wordpress.org/reference/functions/wp_enqueue_style/
7. WordPress.org — register_nav_menus(): https://developer.wordpress.org/reference/functions/register_nav_menus/
8. WordPress.org — wp_list_comments(): https://developer.wordpress.org/reference/functions/wp_list_comments/
9. MDN Web Docs — IntersectionObserver API: https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API
10. MDN Web Docs — CSS Custom Properties: https://developer.mozilla.org/en-US/docs/Web/CSS/Using_CSS_custom_properties
11. Google Fonts — Cormorant Garamond: https://fonts.google.com/specimen/Cormorant+Garamond
12. Smashing Magazine — WordPress Theme Development: https://www.smashingmagazine.com/2017/02/a-guide-to-wordpress-theme-development/
13. WPBeginner — WordPress Custom Meta Boxes: https://www.wpbeginner.com/wp-tutorials/how-to-add-custom-meta-boxes-in-wordpress-post-editor/
14. CSS-Tricks — A Complete Guide to Flexbox: https://css-tricks.com/snippets/css/a-guide-to-flexbox/
15. CSS-Tricks — A Complete Guide to Grid: https://css-tricks.com/snippets/css/complete-guide-grid/
16. Kinsta — WordPress Template Hierarchy: https://kinsta.com/blog/wordpress-template-hierarchy/
17. Descriptio Moldaviae — Dimitrie Cantemir (sursă de inspirație pentru conținut)

---

*Temă realizată pentru Lucrarea de Laborator Nr. 3 — Dezvoltarea unei teme WordPress simple  
Universitatea de Stat din Moldova, Facultatea de Matematică și Informatică, 2025*
