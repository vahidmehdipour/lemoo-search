<?php
if (!defined('ABSPATH')) exit;

// Settings menu
add_action('admin_menu', function () {
    add_menu_page(
        __('Lemoo Search Settings', 'lemoo-search'),
        __('Lemoo Search', 'lemoo-search'),
        'manage_options',
        'lemoo-search',
        'lemoo_render_settings_page',
        'dashicons-search',
        30
    );
});

// Register settings
add_action('admin_init', function () {
    register_setting('lemoo_settings_group', 'lemoo_settings', [
        'sanitize_callback' => 'lemoo_sanitize_settings',
    ]);
});

function lemoo_sanitize_settings($input) {
    $clean = [];
    $text_fields = ['primary_color','text_color','placeholder_color','border_color','bg_color'];
    $num_fields  = ['border_radius','input_height','font_size','columns','max_results','min_chars','delay','max_width'];
    $bool_fields = ['show_sku','show_price'];

    foreach ($text_fields as $f) {
        $clean[$f] = sanitize_hex_color($input[$f] ?? '');
    }
    foreach ($num_fields as $f) {
        $clean[$f] = (int) ($input[$f] ?? 0);
    }
    foreach ($bool_fields as $f) {
        $clean[$f] = isset($input[$f]) && $input[$f] === '1' ? '1' : '0';
    }

    // Post types
    $clean['post_types'] = [];
    if (isset($input['post_types']) && is_array($input['post_types'])) {
        foreach ($input['post_types'] as $pt) {
            $pt = sanitize_key($pt);
            if ($pt !== '') {
                $clean['post_types'][] = $pt;
            }
        }
    }
    if (empty($clean['post_types'])) {
        $clean['post_types'] = ['product'];
    }

    return $clean;
}

function lemoo_render_settings_page() {
    $opts = get_option('lemoo_settings', []);

    $primary_color     = $opts['primary_color'] ?? '#14b8a6';
    $text_color        = $opts['text_color'] ?? '#1e293b';
    $placeholder_color = $opts['placeholder_color'] ?? '#94a3b8';
    $border_color      = $opts['border_color'] ?? '#e2e8f0';
    $bg_color          = $opts['bg_color'] ?? '#ffffff';
    $border_radius     = $opts['border_radius'] ?? 50;
    $input_height      = $opts['input_height'] ?? 48;
    $font_size         = $opts['font_size'] ?? 14;
    $columns           = $opts['columns'] ?? 2;
    $show_sku          = $opts['show_sku'] ?? '1';
    $show_price        = $opts['show_price'] ?? '1';
    $max_results       = $opts['max_results'] ?? 10;
    $min_chars         = $opts['min_chars'] ?? 2;
    $delay             = $opts['delay'] ?? 300;
    $max_width         = $opts['max_width'] ?? 600;

    $selected_types = (isset($opts['post_types']) && is_array($opts['post_types']))
        ? $opts['post_types']
        : ['product'];
    ?>
    <div class="wrap" dir="rtl">
        <h1 style="display:flex;align-items:center;gap:10px;">
            <span style="background:linear-gradient(135deg,#14b8a6,#7c3aed);width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;">🔍</span>
            <?php esc_html_e('Lemoo Search Settings', 'lemoo-search'); ?>
        </h1>
        <p style="color:#64748b;"><?php esc_html_e('Customize the appearance and behavior of live search.', 'lemoo-search'); ?></p>

        <?php settings_errors(); ?>

        <form method="post" action="options.php">
            <?php settings_fields('lemoo_settings_group'); ?>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px;">

                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('🎨 Colors', 'lemoo-search'); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e('Primary color', 'lemoo-search'); ?></th><td><input type="color" name="lemoo_settings[primary_color]" value="<?php echo esc_attr($primary_color); ?>"></td></tr>
                        <tr><th><?php esc_html_e('Text color', 'lemoo-search'); ?></th><td><input type="color" name="lemoo_settings[text_color]" value="<?php echo esc_attr($text_color); ?>"></td></tr>
                        <tr><th><?php esc_html_e('Placeholder color', 'lemoo-search'); ?></th><td><input type="color" name="lemoo_settings[placeholder_color]" value="<?php echo esc_attr($placeholder_color); ?>"></td></tr>
                        <tr><th><?php esc_html_e('Border color', 'lemoo-search'); ?></th><td><input type="color" name="lemoo_settings[border_color]" value="<?php echo esc_attr($border_color); ?>"></td></tr>
                        <tr><th><?php esc_html_e('Background color', 'lemoo-search'); ?></th><td><input type="color" name="lemoo_settings[bg_color]" value="<?php echo esc_attr($bg_color); ?>"></td></tr>
                    </table>
                </div>

                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('📐 Dimensions', 'lemoo-search'); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e('Border radius (px)', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[border_radius]" value="<?php echo esc_attr($border_radius); ?>" min="0" max="100"></td></tr>
                        <tr><th><?php esc_html_e('Input height (px)', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[input_height]" value="<?php echo esc_attr($input_height); ?>" min="30" max="80"></td></tr>
                        <tr><th><?php esc_html_e('Font size (px)', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[font_size]" value="<?php echo esc_attr($font_size); ?>" min="10" max="24"></td></tr>
                        <tr><th><?php esc_html_e('Max width (px)', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[max_width]" value="<?php echo esc_attr($max_width); ?>" min="300" max="1200"></td></tr>
                    </table>
                </div>

                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('⚙️ Behavior', 'lemoo-search'); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e('Columns', 'lemoo-search'); ?></th><td>
                                <select name="lemoo_settings[columns]">
                                    <option value="1" <?php selected($columns, 1); ?>><?php esc_html_e('1 column', 'lemoo-search'); ?></option>
                                    <option value="2" <?php selected($columns, 2); ?>><?php esc_html_e('2 columns', 'lemoo-search'); ?></option>
                                    <option value="3" <?php selected($columns, 3); ?>><?php esc_html_e('3 columns', 'lemoo-search'); ?></option>
                                </select>
                            </td></tr>
                        <tr><th><?php esc_html_e('Max results', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[max_results]" value="<?php echo esc_attr($max_results); ?>" min="1" max="50"></td></tr>
                        <tr><th><?php esc_html_e('Minimum characters', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[min_chars]" value="<?php echo esc_attr($min_chars); ?>" min="1" max="5"></td></tr>
                        <tr><th><?php esc_html_e('Delay (ms)', 'lemoo-search'); ?></th><td><input type="number" name="lemoo_settings[delay]" value="<?php echo esc_attr($delay); ?>" min="0" max="2000" step="50"></td></tr>
                    </table>
                </div>

                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('🏷 Display information', 'lemoo-search'); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e('Show SKU', 'lemoo-search'); ?></th><td><label><input type="checkbox" name="lemoo_settings[show_sku]" value="1" <?php checked($show_sku, '1'); ?>> <?php esc_html_e('Enabled', 'lemoo-search'); ?></label></td></tr>
                        <tr><th><?php esc_html_e('Show price', 'lemoo-search'); ?></th><td><label><input type="checkbox" name="lemoo_settings[show_price]" value="1" <?php checked($show_price, '1'); ?>> <?php esc_html_e('Enabled', 'lemoo-search'); ?></label></td></tr>
                    </table>
                    <p style="background:#f0fdfa;border:1px solid #99f6e4;border-radius:8px;padding:10px;font-size:13px;color:#0f766e;">
                        <?php esc_html_e('💡 Shortcode:', 'lemoo-search'); ?> <code>[lemoo_search]</code>
                    </p>
                </div>

                <!-- Content types section -->
                <div style="grid-column:1/-1;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('📄 Content types', 'lemoo-search'); ?></h2>
                    <p style="color:#64748b;font-size:13px;margin:0 0 15px;">
                        <?php esc_html_e('Choose which content types the live search should search. If none are selected, only products will be searched by default.', 'lemoo-search'); ?>
                    </p>
                    <?php
                    $all_types = get_post_types(['public' => true], 'objects');
                    $exclude_types = ['attachment', 'revision', 'nav_menu_item'];
                    foreach ($all_types as $pt) {
                        if (in_array($pt->name, $exclude_types, true)) continue;
                        if (empty($pt->labels->name)) continue;
                        ?>
                        <label style="display:inline-flex;align-items:center;gap:8px;margin:0 0 10px 12px;padding:8px 14px;border:1px solid #e2e8f0;border-radius:8px;cursor:pointer;background:#f8fafc;">
                            <input type="checkbox" name="lemoo_settings[post_types][]" value="<?php echo esc_attr($pt->name); ?>" <?php checked(in_array($pt->name, $selected_types, true)); ?>>
                            <span style="font-weight:500;"><?php echo esc_html($pt->labels->name); ?></span>
                            <code style="font-size:11px;color:#94a3b8;background:#f1f5f9;padding:1px 6px;border-radius:4px;"><?php echo esc_html($pt->name); ?></code>
                        </label>
                        <?php
                    }
                    ?>
                </div>

            </div>

            <?php submit_button(__('💾 Save settings', 'lemoo-search')); ?>
        </form>
    </div>
    <?php
}