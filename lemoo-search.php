<?php
/**
 * Plugin Name: Lemoo Search
 * Description: Professional live search for WooCommerce with Persian language support.
 * Version:     3.1.0
 * Author:      Vahid ZMP
 * Author URI:  https://lemooshop.ir
 * Text Domain: lemoo-search
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) exit;

define('LEMOO_VERSION', '3.1.0');
define('LEMOO_PATH', plugin_dir_path(__FILE__));
define('LEMOO_URL', plugin_dir_url(__FILE__));

// WooCommerce check (optional since 3.1.0 — only needed for product search)
add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-warning"><p>'
                . esc_html__('Lemoo Search: WooCommerce is not installed — search will only work on posts and pages.', 'lemoo-search')
                . '</p></div>';
        });
    }
});

// Settings link on Plugins page
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $settings_link = '<a href="' . esc_url(admin_url('admin.php?page=lemoo-search')) . '">'
        . esc_html__('Settings', 'lemoo-search') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
});

// Load settings page
if (file_exists(LEMOO_PATH . 'settings-page.php')) {
    require_once LEMOO_PATH . 'settings-page.php';
}

// Get a setting
function lemoo_get_option($key, $default = '') {
    $options = get_option('lemoo_settings', []);
    return isset($options[$key]) && $options[$key] !== '' ? $options[$key] : $default;
}

// Register empty handles for inline assets
add_action('wp_enqueue_scripts', function () {
    wp_register_style('lemoo-search', false);
    wp_register_script('lemoo-search', false, [], LEMOO_VERSION, true);

    // If the shortcode is present in the main post content, enqueue early
    // so that CSS is printed in <head>.
    global $post;
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'lemoo_search')) {
        lemoo_enqueue_assets();
    }
});

// Enqueue handles and attach inline CSS/JS (runs only once per request)
function lemoo_enqueue_assets() {
    static $done = false;
    if ($done) return;
    $done = true;

    wp_enqueue_style('lemoo-search');
    wp_enqueue_script('lemoo-search');

    wp_add_inline_style('lemoo-search', lemoo_build_css());
    wp_add_inline_script('lemoo-search', lemoo_build_js());
}

// Build inline CSS from settings
function lemoo_build_css() {
    $primary     = lemoo_get_option('primary_color', '#14b8a6');
    $text        = lemoo_get_option('text_color', '#1e293b');
    $placeholder = lemoo_get_option('placeholder_color', '#94a3b8');
    $border      = lemoo_get_option('border_color', '#e2e8f0');
    $bg          = lemoo_get_option('bg_color', '#ffffff');
    $radius      = lemoo_get_option('border_radius', '50');
    $height      = lemoo_get_option('input_height', '48');
    $font_size   = lemoo_get_option('font_size', '14');
    $columns     = lemoo_get_option('columns', '2');
    $max_width   = lemoo_get_option('max_width', '600');

    ob_start();
    ?>
    :root {
    --ls-primary: <?php echo esc_attr($primary); ?>;
    --ls-text: <?php echo esc_attr($text); ?>;
    --ls-placeholder: <?php echo esc_attr($placeholder); ?>;
    --ls-border: <?php echo esc_attr($border); ?>;
    --ls-bg: <?php echo esc_attr($bg); ?>;
    --ls-radius: <?php echo esc_attr($radius); ?>px;
    --ls-height: <?php echo esc_attr($height); ?>px;
    --ls-font: <?php echo esc_attr($font_size); ?>px;
    }
    .lemoo-search-wrap { position: relative; width: 100%; max-width: <?php echo esc_attr($max_width); ?>px; }
    .lemoo-search-input { text-indent: 25px; width: 100%; padding: 12px 50px 12px 50px; border: 1.5px solid var(--ls-border) !important; border-radius: var(--ls-radius) !important; font-size: var(--ls-font) !important; outline: none; direction: rtl; text-align: right; box-sizing: border-box; height: var(--ls-height) !important; background: var(--ls-bg) !important; color: var(--ls-text) !important; transition: border-color .2s; }
    .lemoo-search-input:focus { border-color: var(--ls-primary) !important; }
    .lemoo-search-input::placeholder { font-weight: bold; padding-right:0px; color: var(--ls-placeholder) !important; }

    .lemoo-search-icon { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border: 0; background: transparent; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--ls-text) !important; padding: 0; transition: background .2s; }
    .lemoo-search-icon:hover { background: rgba(0,0,0,.04); }
    .lemoo-search-svg { width: 20px; height: 20px; }

    .lemoo-search-loader { display: none; width: 18px; height: 18px; border: 2.5px solid #e2e8f0; border-top-color: var(--ls-primary) !important; border-radius: 50%; animation: lemoo-spin .8s linear infinite; }
    .lemoo-search-icon.loading .lemoo-search-svg { display: none; }
    .lemoo-search-icon.loading .lemoo-search-loader { display: block; }
    @keyframes lemoo-spin { to { transform: rotate(360deg); } }

    .lemoo-search-clear { position: absolute; left: 6px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px; border: 0; background: transparent; border-radius: 50%; display: none; align-items: center; justify-content: center; cursor: pointer; color: var(--ls-placeholder) !important; padding: 0; transition: all .2s; }
    .lemoo-search-clear:hover { background: rgba(0,0,0,.04); color: var(--ls-text) !important; }
    .lemoo-search-clear.visible { display: flex; }
    .lemoo-search-clear svg { width: 16px; height: 16px; }

    .lemoo-search-results { direction: rtl; text-align: right; display: none; position: absolute; top: calc(100% + 8px); right: 0; left: 0; background: var(--ls-bg) !important; border: 1px solid var(--ls-border) !important; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,.15); max-height: 400px; overflow-y: auto; z-index: 99999; padding: 8px; }
    .lemoo-search-results.active { display: block; }
    .lemoo-search-grid { direction: rtl; text-align: right; display: grid; grid-template-columns: repeat(<?php echo esc_attr($columns); ?>, 1fr); gap: 6px; }
    .lemoo-search-item { direction: rtl; text-align: right; display: flex; align-items: center; gap: 10px; padding: 8px; text-decoration: none; color: var(--ls-text) !important; border-radius: 10px; transition: background .2s; overflow: hidden; }
    .lemoo-search-item:hover { background: rgba(0,0,0,.03); }
    .lemoo-search-item img { width: 48px; height: 48px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
    .lemoo-search-item-info { direction: rtl; text-align: right; flex: 1; min-width: 0; }
    .lemoo-search-item-title { direction: rtl; text-align: right; font-size: 13px; font-weight: 600; margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lemoo-search-item-sku { direction: rtl; text-align: right; font-size: 11px; color: var(--ls-placeholder)!important; margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lemoo-search-item-price { direction: rtl; text-align: right; font-size: 12px; color: var(--ls-primary) !important; font-weight: 700; }
    .lemoo-search-item-icon { width: 48px; height: 48px; flex-shrink: 0; background: rgba(0,0,0,.04); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--ls-placeholder) !important; }
    .lemoo-search-item-icon svg { width: 22px; height: 22px; }
    .lemoo-search-item-excerpt { direction: rtl; text-align: right; font-size: 11px; color: var(--ls-placeholder) !important; margin-top: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lemoo-search-empty { padding: 20px; text-align: center; color: var(--ls-placeholder) !important; font-size: 13px; grid-column: 1/-1; }

    @media (max-width: 600px) {
    .lemoo-search-grid { grid-template-columns: 1fr; }
    .lemoo-search-input { font-size: 16px !important; }
    }
    <?php
    return ob_get_clean();
}

// Build inline JS from settings
function lemoo_build_js() {
    $show_sku   = lemoo_get_option('show_sku', '1');
    $show_price = lemoo_get_option('show_price', '1');
    $min_chars  = lemoo_get_option('min_chars', '2');
    $delay      = lemoo_get_option('delay', '300');

    ob_start();
    ?>
    document.addEventListener('DOMContentLoaded', function() {
    var MIN_CHARS       = <?php echo (int) $min_chars; ?>;
    var DELAY           = <?php echo (int) $delay; ?>;
    var SHOW_SKU        = <?php echo wp_json_encode((string) $show_sku); ?>;
    var SHOW_PRICE      = <?php echo wp_json_encode((string) $show_price); ?>;
    var LEMOO_AJAX_URL  = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
    var LEMOO_NO_RESULT = <?php echo wp_json_encode(__('No results found', 'lemoo-search')); ?>;
    var LEMOO_SKU_LABEL = <?php echo wp_json_encode(__('SKU:', 'lemoo-search')); ?>;
    var LEMOO_NONCE     = <?php echo wp_json_encode(wp_create_nonce('lemoo_search_ajax')); ?>;

    function esc(s) {
    if (s === null || s === undefined) return '';
    return String(s).replace(/[&<>"']/g, function(c) {
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
    }

    function attachAll() {
    var wraps = document.querySelectorAll('.lemoo-search-wrap');

    for (var i = 0; i < wraps.length; i++) {
    var wrap = wraps[i];
    var input = wrap.querySelector('.lemoo-search-input');
    var results = wrap.querySelector('.lemoo-search-results');
    var icon = wrap.querySelector('.lemoo-search-icon');
    var clearBtn = wrap.querySelector('.lemoo-search-clear');

    if (!input || !results) continue;
    if (input.dataset.lemooAttached === '1') continue;
    input.dataset.lemooAttached = '1';

    (function(inp, res, ic, clr) {
    var timer = null;

    function toggleClear() {
    if (inp.value.length > 0) {
    clr.classList.add('visible');
    } else {
    clr.classList.remove('visible');
    }
    }

    function doSearch() {
    var q = inp.value.trim();

    if (q.length < MIN_CHARS) {
    res.classList.remove('active');
    res.innerHTML = '';
    if (ic) ic.classList.remove('loading');
    return;
    }

    if (ic) ic.classList.add('loading');

    var xhr = new XMLHttpRequest();
    xhr.open('GET', LEMOO_AJAX_URL + '?action=lemoo_live_search&nonce=' + encodeURIComponent(LEMOO_NONCE) + '&q=' + encodeURIComponent(q), true);
    xhr.onreadystatechange = function() {
    if (xhr.readyState !== 4) return;
    if (ic) ic.classList.remove('loading');
    if (xhr.status !== 200) { res.classList.remove('active'); return; }

    var data;
    try { data = JSON.parse(xhr.responseText); }
    catch(e) { res.classList.remove('active'); return; }

    if (!data || !data.length) {
    res.innerHTML = '<div class="lemoo-search-empty">' + esc(LEMOO_NO_RESULT) + '</div>';
    res.classList.add('active');
    return;
    }

    var html = '<div class="lemoo-search-grid">';
        for (var k = 0; k < data.length; k++) {
        var it = data[k];
        html += '<a href="' + esc(it.url) + '" class="lemoo-search-item">';

            if (it.image) {
            html += '<img src="' + esc(it.image) + '" alt="">';
            } else {
            html += '<div class="lemoo-search-item-icon">'
                + '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">'
                    + '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'
                    + '</svg></div>';
            }

            html += '<div class="lemoo-search-item-info">';
                html += '<div class="lemoo-search-item-title">' + esc(it.title) + '</div>';

                if (it.type !== 'product' && it.excerpt) {
                html += '<div class="lemoo-search-item-excerpt">' + esc(it.excerpt) + '</div>';
                }
                if (it.sku && SHOW_SKU === '1') {
                html += '<div class="lemoo-search-item-sku">' + esc(LEMOO_SKU_LABEL) + ' ' + esc(it.sku) + '</div>';
                }
                if (it.price && SHOW_PRICE === '1') {
                html += '<div class="lemoo-search-item-price">' + it.price + '</div>';
                }
                html += '</div></a>';
        }
        html += '</div>';

    res.innerHTML = html;
    res.classList.add('active');
    };
    xhr.send();
    }

    inp.addEventListener('input', function() {
    toggleClear();
    clearTimeout(timer);
    timer = setTimeout(doSearch, DELAY);
    });

    inp.addEventListener('keyup', function() {
    toggleClear();
    clearTimeout(timer);
    timer = setTimeout(doSearch, DELAY);
    });

    if (ic) {
    ic.addEventListener('click', function(e) {
    e.preventDefault();
    inp.focus();
    if (inp.value.trim().length >= MIN_CHARS) {
    doSearch();
    }
    });
    }

    if (clr) {
    clr.addEventListener('click', function(e) {
    e.preventDefault();
    inp.value = '';
    inp.focus();
    res.classList.remove('active');
    res.innerHTML = '';
    clr.classList.remove('visible');
    if (ic) ic.classList.remove('loading');
    });
    }
    })(input, results, icon, clearBtn);
    }
    }

    attachAll();

    if (window.MutationObserver) {
    var observer = new MutationObserver(function() {
    attachAll();
    });
    observer.observe(document.body, { childList: true, subtree: true });
    }

    document.addEventListener('click', function(e) {
    if (!e.target.closest('.lemoo-search-wrap')) {
    var allResults = document.querySelectorAll('.lemoo-search-results');
    for (var j = 0; j < allResults.length; j++) {
    allResults[j].classList.remove('active');
    }
    }
    });
    });
    <?php
    return ob_get_clean();
}

// Ajax handler
add_action('wp_ajax_lemoo_live_search', 'lemoo_live_search_handler');
add_action('wp_ajax_nopriv_lemoo_live_search', 'lemoo_live_search_handler');
function lemoo_live_search_handler() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $q = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
    if (!$q) wp_send_json([]);

    // Nonce verification (graceful for public read-only endpoint — never blocks)
    check_ajax_referer('lemoo_search_ajax', 'nonce', false);

    $max = (int) lemoo_get_option('max_results', '10');

    $post_types = lemoo_get_option('post_types', ['product']);
    if (!is_array($post_types) || empty($post_types)) {
        $post_types = ['product'];
    }
    $post_types = array_map('sanitize_key', $post_types);

    $exclude_ids = [];
    $front_id = (int) get_option('page_on_front');
    if ($front_id > 0) $exclude_ids[] = $front_id;

    $posts_page_id = (int) get_option('page_for_posts');
    if ($posts_page_id > 0) $exclude_ids[] = $posts_page_id;

    if (function_exists('wc_get_page_id')) {
        foreach (['shop', 'cart', 'checkout', 'myaccount', 'terms'] as $wc_page) {
            $pid = (int) wc_get_page_id($wc_page);
            if ($pid > 0) $exclude_ids[] = $pid;
        }
    }

    $privacy_id = (int) get_option('wp_page_for_privacy_policy');
    if ($privacy_id > 0) $exclude_ids[] = $privacy_id;

    $exclude_ids = array_values(array_unique(array_filter($exclude_ids)));

    $posts = get_posts([
        'post_type'      => $post_types,
        'posts_per_page' => $max,
        's'              => $q,
        'post_status'    => 'publish',
    ]);

    $results = [];
    foreach ($posts as $p) {
        if (in_array((int) $p->ID, $exclude_ids, true)) {
            continue;
        }

        $item = [
            'title'   => $p->post_title,
            'url'     => get_permalink($p->ID),
            'image'   => get_the_post_thumbnail_url($p->ID, 'thumbnail') ?: '',
            'type'    => $p->post_type,
            'excerpt' => '',
            'price'   => '',
            'sku'     => '',
        ];

        if ($p->post_type === 'product' && function_exists('wc_get_product')) {
            $obj = wc_get_product($p->ID);
            if ($obj) {
                $item['price'] = $obj->get_price_html();
                $item['sku']   = $obj->get_sku();
            }
            if (empty($item['image']) && function_exists('wc_placeholder_img_src')) {
                $item['image'] = wc_placeholder_img_src();
            }
        } else {
            $item['excerpt'] = wp_trim_words($p->post_excerpt ?: $p->post_content, 10, '…');
        }

        $results[] = $item;
    }
    wp_send_json($results);
}

// Shortcode
add_shortcode('lemoo_search', function () {
    lemoo_enqueue_assets();

    $placeholder  = esc_attr__('Search for products...', 'lemoo-search');
    $search_label = esc_attr__('Search', 'lemoo-search');
    $clear_label  = esc_attr__('Clear', 'lemoo-search');

    return '<div class="lemoo-search-wrap">
        <button class="lemoo-search-icon" type="button" aria-label="' . $search_label . '">
            <svg class="lemoo-search-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <span class="lemoo-search-loader"></span>
        </button>
        <input type="text" class="lemoo-search-input" placeholder="' . $placeholder . '">
        <button class="lemoo-search-clear" type="button" aria-label="' . $clear_label . '">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div class="lemoo-search-results"></div>
    </div>';
});