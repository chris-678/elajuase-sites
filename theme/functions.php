<?php
/**
 * Elajuase Atelier — custom gallery theme system (Stage A full build, 2026-12-20).
 * One system, two expressions: Elajuase (Atelier Light + Noir viewing room) and
 * Strip of Gaza (vermilion + Deco wordmark). Expression via option `ej_expression`.
 */
if (!defined('ABSPATH')) exit;

const EJ_THEME_VERSION = '1.0.1';

/* ---------- Site expression ---------- */
function ej_expression() {
    $e = get_option('ej_expression', 'elajuase');
    return $e === 'strip' ? 'strip' : 'elajuase';
}
function ej_is_strip() { return ej_expression() === 'strip'; }
function ej_site_name() { return ej_is_strip() ? 'Strip of Gaza' : 'Elajuase'; }
function ej_contact_email() {
    return get_option('ej_contact_email', ej_is_strip() ? 'info@stripofgaza.com' : 'info@elajuase.com');
}
function ej_sister() {
    return ej_is_strip()
        ? ['name' => 'Elajuase', 'url' => 'https://elajuase.com']
        : ['name' => 'Strip of Gaza', 'url' => 'https://stripofgaza.com'];
}
function ej_is_staging() {
    $u = home_url();
    return strpos($u, 'staging') !== false || strpos($u, 'preview') !== false;
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['primary' => __('Primary', 'elajuase-atelier')]);
    add_image_size('ej-400', 400, 0, false);
    add_image_size('ej-800', 800, 0, false);
    add_image_size('ej-1600', 1600, 0, false);
    add_image_size('ej-card', 800, 0, false);
    add_image_size('ej-stage', 1600, 0, false);
    add_image_size('ej-hero', 1600, 0, false);
    add_image_size('ej-portrait', 600, 600, true);
});

add_filter('body_class', function ($classes) {
    $classes[] = 'ej-expression-' . ej_expression();
    if (ej_is_strip()) $classes[] = 'strip';
    return $classes;
});

/* Artist taxonomy (the roster). */
add_action('init', function () {
    register_taxonomy('artist', ['product'], [
        'labels' => [
            'name' => 'Artists', 'singular_name' => 'Artist',
            'add_new_item' => 'Add artist', 'edit_item' => 'Edit artist',
            'all_items' => 'All artists', 'menu_name' => 'Artists',
        ],
        'public' => true, 'hierarchical' => false, 'show_admin_column' => true,
        'rewrite' => ['slug' => 'artists', 'with_front' => false],
        'show_in_rest' => true,
    ]);
});

/* Term meta: portrait + statement + facts, editable in Artists admin. */
add_action('artist_add_form_fields', 'ej_artist_term_fields');
add_action('artist_edit_form_fields', 'ej_artist_term_fields');
function ej_artist_term_fields($term) {
    $id = is_object($term) ? $term->term_id : 0;
    $portrait = $id ? (int) get_term_meta($id, 'ej_portrait_id', true) : 0;
    $statement = $id ? get_term_meta($id, 'ej_statement', true) : '';
    $facts = $id ? get_term_meta($id, 'ej_facts', true) : '';
    $short = $id ? get_term_meta($id, 'ej_bio_short', true) : '';
    ?>
    <div class="form-field"><label for="ej_portrait_id">Portrait photo (attachment ID)</label>
      <input name="ej_portrait_id" id="ej_portrait_id" type="number" value="<?php echo esc_attr($portrait ?: ''); ?>">
      <p>Leave empty for the elegant typographic treatment — never use a stock face.</p></div>
    <div class="form-field"><label for="ej_bio_short">One-line introduction</label>
      <input name="ej_bio_short" id="ej_bio_short" type="text" value="<?php echo esc_attr($short); ?>"></div>
    <div class="form-field"><label for="ej_statement">Artist statement / pull-quote</label>
      <textarea name="ej_statement" id="ej_statement" rows="3"><?php echo esc_textarea($statement); ?></textarea></div>
    <div class="form-field"><label for="ej_facts">Facts (one per line — training, exhibitions, collections)</label>
      <textarea name="ej_facts" id="ej_facts" rows="6"><?php echo esc_textarea($facts); ?></textarea></div>
    <?php
}
add_action('created_artist', 'ej_save_artist_term');
add_action('edited_artist', 'ej_save_artist_term');
function ej_save_artist_term($term_id) {
    if (!current_user_can('manage_categories')) return;
    if (isset($_POST['ej_portrait_id'])) update_term_meta($term_id, 'ej_portrait_id', (int) $_POST['ej_portrait_id']);
    if (isset($_POST['ej_bio_short'])) update_term_meta($term_id, 'ej_bio_short', sanitize_text_field(wp_unslash($_POST['ej_bio_short'])));
    if (isset($_POST['ej_statement'])) update_term_meta($term_id, 'ej_statement', sanitize_textarea_field(wp_unslash($_POST['ej_statement'])));
    if (isset($_POST['ej_facts'])) update_term_meta($term_id, 'ej_facts', sanitize_textarea_field(wp_unslash($_POST['ej_facts'])));
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('ej-main', get_template_directory_uri() . '/assets/css/main.css', [], EJ_THEME_VERSION);
    wp_enqueue_script('ej-main', get_template_directory_uri() . '/assets/js/main.js', [], EJ_THEME_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
    foreach (['fraunces-normal-400.woff2', 'archivo-normal-400.woff2'] as $f) {
        echo '<link rel="preload" href="' . esc_url(get_template_directory_uri() . '/assets/fonts/' . $f) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }
    if (!is_admin()) { wp_deregister_script('jquery'); }
}, 5);

add_filter('woocommerce_enqueue_styles', '__return_empty_array');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');

/* Sitemap stays enabled on staging (behind basic auth + noindex) so Stage B go-live inherits a working sitemap. */
add_filter('wp_sitemaps_enabled', '__return_true');
add_filter('wp_sitemaps_add_provider', function ($provider, $name) { return $name === 'users' ? false : $provider; }, 10, 2);
add_filter('robots_txt', function ($output) {
    if (strpos($output, 'wp-sitemap.xml') === false) {
        $output .= "\nSitemap: " . home_url('/wp-sitemap.xml') . "\n";
    }
    return $output;
});

/* Old-slug + legacy redirects (template residue URLs land somewhere dignified). */
add_action('template_redirect', function () {
    if (!is_404()) return;
    global $wp;
    $path = trim($wp->request, '/');
    $map = [
        'art-fairs-2' => '/exhibitions/', 'art-fairs' => '/exhibitions/',
        'previous-art-fairs' => '/exhibitions/', 'upcoming-art-fairs' => '/exhibitions/',
        'art-exhibition' => '/exhibitions/', 'art-exhibitions' => '/exhibitions/',
        'business-services' => '/restoration/', 'artist-management' => '/artists/',
        'shop' => '/art-gallery/', 'careers' => '/contact-us/', 'job-openings' => '/contact-us/',
        'reviews' => '/contact-us/', 'registration' => '/contact-us/',
        'updates' => '/journal/', 'news' => '/journal/', 'about-me' => '/about-us/',
        'contact' => '/contact-us/', 'muraina-oyelami' => '/artists/muraina-oyelami/',
    ];
    if (isset($map[$path])) { wp_safe_redirect(home_url($map[$path]), 301); exit; }
    $slug = basename($path);
    if ($slug) {
        $q = new WP_Query([
            'post_type' => ['product', 'page', 'post'], 'post_status' => 'publish',
            'posts_per_page' => 1, 'fields' => 'ids',
            'meta_query' => [['key' => '_wp_old_slug', 'value' => $slug]],
        ]);
        if ($q->have_posts()) { wp_safe_redirect(get_permalink($q->posts[0]), 301); exit; }
    }
});

/* ---------- Structured artwork fields ---------- */
const EJ_FIELDS = [
    '_ej_artist'       => ['Artist (display name — taxonomy is the roster)', 'text'],
    '_ej_year'         => ['Year', 'text'],
    '_ej_medium'       => ['Medium (e.g. Acrylic on canvas)', 'text'],
    '_ej_width_cm'     => ['Width (cm)', 'number'],
    '_ej_height_cm'    => ['Height (cm)', 'number'],
    '_ej_edition'      => ['Edition', 'text'],
    '_ej_framing'      => ['Framing', 'text'],
    '_ej_location'     => ['Location', 'text'],
    '_ej_price_mode'   => ['Price display', 'select:request,posted'],
    '_ej_availability' => ['Availability', 'select:available,reserved,sold'],
    '_ej_lane'         => ['Commerce lane', 'select:original,print'],
    '_ej_story'        => ['Story of this work', 'textarea'],
    '_ej_admin_notes'  => ['Admin notes (never shown to visitors — flags for the gallery)', 'textarea'],
];

add_action('add_meta_boxes', function () {
    add_meta_box('ej_artwork', 'Artwork wall label — fill once, the site does the rest', 'ej_artwork_box', 'product', 'normal', 'high');
});

function ej_artwork_box($post) {
    wp_nonce_field('ej_save_artwork', 'ej_nonce');
    echo '<style>.ej-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 22px}.ej-grid label{font-weight:600;display:block;margin-bottom:4px}.ej-grid input,.ej-grid select,.ej-grid textarea{width:100%}.ej-note{background:#fff8e5;border:1px solid #e5cf8a;padding:10px 12px;margin:12px 0}.ej-ok{background:#eef6ee;border:1px solid #b9d6b9;padding:10px 12px;margin:12px 0}@media(max-width:782px){.ej-grid{grid-template-columns:1fr}}</style>';
    echo '<p>One screen per painting. The wall label, gallery card, artwork page and share preview all generate from these fields — nothing to format. Dimensions in cm; inches are calculated for you.</p>';
    $thumb_id = get_post_thumbnail_id($post->ID);
    if ($thumb_id) {
        $meta = wp_get_attachment_metadata($thumb_id);
        $w = isset($meta['width']) ? (int) $meta['width'] : 0;
        $h = isset($meta['height']) ? (int) $meta['height'] : 0;
        $long = max($w, $h);
        if ($long && $long < 800) {
            echo '<div class="ej-note"><strong>Photo needs re-shooting:</strong> main image long edge is only ' . esc_html($long) . 'px — it will soften at large sizes. A straight-on photo of 1600px+ is ideal.</div>';
        } elseif ($long) {
            echo '<div class="ej-ok">Main image long edge is ' . esc_html($long) . 'px — good for large display.</div>';
        }
    }
    if ($thumb_id && get_post_meta($thumb_id, '_ej_enhanced_from', true)) {
        echo '<div class="ej-note"><strong>Enhanced from low-res source — re-photograph when possible.</strong> This presentation image is a non-generative derivative (Lanczos upscale, mild denoise and sharpening); the original photo is preserved untouched in the Media Library.</div>';
    }
    $notes = get_post_meta($post->ID, '_ej_admin_notes', true);
    if ($notes) echo '<div class="ej-note"><strong>Catalogue flags:</strong><br>' . nl2br(esc_html($notes)) . '</div>';
    echo '<div class="ej-grid">';
    foreach (EJ_FIELDS as $key => [$label, $type]) {
        $val = get_post_meta($post->ID, $key, true);
        if ($key === '_ej_price_mode' && $val === '') $val = 'request';
        if ($key === '_ej_availability' && $val === '') $val = 'available';
        if ($key === '_ej_lane' && $val === '') $val = 'original';
        echo '<div><label for="' . esc_attr($key) . '">' . esc_html($label) . '</label>';
        if (str_starts_with($type, 'select:')) {
            echo '<select id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">';
            foreach (explode(',', substr($type, 7)) as $opt) {
                $labels = ['request' => 'Price on request', 'posted' => 'Show posted price', 'available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold', 'original' => 'Original — inquire', 'print' => 'Print / edition — priced, buy online'];
                echo '<option value="' . esc_attr($opt) . '"' . selected($val, $opt, false) . '>' . esc_html($labels[$opt] ?? $opt) . '</option>';
            }
            echo '</select>';
        } elseif ($type === 'textarea') {
            echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="5">' . esc_textarea($val) . '</textarea>';
        } else {
            echo '<input id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" type="' . esc_attr($type) . '" step="any" value="' . esc_attr($val) . '">';
        }
        echo '</div>';
    }
    echo '</div>';
    echo '<p><strong>Photos:</strong> set the main photo as the product image (right column). Add detail / edge / signature views to the product gallery — they become the lightbox views automatically. <strong>Alt text:</strong> describe the painting briefly on each photo (Media Library).</p>';
}

add_action('save_post_product', function ($post_id) {
    if (!isset($_POST['ej_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ej_nonce'])), 'ej_save_artwork')) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    foreach (EJ_FIELDS as $key => [$label, $type]) {
        if (!isset($_POST[$key])) continue;
        $raw = wp_unslash($_POST[$key]);
        $val = $type === 'textarea' ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
        update_post_meta($post_id, $key, $val);
    }
});

/* ---------- Wall-label helpers ---------- */
function ej_meta($id, $key, $fallback = '') {
    $v = get_post_meta($id, $key, true);
    return $v !== '' && $v !== null ? $v : $fallback;
}
function ej_artist_term($id) {
    $terms = get_the_terms($id, 'artist');
    if ($terms && !is_wp_error($terms)) return $terms[0];
    return null;
}
function ej_artist($id) {
    $t = ej_artist_term($id);
    if ($t) return $t->name;
    $a = ej_meta($id, '_ej_artist');
    if ($a) return $a;
    $terms = get_the_terms($id, 'product_cat');
    if ($terms && !is_wp_error($terms)) {
        foreach ($terms as $t) { if (!in_array(strtolower($t->name), ['african art', 'painting', 'uncategorized'], true)) return $t->name; }
    }
    return ej_site_name() . ' artist';
}
function ej_dimensions($id) {
    $w = (float) ej_meta($id, '_ej_width_cm', 0); $h = (float) ej_meta($id, '_ej_height_cm', 0);
    if (!$w || !$h) return '';
    $fmt = fn($n) => rtrim(rtrim(number_format($n, 1), '0'), '.');
    return $fmt($w) . ' × ' . $fmt($h) . ' cm · ' . $fmt($w / 2.54) . ' × ' . $fmt($h / 2.54) . ' in';
}
function ej_price_display($id) {
    $mode = ej_meta($id, '_ej_price_mode', 'request');
    $avail = ej_meta($id, '_ej_availability', 'available');
    if ($avail === 'sold') return 'Sold';
    if ($avail === 'reserved') return 'Reserved';
    if ($mode === 'posted') {
        $p = get_post_meta($id, '_price', true);
        if ($p !== '' && (float) $p > 0) return wc_price((float) $p);
    }
    return 'Price on request';
}
function ej_avail_badge($id) {
    $avail = ej_meta($id, '_ej_availability', 'available');
    $map = ['available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold'];
    return '<span class="avail' . ($avail === 'sold' ? ' sold' : '') . '">' . esc_html($map[$avail] ?? 'Available') . '</span>';
}
function ej_label_html($id, $with_price = true) {
    $artist = ej_artist($id); $title = get_the_title($id); $year = ej_meta($id, '_ej_year');
    $medium = ej_meta($id, '_ej_medium');
    $out = '<span class="artist">' . esc_html($artist) . '</span><br><span class="title">' . esc_html($title) . ($year ? ', ' . esc_html($year) : '') . '</span>';
    if ($medium) $out .= '<br>' . esc_html($medium);
    $dims = ej_dimensions($id); if ($dims) $out .= '<br>' . esc_html($dims);
    if ($with_price) $out .= '<div class="price">' . wp_kses_post(ej_price_display($id)) . '</div>' . ej_avail_badge($id);
    return $out;
}

/* ---------- Images: responsive + WebP picture ---------- */
function ej_webp_url($url) {
    if (!$url) return '';
    $uploads = wp_upload_dir();
    if (strpos($url, $uploads['baseurl']) !== 0) return '';
    $path = $uploads['basedir'] . substr($url, strlen($uploads['baseurl']));
    return file_exists($path . '.webp') ? $url . '.webp' : '';
}
function ej_picture($attachment_id, $size = 'ej-800', $attrs = []) {
    if (!$attachment_id) return '';
    $alt = $attrs['alt'] ?? (get_post_meta($attachment_id, '_wp_attachment_image_alt', true) ?: '');
    $src = wp_get_attachment_image_src($attachment_id, $size);
    if (!$src) return '';
    $srcset_parts = []; $webp_parts = [];
    foreach (['ej-400' => 400, 'ej-800' => 800, 'ej-1600' => 1600] as $s => $w) {
        $u = wp_get_attachment_image_src($attachment_id, $s);
        if (!$u) continue;
        $srcset_parts[] = $u[0] . ' ' . $u[1] . 'w';
        $wp = ej_webp_url($u[0]);
        if ($wp) $webp_parts[] = $wp . ' ' . $u[1] . 'w';
    }
    $full = wp_get_attachment_image_src($attachment_id, 'full');
    if ($full && $full[1] > 1600) {
        $srcset_parts[] = $full[0] . ' ' . $full[1] . 'w';
        $wp = ej_webp_url($full[0]);
        if ($wp) $webp_parts[] = $wp . ' ' . $full[1] . 'w';
    }
    $sizes = $attrs['sizes'] ?? '(max-width: 700px) 92vw, (max-width: 1100px) 55vw, 800px';
    $loading = $attrs['loading'] ?? 'lazy';
    $extra = '';
    if (!empty($attrs['fetchpriority'])) $extra .= ' fetchpriority="' . esc_attr($attrs['fetchpriority']) . '"';
    if (!empty($attrs['id'])) $extra .= ' id="' . esc_attr($attrs['id']) . '"';
    if (!empty($attrs['class'])) $extra .= ' class="' . esc_attr($attrs['class']) . '"';
    $img = '<img src="' . esc_url($src[0]) . '"'
        . ($srcset_parts ? ' srcset="' . esc_attr(implode(', ', $srcset_parts)) . '" sizes="' . esc_attr($sizes) . '"' : '')
        . ' width="' . esc_attr($src[1]) . '" height="' . esc_attr($src[2]) . '"'
        . ' alt="' . esc_attr($alt) . '" loading="' . esc_attr($loading) . '" decoding="async"' . $extra . '>';
    if ($webp_parts) {
        return '<picture><source type="image/webp" srcset="' . esc_attr(implode(', ', $webp_parts)) . '" sizes="' . esc_attr($sizes) . '">' . $img . '</picture>';
    }
    return $img;
}
function ej_img($id, $size = 'ej-800', $attrs = []) {
    $tid = get_post_thumbnail_id($id);
    if (!$tid) return '';
    if (empty($attrs['alt'])) {
        $alt = get_post_meta($tid, '_wp_attachment_image_alt', true);
        $attrs['alt'] = $alt ?: (get_the_title($id) . ' by ' . ej_artist($id));
    }
    return ej_picture($tid, $size, $attrs);
}
function ej_work_card($id, $view_text = 'View the work') {
    $out = '<article class="work rv"><a href="' . esc_url(get_permalink($id)) . '"><div class="mat">' . ej_img($id, 'ej-800') . '</div></a>';
    $out .= '<div class="label">' . ej_label_html($id) . '</div>';
    $out .= '<a class="view" href="' . esc_url(get_permalink($id)) . '">' . esc_html($view_text) . ' →</a></article>';
    return $out;
}

/* Artist portrait or typographic monogram (never a stock face). */
function ej_artist_visual($term, $size = 'ej-portrait') {
    $pid = (int) get_term_meta($term->term_id, 'ej_portrait_id', true);
    if ($pid) {
        return '<div class="artist-photo">' . ej_picture($pid, $size, ['alt' => 'Portrait of ' . $term->name, 'sizes' => '300px']) . '</div>';
    }
    $initials = '';
    foreach (preg_split('/\s+/', $term->name) as $w) { $initials .= mb_strtoupper(mb_substr($w, 0, 1)); }
    return '<div class="artist-mono" aria-hidden="true"><span>' . esc_html($initials) . '</span></div>';
}
function ej_roster() {
    $terms = get_terms(['taxonomy' => 'artist', 'hide_empty' => true, 'orderby' => 'name']);
    return is_wp_error($terms) ? [] : $terms;
}

/* ---------- SEO / OG / schema ---------- */
function ej_meta_description() {
    if (is_front_page()) {
        $d = get_option('ej_meta_description', '');
        if ($d) return $d;
    }
    if (is_singular('product')) {
        $id = get_the_ID();
        $bits = [ej_artist($id) . ' — ' . get_the_title($id)];
        if (ej_meta($id, '_ej_year')) $bits[] = ej_meta($id, '_ej_year');
        if (ej_meta($id, '_ej_medium')) $bits[] = ej_meta($id, '_ej_medium');
        if (ej_dimensions($id)) $bits[] = ej_dimensions($id);
        $bits[] = 'Original artwork at ' . ej_site_name() . '. ' . wp_strip_all_tags(ej_price_display($id)) . '.';
        return implode('. ', $bits);
    }
    if (is_tax('artist')) {
        $t = get_queried_object();
        $short = get_term_meta($t->term_id, 'ej_bio_short', true);
        return $t->name . ' — works at ' . ej_site_name() . '.' . ($short ? ' ' . $short : '');
    }
    if (is_singular()) {
        $d = get_post_meta(get_the_ID(), '_ej_meta_desc', true);
        if ($d) return $d;
        $ex = get_the_excerpt();
        if ($ex) return wp_trim_words(wp_strip_all_tags($ex), 30);
    }
    $d = get_option('ej_meta_description', '');
    if ($d) return $d;
    return ej_is_strip()
        ? 'Strip of Gaza presents contemporary West African art — seven painters, original works, exhibitions and fairs from Basel to Toronto. Inquire direct from the gallery.'
        : 'Elajuase is a studio gallery for contemporary Nigerian art — original paintings by Adubi Makinde, John Ogbeta and Kingsley Obasi, plus restoration and commissions in St. Catharines, Canada.';
}
function ej_og_image() {
    if (is_singular('product')) {
        $tid = get_post_thumbnail_id(get_the_ID());
        if ($tid) { $s = wp_get_attachment_image_src($tid, 'ej-1600'); if ($s) return $s[0]; }
    }
    if (is_tax('artist')) {
        $t = get_queried_object();
        $pid = (int) get_term_meta($t->term_id, 'ej_portrait_id', true);
        if ($pid) { $s = wp_get_attachment_image_src($pid, 'ej-800'); if ($s) return $s[0]; }
    }
    $oid = (int) get_option('ej_og_image_id', 0);
    if ($oid) { $s = wp_get_attachment_image_src($oid, 'full'); if ($s) return $s[0]; }
    return '';
}
add_filter('pre_get_document_title', function ($title) {
    if (is_front_page()) {
        return ej_is_strip()
            ? 'Strip of Gaza — Contemporary West African Art | Seven Painters'
            : 'Elajuase — Contemporary Nigerian Art | Studio Gallery, St. Catharines';
    }
    if (is_singular('product')) {
        return get_the_title() . ' by ' . ej_artist(get_the_ID()) . ' | ' . ej_site_name();
    }
    if (is_tax('artist')) {
        return get_queried_object()->name . ' — Artist | ' . ej_site_name();
    }
    return $title;
});
add_action('wp_head', function () {
    $desc = ej_meta_description();
    $og_img = ej_og_image();
    $url = is_singular() || is_tax() ? get_permalink(get_queried_object_id()) : home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
    if (is_front_page()) $url = home_url('/');
    $title = wp_get_document_title();
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(ej_site_name()) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular('product') ? 'product' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    if ($og_img) echo '<meta property="og:image" content="' . esc_url($og_img) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    if ($og_img) echo '<meta name="twitter:image" content="' . esc_url($og_img) . '">' . "\n";
    if (is_singular('product')) {
        $id = get_the_ID();
        $schema = [
            '@context' => 'https://schema.org', '@type' => 'VisualArtwork',
            'name' => get_the_title($id),
            'creator' => ['@type' => 'Person', 'name' => ej_artist($id)],
            'artform' => 'Painting', 'url' => get_permalink($id),
            'description' => $desc,
        ];
        if (ej_meta($id, '_ej_medium')) $schema['artMedium'] = ej_meta($id, '_ej_medium');
        if (ej_meta($id, '_ej_year')) $schema['dateCreated'] = ej_meta($id, '_ej_year');
        $w = (float) ej_meta($id, '_ej_width_cm', 0); $h = (float) ej_meta($id, '_ej_height_cm', 0);
        if ($w) $schema['width'] = ['@type' => 'QuantitativeValue', 'value' => $w, 'unitCode' => 'CMT'];
        if ($h) $schema['height'] = ['@type' => 'QuantitativeValue', 'value' => $h, 'unitCode' => 'CMT'];
        if ($og_img) $schema['image'] = $og_img;
        $avail = ej_meta($id, '_ej_availability', 'available');
        $offer = ['@type' => 'Offer', 'availability' => $avail === 'sold' ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock', 'url' => get_permalink($id)];
        if (ej_meta($id, '_ej_price_mode', 'request') === 'posted' && (float) get_post_meta($id, '_price', true) > 0) {
            $offer['price'] = (string) get_post_meta($id, '_price', true);
            $offer['priceCurrency'] = get_woocommerce_currency();
        }
        $schema['offers'] = $offer;
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    } elseif (is_front_page()) {
        $schema = [
            '@context' => 'https://schema.org', '@type' => 'ArtGallery',
            'name' => ej_site_name(), 'url' => home_url('/'), 'description' => $desc,
            'email' => ej_contact_email(),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => '21 Duke Street', 'addressLocality' => 'St. Catharines', 'addressRegion' => 'ON', 'postalCode' => 'L2R 5W1', 'addressCountry' => 'CA'],
        ];
        if ($og_img) $schema['image'] = $og_img;
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    }
}, 5);

/* ---------- Inquiry / contact forms ---------- */
/* Branded mail identity: gallery mail sends as the gallery, never "WordPress". */
add_filter('wp_mail_from', function () { return ej_contact_email(); });
add_filter('wp_mail_from_name', function () { return ej_site_name(); });
add_action('admin_post_nopriv_ej_inquiry', 'ej_handle_inquiry');
add_action('admin_post_ej_inquiry', 'ej_handle_inquiry');
function ej_handle_inquiry() {
    $pid = isset($_POST['ej_product']) ? (int) $_POST['ej_product'] : 0;
    $kind = isset($_POST['ej_kind']) ? sanitize_text_field(wp_unslash($_POST['ej_kind'])) : 'artwork';
    $back = isset($_POST['ej_back']) ? esc_url_raw(wp_unslash($_POST['ej_back'])) : ($pid ? get_permalink($pid) : home_url('/contact-us/'));
    if (strpos($back, home_url()) !== 0) $back = home_url('/contact-us/');
    $anchor = $kind === 'artwork' ? '#inquire' : '#contact-form';
    if (!isset($_POST['ej_inq_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ej_inq_nonce'])), 'ej_inquiry')) {
        wp_safe_redirect(add_query_arg('inquiry', 'error', $back) . $anchor); exit;
    }
    if (!empty($_POST['ej_website'])) { wp_safe_redirect(add_query_arg('inquiry', 'sent', $back) . $anchor); exit; }
    $name = sanitize_text_field(wp_unslash($_POST['ej_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['ej_email'] ?? ''));
    $msg = sanitize_textarea_field(wp_unslash($_POST['ej_message'] ?? ''));
    $offer = sanitize_text_field(wp_unslash($_POST['ej_offer'] ?? ''));
    $subject_extra = sanitize_text_field(wp_unslash($_POST['ej_subject'] ?? ''));
    if (!$name || !is_email($email) || !$msg) {
        wp_safe_redirect(add_query_arg('inquiry', 'error', $back) . $anchor); exit;
    }
    $site = ej_site_name();
    if ($pid) {
        $title = get_the_title($pid);
        $subject = 'Artwork inquiry: ' . $title;
        $body = "Artwork inquiry — {$title} by " . ej_artist($pid) . "\n" . get_permalink($pid) . "\n";
    } else {
        $labels = ['contact' => 'Gallery inquiry', 'restoration' => 'Restoration inquiry', 'visit' => 'Studio visit request', 'prints' => 'Prints & editions interest', 'commission' => 'Commission inquiry'];
        $subject = ($labels[$kind] ?? 'Gallery inquiry') . ($subject_extra ? ': ' . $subject_extra : '');
        $body = $subject . " — via the {$site} website\n";
    }
    $body .= "\nName: {$name}\nEmail: {$email}\n" . ($offer ? "Offer / budget note: {$offer}\n" : '') .
        "\nMessage:\n{$msg}\n\n— Sent from the {$site} website. Reply directly to this email to reach the sender.";
    $sent = wp_mail(ej_contact_email(), $subject, $body, ['Reply-To: ' . $name . ' <' . $email . '>']);
    wp_safe_redirect(add_query_arg('inquiry', $sent ? 'sent' : 'error', $back) . $anchor); exit;
}
function ej_inquiry_form($kind = 'contact', $product_id = 0) {
    $inquiry = isset($_GET['inquiry']) ? sanitize_text_field(wp_unslash($_GET['inquiry'])) : '';
    $id_suffix = $product_id ? '-' . $product_id : '';
    ?>
    <?php if ($inquiry === 'sent') : ?><div class="sent" role="status">Thank you — your message is with the gallery. We reply within 2 working days.</div><?php endif; ?>
    <?php if ($inquiry === 'error') : ?><div class="err" role="alert">Something was missing — please check your name, email and message, then send again.</div><?php endif; ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="ej_inquiry">
      <input type="hidden" name="ej_product" value="<?php echo esc_attr($product_id); ?>">
      <input type="hidden" name="ej_kind" value="<?php echo esc_attr($kind); ?>">
      <input type="hidden" name="ej_back" value="<?php echo esc_url(get_permalink() ?: home_url('/contact-us/')); ?>">
      <?php wp_nonce_field('ej_inquiry', 'ej_inq_nonce'); ?>
      <div class="hp"><label>Leave blank<input type="text" name="ej_website" tabindex="-1" autocomplete="off"></label></div>
      <label for="ej_name<?php echo esc_attr($id_suffix); ?>">Your name</label>
      <input id="ej_name<?php echo esc_attr($id_suffix); ?>" name="ej_name" type="text" required autocomplete="name">
      <label for="ej_email<?php echo esc_attr($id_suffix); ?>">Email</label>
      <input id="ej_email<?php echo esc_attr($id_suffix); ?>" name="ej_email" type="email" required autocomplete="email">
      <?php if ($kind === 'contact') : ?>
      <label for="ej_subject">Subject</label>
      <select id="ej_subject" name="ej_subject">
        <option>General inquiry</option><option>Studio visit by appointment</option>
        <option>Restoration</option><option>Commission</option><option>Press / exhibitions</option>
      </select>
      <?php elseif ($kind === 'artwork') : ?>
      <label for="ej_offer">Offer or budget note (optional)</label>
      <input id="ej_offer" name="ej_offer" type="text">
      <?php endif; ?>
      <label for="ej_message<?php echo esc_attr($id_suffix); ?>">Message</label>
      <textarea id="ej_message<?php echo esc_attr($id_suffix); ?>" name="ej_message" required<?php echo $product_id ? ' placeholder="I am interested in ' . esc_attr(get_the_title($product_id)) . '…"' : ''; ?>></textarea>
      <p style="margin-top:20px"><button type="submit" class="btn solid"><?php echo $kind === 'artwork' ? 'Send inquiry' : 'Send message'; ?></button></p>
    </form>
    <?php
}

/* Viewing-room helpers. */
function ej_viewing_room_end() {
    $d = get_option('ej_viewing_room_end', '');
    if (!$d) { $d = date('Y-m-d', strtotime('+10 days')); }
    return $d;
}
function ej_viewing_works($limit = 6) {
    $slugs = array_filter(array_map('trim', explode(',', (string) get_option('ej_room_slugs', ''))));
    $works = [];
    foreach ($slugs as $s) { $p = get_page_by_path($s, OBJECT, 'product'); if ($p) $works[] = $p; }
    if (count($works) < $limit) {
        $q = new WP_Query(['post_type' => 'product', 'posts_per_page' => $limit, 'meta_key' => '_ej_viewing', 'meta_value' => '1']);
        foreach ($q->posts as $p) { if (!in_array($p->ID, array_column($works, 'ID'), true)) $works[] = $p; }
    }
    return array_slice($works, 0, $limit);
}
function ej_featured_works($limit = 3) {
    $slugs = array_filter(array_map('trim', explode(',', (string) get_option('ej_featured_slugs', ''))));
    $works = [];
    foreach ($slugs as $s) { $p = get_page_by_path($s, OBJECT, 'product'); if ($p) $works[] = $p; }
    if (count($works) < $limit) {
        $q = new WP_Query(['post_type' => 'product', 'posts_per_page' => $limit, 'orderby' => 'date', 'order' => 'DESC']);
        foreach ($q->posts as $p) { if (!in_array($p->ID, array_column($works, 'ID'), true)) $works[] = $p; if (count($works) >= $limit) break; }
    }
    return array_slice($works, 0, $limit);
}
function ej_editor_note($text) {
    if (!current_user_can('edit_pages')) return;
    echo '<div class="editor-note" role="note"><strong>Editor note (visible only when signed in):</strong> ' . esc_html($text) . '</div>';
}
